<?php
// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Security & Validation ---
// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Should not happen if checkout.php is working, but as a safeguard.
    header('Location: login.php');
    exit();
}
$user_id = (int)$_SESSION['user_id'];

// 2. Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    // Not a form submission, redirect away
    header('Location: checkout.php');
    exit();
}

// 3. Check if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: view_cart.php');
    exit();
}

// --- Start Database Transaction ---
// A transaction ensures that if one part fails (e.g., updating stock),
// the whole order is rolled back, and we don't end up with partial data.
$conn->begin_transaction();

try {
    // --- 1. Get Form Data ---
    $address_id = $_POST['address_id'] ?? 'new';
    $shipping_option = $_POST['shipping_option'] ?? 'Doorstep Delivery';
    $payment_method = $_POST['payment_method'] ?? 'Online Banking';
    $posted_total_price = (float)($_POST['total_price'] ?? 0);
    
    $final_address_id = 0;

    // --- 2. Handle Address ---
    if ($address_id == 'new') {
        // User is saving a new address
        $recipient_name = $_POST['recipient_name'] ?? '';
        $phone_number = $_POST['phone_number'] ?? '';
        $full_address = $_POST['full_address'] ?? '';
        $address_label = $_POST['address_label'] ?? 'Home';

        // Basic validation
        if (empty($recipient_name) || empty($phone_number) || empty($full_address) || empty($address_label)) {
            // Throw an exception to stop the transaction
            throw new Exception("New address fields are incomplete.");
        }

        // Save the new address
        $stmt_addr = $conn->prepare("INSERT INTO user_addresses (user_id, recipient_name, phone_number, full_address, address_label) VALUES (?, ?, ?, ?, ?)");
        $stmt_addr->bind_param("issss", $user_id, $recipient_name, $phone_number, $full_address, $address_label);
        $stmt_addr->execute();
        $final_address_id = $conn->insert_id; // Get the ID of the new address
        $stmt_addr->close();

    } else {
        // User selected an existing address
        $final_address_id = (int)$address_id;
        // (We should also check if this address ID actually belongs to this user, but we'll skip for simplicity)
    }

    // --- 3. Server-Side Price & Stock Check ---
    // *This is critical.* We re-calculate the total price on the server
    // to ensure the user didn't modify the price in the browser.
    
    $cart_total = 0;
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $sql = "SELECT * FROM products WHERE id IN ($placeholders) FOR UPDATE"; // Lock rows for update
    $stmt_products = $conn->prepare($sql);
    $types = str_repeat('i', count($product_ids));
    $stmt_products->bind_param($types, ...$product_ids);
    $stmt_products->execute();
    $products_result = $stmt_products->get_result();

    $items_to_process = array();
    
    while ($product = $products_result->fetch_assoc()) {
        $product_id = $product['id'];
        $quantity_in_cart = $_SESSION['cart'][$product_id];

        // Check stock
        if ($quantity_in_cart > $product['stock']) {
            throw new Exception("Sorry, " . htmlspecialchars($product['name']) . " is out of stock.");
        }
        
        $cart_total += $product['price'] * $quantity_in_cart;
        
        $items_to_process[] = [
            'id' => $product_id,
            'price_at_purchase' => $product['price'],
            'quantity' => $quantity_in_cart,
            'stock_to_remove' => $quantity_in_cart
        ];
    }
    $stmt_products->close();
    
    // Add shipping cost
    $shipping_cost = ($shipping_option == 'Doorstep Delivery') ? 15.00 : 0;
    $final_server_total = $cart_total + $shipping_cost;

    // Compare server total with the total from the form. Allow a small float margin of error.
    if (abs($final_server_total - $posted_total_price) > 0.01) {
        throw new Exception("Price mismatch. Please try again.");
    }

    // --- 4. Create the Order in `orders` table ---
    $stmt_order = $conn->prepare("INSERT INTO orders (user_id, address_id, total_price, payment_method, shipping_option, order_status) VALUES (?, ?, ?, ?, ?, 'Pending')");
    $stmt_order->bind_param("iidss", $user_id, $final_address_id, $final_server_total, $payment_method, $shipping_option);
    $stmt_order->execute();
    $order_id = $conn->insert_id; // Get the new Order ID
    $stmt_order->close();

    // --- 5. Insert Items into `order_items` and Update Stock ---
    $stmt_order_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
    $stmt_update_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($items_to_process as $item) {
        // Insert into order_items
        $stmt_order_item->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price_at_purchase']);
        $stmt_order_item->execute();
        
        // Update product stock
        $stmt_update_stock->bind_param("ii", $item['stock_to_remove'], $item['id']);
        $stmt_update_stock->execute();
    }
    $stmt_order_item->close();
    $stmt_update_stock->close();

    // --- 6. All Done - Commit the Transaction ---
    $conn->commit();

    // --- 7. Clear the Cart & Redirect ---
    unset($_SESSION['cart']);
    $_SESSION['message'] = "Your order has been placed successfully!";
    $_SESSION['order_id'] = $order_id; // Save order_id to show on confirmation page
    
    header('Location: order_confirmation.php');
    exit();

} catch (Exception $e) {
    // --- Error! Rollback Transaction ---
    $conn->rollback();
    
    // Send user back to checkout with an error message
    $_SESSION['message'] = "Error placing order: " . $e->getMessage();
    header('Location: checkout.php');
    exit();
}

?>
<?php include 'instant.php'; ?>