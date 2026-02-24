<?php
// This is for payment.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Security Checks ---
// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 2. Check if it's a POST request (came from checkout.php)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    // Not a form submission, redirect away
    $_SESSION['message'] = "Please complete your address details first.";
    header('Location: checkout.php');
    exit();
}

// 3. Check if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: view_cart.php');
    exit();
}

// --- Get all the data from checkout.php ---
// We need to pass all of this along to place_order.php
$address_id = $_POST['address_id'] ?? 'new';
$shipping_option = $_POST['shipping_option'] ?? 'Doorstep Delivery';
$payment_method = $_POST['payment_method'] ?? 'Online Banking';
$total_price = (float)($_POST['total_price'] ?? 0);

// Get new address fields IF they were filled
$recipient_name = $_POST['recipient_name'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$full_address = $_POST['full_address'] ?? '';
$address_label = $_POST['address_label'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment - Apex Predator</title>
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

        /* --- PAYMENT STYLES --- */
        .payment-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background: white;
            overflow: hidden;
            max-width: 700px;
            margin: 0 auto;
        }

        .payment-header {
            text-align: center;
            padding: 2rem 2rem 1rem;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .payment-total {
            font-family: 'Teko', sans-serif;
            font-size: 4rem;
            font-weight: 700;
            color: var(--primary-color);
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        
        .payment-subtitle {
            font-size: 1.1rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .payment-body {
            padding: 2rem;
        }

        .bank-list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin: 20px 0;
        }
        .bank-logo {
            height: 50px;
            object-fit: contain;
            cursor: pointer;
            transition: transform 0.2s, filter 0.2s;
            filter: grayscale(100%);
            opacity: 0.7;
        }
        .bank-logo:hover, .bank-logo.selected {
            transform: scale(1.1);
            filter: grayscale(0%);
            opacity: 1;
        }

        .qr-code { 
            width: 200px; 
            height: 200px; 
            border: 1px solid #eee;
            padding: 10px;
            border-radius: 8px;
        }

        .btn-confirm {
            background-color: var(--primary-color);
            color: white;
            border: none;
            text-transform: uppercase;
            font-family: 'Teko', sans-serif;
            font-size: 1.6rem;
            padding: 12px 0;
            letter-spacing: 1px;
            border-radius: 6px;
            width: 100%;
            transition: all 0.3s;
            clip-path: polygon(5% 0, 100% 0, 100% 100%, 0 100%, 0 20%);
            margin-top: 1.5rem;
        }
        .btn-confirm:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
            color: white;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1rem;
            color: #28a745;
            font-size: 0.9rem;
            font-weight: 600;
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
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="checkout.php"><i class="fas fa-arrow-left me-2"></i>Back to Checkout</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5 flex-grow-1">
        
        <!-- This form submits all data to place_order.php -->
        <form action="place_order.php" method="POST">
        
            <!-- 
                *** CRITICAL PART ***
                Pass all the data from the previous page as hidden fields
            -->
            <input type="hidden" name="address_id" value="<?php echo htmlspecialchars($address_id); ?>">
            <input type="hidden" name="shipping_option" value="<?php echo htmlspecialchars($shipping_option); ?>">
            <input type="hidden" name="payment_method" value="<?php echo htmlspecialchars($payment_method); ?>">
            <input type="hidden" name="total_price" value="<?php echo htmlspecialchars($total_price); ?>">
            
            <!-- Pass new address fields (if they exist) -->
            <input type="hidden" name="recipient_name" value="<?php echo htmlspecialchars($recipient_name); ?>">
            <input type="hidden" name="phone_number" value="<?php echo htmlspecialchars($phone_number); ?>">
            <input type="hidden" name="full_address" value="<?php echo htmlspecialchars($full_address); ?>">
            <input type="hidden" name="address_label" value="<?php echo htmlspecialchars($address_label); ?>">
            
            
            <div class="payment-card">
                <div class="payment-header">
                    <p class="payment-subtitle">Total Amount to Pay</p>
                    <div class="payment-total">RM<?php echo number_format($total_price, 2); ?></div>
                </div>

                <div class="payment-body">

                    <?php if ($payment_method == 'Online Banking'): ?>
                        <!-- --- Online Banking / FPX --- -->
                        <h4 class="text-center font-family-teko text-uppercase mb-3">Select Your Bank (FPX)</h4>
                        <p class="text-center text-muted small mb-4">This is a simulation. Click any bank to proceed securely.</p>
                        
                        <div class="bank-list">
                            <img src="https://placehold.co/120x50/004a99/FFF?text=Maybank" alt="Maybank" class="bank-logo" onclick="selectBank(this)">
                            <img src="https://placehold.co/120x50/FF0000/FFF?text=CIMB" alt="CIMB" class="bank-logo" onclick="selectBank(this)">
                            <img src="https://placehold.co/120x50/000/FFF?text=Public+Bank" alt="Public Bank" class="bank-logo" onclick="selectBank(this)">
                            <img src="https://placehold.co/120x50/D6001C/FFF?text=Hong+Leong" alt="Hong Leong Bank" class="bank-logo" onclick="selectBank(this)">
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn-confirm">Make Payment <i class="fas fa-lock ms-2"></i></button>
                        </div>

                    <?php elseif ($payment_method == 'E-Wallet'): ?>
                        <!-- --- E-Wallet --- -->
                        <h4 class="text-center font-family-teko text-uppercase mb-3">Scan to Pay</h4>
                        <p class="text-center text-muted small mb-4">Please scan the QR code with your chosen E-Wallet app.</p>
                        
                        <div class="text-center mb-4">
                            <img src="https://placehold.co/250x250/eee/000?text=Simulated+QR+Code" alt="Simulated QR Code" class="qr-code">
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn-confirm">I have paid <i class="fas fa-check-circle ms-2"></i></button>
                        </div>

                    <?php elseif ($payment_method == 'Cash on Delivery'): ?>
                        <!-- --- Cash on Delivery --- -->
                        <div class="text-center">
                            <i class="fas fa-hand-holding-usd fa-4x text-muted mb-3"></i>
                            <h4 class="font-family-teko text-uppercase mb-3">Cash on Delivery</h4>
                            <p class="text-muted">You have selected to pay with cash upon delivery. Please ensure you have the exact amount ready.</p>
                            
                            <div class="alert alert-warning d-inline-block mt-2">
                                <i class="fas fa-info-circle me-2"></i> Payment will be collected by the courier.
                            </div>
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn-confirm">Confirm Order <i class="fas fa-check ms-2"></i></button>
                        </div>
                        
                    <?php endif; ?>
                    
                    <div class="secure-badge">
                        <i class="fas fa-lock me-1"></i> 256-bit SSL Encrypted Transaction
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectBank(element) {
            // Remove 'selected' class from all logos
            document.querySelectorAll('.bank-logo').forEach(el => el.classList.remove('selected'));
            // Add 'selected' class to clicked logo
            element.classList.add('selected');
        }
    </script>
    <?php include 'instant.php'; ?>
</body>
</html>