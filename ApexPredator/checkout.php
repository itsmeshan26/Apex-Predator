<?php
// This is for checkout.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Security Checks ---
// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to login page with a message
    $_SESSION['message'] = "You must be logged in to proceed to checkout.";
    header('Location: login.php');
    exit();
}

// 2. Check if cart is empty
if (empty($_SESSION['cart'])) {
    // Cart is empty, redirect to the cart page
    $_SESSION['message'] = "Your cart is empty. Please add items before checking out.";
    header('Location: view_cart.php');
    exit();
}

// --- Passed Checks: Proceed with loading data ---
$user_id = (int)$_SESSION['user_id'];
$cart_items = array();
$cart_total = 0;
$user_addresses = array();

// --- 1. Fetch User's Saved Addresses ---
$addr_stmt = $conn->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY id DESC");
$addr_stmt->bind_param("i", $user_id);
$addr_stmt->execute();
$addr_result = $addr_stmt->get_result();
while ($row = $addr_result->fetch_assoc()) {
    $user_addresses[] = $row;
}
$addr_stmt->close();

// --- 2. Fetch Cart Items & Calculate Total (for Order Summary) ---
$product_ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$sql = "SELECT * FROM products WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$types = str_repeat('i', count($product_ids));
$stmt->bind_param($types, ...$product_ids);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($product = $result->fetch_assoc()) {
        $product_id = $product['id'];
        $quantity = $_SESSION['cart'][$product_id];
        
        // Final stock check
        if ($quantity > $product['stock']) {
            $quantity = $product['stock'];
            $_SESSION['cart'][$product_id] = $quantity;
            $_SESSION['message'] = "One or more item quantities were adjusted to available stock.";
        }
        
        $subtotal = $product['price'] * $quantity;
        $cart_total += $subtotal;
        
        $cart_items[] = [
            'id' => $product_id,
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'image_url' => $product['image_url'] 
        ];
    }
}
// If cart is empty after stock check (e.g., all items became 0), redirect
if (empty($cart_items)) {
    $_SESSION['message'] = "Your cart is empty or items are out of stock.";
    header('Location: view_cart.php');
    exit();
}
$stmt->close();
$conn->close();

// Store cart total in a variable for JavaScript
$js_cart_total = $cart_total;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Apex Predator</title>
    <!-- Load Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300;400;500;600;700&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- GLOBAL STYLES (Matches index.php) --- */
        :root {
            --primary-color: #e63946; 
            --primary-hover: #d62839;
            --dark-bg: #111111;
            --card-bg: #ffffff;
            --text-dark: #222222;
            --text-light: #f4f4f9;
            --text-muted: #6c757d;
            --accent-gray: #f8f9fa;
        }

        body { 
            font-family: 'Rajdhani', sans-serif; 
            background-color: var(--accent-gray); 
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- NAVBAR --- */
        .navbar {
            background-color: rgba(17, 17, 17, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.4);
            padding: 0.8rem 0;
            border-bottom: 2px solid var(--primary-color);
        }
        .navbar-brand {
            font-family: 'Teko', sans-serif;
            font-size: 2.2rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: white !important;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand span { color: var(--primary-color); }
        .nav-link {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 1rem;
            letter-spacing: 1px;
            margin-left: 20px;
            color: #ccc !important;
            transition: all 0.3s ease;
            position: relative;
        }
        .nav-link:hover, .nav-link.active { color: white !important; }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary-color);
            transition: width 0.3s;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        /* --- CHECKOUT STYLES --- */
        .page-header {
            margin-bottom: 2rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 1rem;
        }
        .page-title {
            font-family: 'Teko', sans-serif;
            font-size: 3rem;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin: 0;
        }

        .checkout-section-title {
            font-family: 'Teko', sans-serif;
            font-size: 1.8rem;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }
        .step-number {
            background-color: var(--dark-bg);
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .checkout-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: white;
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .form-check-custom {
            padding: 1.5rem;
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 1rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        .form-check-custom:hover {
            border-color: #ccc;
            background-color: #fcfcfc;
        }
        .form-check-input:checked + .form-check-label {
            color: var(--dark-bg);
        }
        .form-check-input:checked ~ .form-check-custom {
            border-color: var(--primary-color);
            background-color: #fff5f5;
        }

        .summary-card {
            background: var(--dark-bg);
            color: white;
            border-radius: 12px;
            padding: 2rem;
            position: sticky;
            top: 100px;
        }
        .summary-title {
            font-family: 'Teko', sans-serif;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .summary-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        
        .summary-img { 
            width: 50px; 
            height: 50px; 
            object-fit: cover; 
            border-radius: 6px; 
            margin-right: 15px; 
            border: 1px solid #444;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            margin-bottom: 20px;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            font-family: 'Teko', sans-serif;
        }

        .btn-place-order {
            background-color: var(--primary-color);
            color: white;
            border: none;
            text-transform: uppercase;
            font-family: 'Teko', sans-serif;
            font-size: 1.5rem;
            padding: 12px 20px;
            letter-spacing: 1px;
            width: 100%;
            transition: all 0.3s;
            clip-path: polygon(5% 0, 100% 0, 100% 100%, 0 100%, 0 20%);
        }
        .btn-place-order:hover {
            background-color: var(--primary-hover);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
        }

        /* --- FOOTER --- */
        footer {
            background-color: #111;
            color: #888;
            padding: 2rem 0;
            margin-top: auto;
            border-top: 4px solid var(--primary-color);
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-flag-checkered"></i> Apex<span>Predator</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="maintenance.php">Maintenance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/CarSimulator/" target="_blank"><i class="fas fa-cube me-1"></i>Simulator</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="view_cart.php"><i class="fas fa-shopping-cart me-1"></i>Cart</a></li>
                        <li class="nav-item"><a class="nav-link" href="order_history.php">Orders</a></li>
                        <?php if (isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'super_admin')): ?>
                            <li class="nav-item"><a class="nav-link" href="admin.php">Dashboard</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5 flex-grow-1">
        
        <div class="page-header">
            <h1 class="page-title">Secure Checkout</h1>
            <a href="view_cart.php" class="text-decoration-none text-muted fw-bold text-uppercase"><i class="fas fa-arrow-left me-2"></i> Back to Cart</a>
        </div>
        
        <form action="payment.php" method="POST" id="checkoutForm">
            <div class="row g-5">
            
                <!-- Left Side: Shipping & Payment -->
                <div class="col-lg-7">
                    
                    <!-- 1. Shipping Address -->
                    <h4 class="checkout-section-title"><span class="step-number">1</span> Shipping Address</h4>
                    <div class="checkout-card">
                        <div class="card-body p-4">
                            <?php if (!empty($user_addresses)): ?>
                                <p class="text-muted mb-3">Select a saved address:</p>
                                <?php foreach ($user_addresses as $index => $addr): ?>
                                <div class="form-check form-check-custom">
                                    <input class="form-check-input" type="radio" name="address_id" id="addr_<?php echo $addr['id']; ?>" value="<?php echo $addr['id']; ?>" <?php echo ($index == 0) ? 'checked' : ''; ?>>
                                    <label class="form-check-label w-100" for="addr_<?php echo $addr['id']; ?>">
                                        <div class="d-flex justify-content-between">
                                            <strong><?php echo htmlspecialchars($addr['address_label']); ?></strong>
                                            <span class="text-muted small"><i class="fas fa-user me-1"></i> <?php echo htmlspecialchars($addr['recipient_name']); ?></span>
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <?php echo htmlspecialchars($addr['full_address']); ?><br>
                                            <i class="fas fa-phone me-1"></i> <?php echo htmlspecialchars($addr['phone_number']); ?>
                                        </div>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                                <div class="form-check form-check-custom">
                                    <input class="form-check-input" type="radio" name="address_id" id="addr_new" value="new">
                                    <label class="form-check-label fw-bold" for="addr_new">
                                        <i class="fas fa-plus-circle me-2"></i> Add a new address
                                    </label>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="address_id" value="new" checked>
                                <p class="text-muted">Please enter your shipping address below:</p>
                            <?php endif; ?>

                            <!-- New Address Form -->
                            <div id="newAddressForm" class="<?php echo !empty($user_addresses) ? 'd-none' : ''; ?> mt-3 ps-2 border-start border-3 border-danger">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="recipient_name" class="form-label text-muted small text-uppercase fw-bold">Recipient Name</label>
                                        <input type="text" class="form-control" id="recipient_name" name="recipient_name" <?php echo empty($user_addresses) ? 'required' : ''; ?>>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone_number" class="form-label text-muted small text-uppercase fw-bold">Phone Number</label>
                                        <input type="text" class="form-control" id="phone_number" name="phone_number" <?php echo empty($user_addresses) ? 'required' : ''; ?>>
                                    </div>
                                    <div class="col-12">
                                        <label for="full_address" class="form-label text-muted small text-uppercase fw-bold">Full Address</label>
                                        <textarea class="form-control" id="full_address" name="full_address" rows="3" <?php echo empty($user_addresses) ? 'required' : ''; ?>></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="address_label" class="form-label text-muted small text-uppercase fw-bold">Save as (e.g., Home)</label>
                                        <input type="text" class="form-control" id="address_label" name="address_label" placeholder="Home" <?php echo empty($user_addresses) ? 'required' : ''; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Shipping Options -->
                    <h4 class="checkout-section-title"><span class="step-number">2</span> Shipping Method</h4>
                    <div class="checkout-card">
                        <div class="card-body p-4">
                            <div class="form-check form-check-custom">
                                <input class="form-check-input" type="radio" name="shipping_option" id="ship_delivery" value="Doorstep Delivery" checked>
                                <label class="form-check-label w-100 d-flex justify-content-between" for="ship_delivery">
                                    <span><i class="fas fa-truck me-2"></i> Doorstep Delivery</span>
                                    <span class="fw-bold">RM15.00</span>
                                </label>
                            </div>
                            <div class="form-check form-check-custom">
                                <input class="form-check-input" type="radio" name="shipping_option" id="ship_collect" value="Self Collect">
                                <label class="form-check-label w-100 d-flex justify-content-between" for="ship_collect">
                                    <span><i class="fas fa-store me-2"></i> Self Collect</span>
                                    <span class="fw-bold text-success">FREE</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Payment Method -->
                    <h4 class="checkout-section-title"><span class="step-number">3</span> Payment Method</h4>
                    <div class="checkout-card">
                        <div class="card-body p-4">
                            <div class="form-check form-check-custom">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_banking" value="Online Banking" checked>
                                <label class="form-check-label" for="pay_banking"><i class="fas fa-university me-2"></i> Online Banking / FPX</label>
                            </div>
                            <div class="form-check form-check-custom">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_ewallet" value="E-Wallet">
                                <label class="form-check-label" for="pay_ewallet"><i class="fas fa-mobile-alt me-2"></i> E-Wallet (TNG, GrabPay)</label>
                            </div>
                            <div class="form-check form-check-custom">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_cod" value="Cash on Delivery">
                                <label class="form-check-label" for="pay_cod"><i class="fas fa-hand-holding-usd me-2"></i> Cash on Delivery (COD)</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side: Order Summary -->
                <div class="col-lg-5">
                    <div class="summary-card shadow">
                        <h3 class="summary-title">Your Order</h3>
                        
                        <!-- Cart Items -->
                        <div class="mb-4">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="summary-item">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="summary-img">
                            <div class="flex-grow-1">
                                <span class="fw-bold d-block text-white"><?php echo htmlspecialchars($item['name']); ?></span>
                                <span class="text-muted small">Qty: <?php echo $item['quantity']; ?></span>
                            </div>
                            <span class="fw-bold text-white">RM<?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                        </div>
                        
                        <hr class="border-secondary">
                        
                        <div class="summary-row text-white-50">
                            <span>Subtotal</span>
                            <span class="text-white">RM<?php echo number_format($cart_total, 2); ?></span>
                        </div>
                        <div class="summary-row text-white-50">
                            <span>Shipping</span>
                            <span class="text-white" id="shippingFee">RM15.00</span>
                        </div>
                        
                        <hr class="border-secondary">
                        
                        <div class="summary-total">
                            <span>Total</span>
                            <span id="totalPrice">RM<?php echo number_format($cart_total + 15.00, 2); ?></span>
                        </div>
                        
                        <!-- Final Price to be submitted -->
                        <input type="hidden" name="total_price" id="total_price_input" value="<?php echo ($cart_total + 15.00); ?>">
                        
                        <button type="submit" class="btn-place-order">Proceed to Payment <i class="fas fa-credit-card ms-2"></i></button>
                        
                        <div class="mt-4 text-center text-white-50 small">
                            <i class="fas fa-shield-alt me-1"></i> SSL Encrypted Payment
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div> <!-- /container -->

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <small>&copy; 2025 Apex Predator. All Rights Reserved.</small>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // --- JavaScript for Checkout Page ---
        
        // Pass PHP cart total to JavaScript
        const cartSubtotal = <?php echo $js_cart_total; ?>;

        // 1. Toggle New Address Form
        const newAddressForm = document.getElementById('newAddressForm');
        const addressRadios = document.querySelectorAll('input[name="address_id"]');
        
        addressRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'new') {
                    newAddressForm.classList.remove('d-none');
                    // Set fields in new form as 'required'
                    document.getElementById('recipient_name').required = true;
                    document.getElementById('phone_number').required = true;
                    document.getElementById('full_address').required = true;
                    document.getElementById('address_label').required = true;
                } else {
                    newAddressForm.classList.add('d-none');
                    // Un-set 'required'
                    document.getElementById('recipient_name').required = false;
                    document.getElementById('phone_number').required = false;
                    document.getElementById('full_address').required = false;
                    document.getElementById('address_label').required = false;
                }
            });
        });
        
        // 2. Update Shipping Fee & Total Price
        const shippingRadios = document.querySelectorAll('input[name="shipping_option"]');
        const shippingFeeEl = document.getElementById('shippingFee');
        const totalPriceEl = document.getElementById('totalPrice');
        const totalPriceInput = document.getElementById('total_price_input');

        shippingRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                let shippingCost = 0;
                if (this.value === 'Doorstep Delivery') {
                    shippingCost = 15.00;
                    shippingFeeEl.textContent = 'RM15.00';
                } else {
                    shippingCost = 0;
                    shippingFeeEl.textContent = 'RM0.00';
                }
                
                let newTotal = cartSubtotal + shippingCost;
                
                // We need to re-add commas for display
                totalPriceEl.textContent = 'RM' + newTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                totalPriceInput.value = newTotal.toFixed(2); // The hidden input just needs the number
            });
        });
        
        // If no saved addresses, make new form required by default
        if (<?php echo empty($user_addresses) ? 'true' : 'false'; ?>) {
            document.getElementById('recipient_name').required = true;
            document.getElementById('phone_number').required = true;
            document.getElementById('full_address').required = true;
            document.getElementById('address_label').required = true;
        }

    </script>
    <?php include 'instant.php'; ?>
</body>
</html>