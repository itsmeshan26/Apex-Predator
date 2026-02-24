<?php
// This is for order_confirmation.php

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

// 2. Check if an order_id was passed from place_order.php
if (!isset($_SESSION['order_id'])) {
    // No order ID, maybe they refreshed? Send to homepage.
    $_SESSION['message'] = "You do not have a recent order to display.";
    header('Location: index.php');
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$order_id = (int)$_SESSION['order_id'];

// --- Fetch Order Details ---
$order = null;
$order_items = array();
$shipping_address = null;

// 1. Get the main order details
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt_order->bind_param("ii", $order_id, $user_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();

if ($result_order->num_rows == 1) {
    $order = $result_order->fetch_assoc();
    
    // 2. Get the shipping address for this order
    $stmt_addr = $conn->prepare("SELECT * FROM user_addresses WHERE id = ? AND user_id = ?");
    $stmt_addr->bind_param("ii", $order['address_id'], $user_id);
    $stmt_addr->execute();
    $shipping_address = $stmt_addr->get_result()->fetch_assoc();
    $stmt_addr->close();
    
    // 3. Get all items for this order
    $sql_items = "SELECT oi.*, p.name, p.image_url 
                  FROM order_items oi 
                  JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id = ?";
    $stmt_items = $conn->prepare($sql_items);
    $stmt_items->bind_param("i", $order_id);
    $stmt_items->execute();
    $result_items = $stmt_items->get_result();
    while ($row = $result_items->fetch_assoc()) {
        $order_items[] = $row;
    }
    $stmt_items->close();
    
} else {
    // Order not found or doesn't belong to this user
    $_SESSION['message'] = "Could not find the specified order.";
    header('Location: index.php');
    exit();
}

$stmt_order->close();
$conn->close();

// Clear the session variable so this page doesn't load again on refresh
unset($_SESSION['order_id']);

// Get the success message from place_order.php
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // Clear message after displaying
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed! - Apex Predator</title>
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

        /* --- CONFIRMATION CARD --- */
        .success-banner {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(25, 135, 84, 0.3);
        }
        .success-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            animation: bounceIn 1s;
        }
        .success-title {
            font-family: 'Teko', sans-serif;
            font-size: 3rem;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .order-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background: white;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .card-header-custom {
            background-color: var(--dark-bg);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-body-custom {
            padding: 2rem;
        }

        .section-title {
            font-family: 'Teko', sans-serif;
            font-size: 1.5rem;
            text-transform: uppercase;
            color: var(--dark-bg);
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 1.5rem;
        }

        .info-group {
            margin-bottom: 1.5rem;
        }
        .info-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .info-text {
            font-size: 1.1rem;
            font-weight: 500;
        }

        .order-summary-img { 
            width: 70px; 
            height: 70px; 
            object-fit: contain; 
            border-radius: 8px;
            border: 1px solid #eee;
            padding: 5px;
        }

        .table-custom th {
            background-color: #f8f9fa;
            color: var(--dark-bg);
            font-family: 'Teko', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 1px;
            border: none;
            text-transform: uppercase;
        }

        .status-badge {
            font-family: 'Teko', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 1rem;
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .btn-home {
            background-color: var(--dark-bg);
            color: white;
            border: none;
            text-transform: uppercase;
            font-family: 'Teko', sans-serif;
            font-size: 1.4rem;
            padding: 10px 30px;
            letter-spacing: 1px;
            border-radius: 6px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-home:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); opacity: 1; }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); }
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
                <li class="nav-item"><a class="nav-link" href="index.php">Continue Shopping</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Success Message -->
                <div class="success-banner">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h2 class="success-title">Order Placed Successfully!</h2>
                    <p class="lead mb-0"><?php echo htmlspecialchars($message); ?></p>
                </div>

                <div class="order-card">
                    <div class="card-header-custom">
                        <div>
                            <h3 class="m-0 font-family-teko text-uppercase">Order #<?php echo htmlspecialchars($order['id']); ?></h3>
                            <small class="opacity-75"><i class="far fa-clock me-1"></i> Placed on <?php echo htmlspecialchars(date('d M Y, g:i A', strtotime($order['created_at']))); ?></small>
                        </div>
                        <div>
                            <span class="status-badge"><?php echo htmlspecialchars($order['order_status']); ?></span>
                        </div>
                    </div>
                    
                    <div class="card-body-custom">
                        <div class="row g-5">
                            <!-- Left: Order Details -->
                            <div class="col-md-6">
                                <h4 class="section-title">Order Information</h4>
                                
                                <div class="info-group">
                                    <div class="info-label">Total Amount</div>
                                    <div class="info-text text-danger fw-bold fs-3 font-family-teko">RM<?php echo number_format($order['total_price'], 2); ?></div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-6">
                                        <div class="info-group">
                                            <div class="info-label">Payment Method</div>
                                            <div class="info-text"><i class="fas fa-credit-card me-2 text-muted"></i> <?php echo htmlspecialchars($order['payment_method']); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="info-group">
                                            <div class="info-label">Shipping Method</div>
                                            <div class="info-text"><i class="fas fa-truck me-2 text-muted"></i> <?php echo htmlspecialchars($order['shipping_option']); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right: Shipping Address -->
                            <div class="col-md-6">
                                <h4 class="section-title">Shipping Address</h4>
                                <?php if ($shipping_address): ?>
                                    <div class="card bg-light border-0 p-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                            <strong class="text-uppercase"><?php echo htmlspecialchars($shipping_address['address_label']); ?></strong>
                                        </div>
                                        <div class="ps-4">
                                            <strong><?php echo htmlspecialchars($shipping_address['recipient_name']); ?></strong><br>
                                            <span class="text-muted"><?php echo nl2br(htmlspecialchars($shipping_address['full_address'])); ?></span><br>
                                            <span class="text-muted small mt-2 d-block"><i class="fas fa-phone-alt me-1"></i> <?php echo htmlspecialchars($shipping_address['phone_number']); ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <h4 class="section-title mt-4">Items Purchased</h4>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                                <thead>
                                    <tr>
                                        <th colspan="2">Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): ?>
                                    <tr>
                                        <td style="width: 80px;">
                                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="order-summary-img">
                                        </td>
                                        <td><span class="fw-bold text-dark"><?php echo htmlspecialchars($item['name']); ?></span></td>
                                        <td class="text-center">x<?php echo htmlspecialchars($item['quantity']); ?></td>
                                        <td class="text-end text-muted">RM<?php echo number_format($item['price_at_purchase'], 2); ?></td>
                                        <td class="text-end fw-bold">RM<?php echo number_format($item['price_at_purchase'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="index.php" class="btn-home"><i class="fas fa-home me-2"></i> Back to Store</a>
                </div>

            </div>
        </div>
    </div> <!-- /container -->

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <small>&copy; 2025 Apex Predator. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php include 'instant.php'; ?>
</body>
</html>