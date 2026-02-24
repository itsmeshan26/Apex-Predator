<?php
// This is for cart.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Shopping Cart Logic ---
// This file handles 3 actions: 'add', 'update', 'remove'

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$action = $_POST['action'] ?? $_GET['action'] ?? ''; // Get action from POST or GET

// --- Handle 'add' action (from product_detail.php) ---
if ($action == 'add' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    // Validate quantity
    if ($quantity > 0) {
        // Check if product is already in cart
        if (isset($_SESSION['cart'][$product_id])) {
            // Update quantity (add to existing)
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            // Add new product
            $_SESSION['cart'][$product_id] = $quantity;
        }
        
        // Set a success message
        $_SESSION['message'] = "Product added to cart!";
    }
    
    // ** THIS IS THE IMPORTANT FIX **
    // Redirect to the VIEW CART page so the user can see their cart.
    header('Location: view_cart.php');
    exit();
}

// --- Handle 'update' action (from view_cart.php) ---
if ($action == 'update' && isset($_POST['quantities'])) {
    $quantities = $_POST['quantities'];
    
    foreach ($quantities as $product_id => $quantity) {
        $product_id = (int)$product_id;
        $quantity = (int)$quantity;
        
        if ($quantity > 0) {
            // Update quantity
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            // Remove if quantity is 0 or less
            unset($_SESSION['cart'][$product_id]);
        }
    }
    
    $_SESSION['message'] = "Cart updated successfully!";
    header('Location: view_cart.php');
    exit();
}

// --- Handle 'remove' action (from view_cart.php) ---
if ($action == 'remove' && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    
    if (isset($_SESSION['cart'][$product_id])) {
        // Remove the item
        unset($_SESSION['cart'][$product_id]);
        $_SESSION['message'] = "Product removed from cart.";
    }
    
    header('Location: view_cart.php');
    exit();
}

// If no action was matched, just go back to the cart
header('Location: view_cart.php');
exit();

?>
<?php include 'instant.php'; ?>