<?php
// This is for order_detail.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Security Checks ---
// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "You must be logged in to view your order history.";
    header('Location: login.php');
    exit();
}

// 2. Check if an Order ID is provided in the URL
if (!isset($_GET['id'])) {
    $_SESSION['message'] = "No order specified.";
    header('Location: order_history.php');
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$order_id = (int)$_GET['id']; // Get order ID from URL

// --- Fetch Order Details (Must match user_id for security) ---
$order = null;
$order_items = array();
$shipping_address = null;

// 1. Get the main order details
// We MUST check that the order_id belongs to the logged-in user_id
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
    header('Location: order_history.php');
    exit();
}

$stmt_order->close();
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Detail #<?php echo $order_id; ?> - Apex Predator</title>
    <!-- Load Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300;400;500;600;700&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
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

        /* --- PAGE CONTENT --- */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .detail-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: white;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .detail-header {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .detail-body {
            padding: 2rem;
        }

        .info-label {
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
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
            background-color: var(--dark-bg);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.1rem;
            font-weight: 500;
            letter-spacing: 1px;
            border: none;
            padding: 12px;
            text-transform: uppercase;
        }
        
        .status-badge {
            font-family: 'Teko', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 1rem;
        }
        .badge-pending { background-color: #ffc107; color: #000; }
        .badge-completed { background-color: #198754; color: #fff; }
        .badge-shipped { background-color: #0dcaf0; color: #000; }
        .badge-cancelled { background-color: #dc3545; color: #fff; }

        .btn-back {
            background: transparent;
            color: var(--text-muted);
            border: 2px solid #ddd;
            padding: 8px 20px;
            font-family: 'Teko', sans-serif;
            font-size: 1.1rem;
            text-transform: uppercase;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-back:hover {
            border-color: var(--dark-bg);
            color: var(--dark-bg);
            background: #fff;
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
                        <li class="nav-item"><a class="nav-link active" href="order_history.php">Orders</a></li>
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
            <h1 class="page-title">Order Details</h1>
            <a href="order_history.php" class="btn-back"><i class="fas fa-arrow-left me-2"></i> Back to Orders</a>
        </div>

        <div class="detail-card">
            <div class="detail-header">
                <div>
                    <h3 class="m-0 font-family-teko text-uppercase">Order #<?php echo htmlspecialchars($order['id']); ?></h3>
                    <small class="text-muted"><i class="far fa-clock me-1"></i> Placed on <?php echo htmlspecialchars(date('d M Y, g:i A', strtotime($order['created_at']))); ?></small>
                </div>
                <div>
                    <span class="status-badge 
                        <?php 
                        if ($order['order_status'] == 'Pending') echo 'badge-pending';
                        elseif ($order['order_status'] == 'Completed') echo 'badge-completed';
                        elseif ($order['order_status'] == 'Shipped') echo 'badge-shipped';
                        elseif ($order['order_status'] == 'Cancelled') echo 'badge-cancelled';
                        else echo 'badge-default';
                        ?>">
                        <?php echo htmlspecialchars($order['order_status']); ?>
                    </span>
                </div>
            </div>
            
            <div class="detail-body">
                <div class="row mb-5">
                    <div class="col-md-6">
                        <div class="info-label">Payment & Shipping</div>
                        <div class="info-value">
                            <p class="mb-1"><i class="fas fa-credit-card me-2 text-muted"></i> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                            <p class="mb-0"><i class="fas fa-truck me-2 text-muted"></i> <?php echo htmlspecialchars($order['shipping_option']); ?></p>
                        </div>
                        
                        <div class="info-label">Order Total</div>
                        <div class="info-value text-danger fs-3 fw-bold font-family-teko">
                            RM<?php echo number_format($order['total_price'], 2); ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="info-label">Shipping Address</div>
                        <div class="info-value">
                            <?php if ($shipping_address): ?>
                                <div class="card bg-light border-0 p-3">
                                    <strong><?php echo htmlspecialchars($shipping_address['recipient_name']); ?></strong> 
                                    <span class="badge bg-secondary ms-2"><?php echo htmlspecialchars($shipping_address['address_label']); ?></span><br>
                                    <span class="text-muted"><?php echo nl2br(htmlspecialchars($shipping_address['full_address'])); ?></span><br>
                                    <span class="text-muted"><i class="fas fa-phone-alt me-2"></i><?php echo htmlspecialchars($shipping_address['phone_number']); ?></span>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Address details not available.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <h4 class="font-family-teko text-uppercase mb-3 border-bottom pb-2">Items Purchased</h4>
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th colspan="2">Product</th>
                                <th class="text-center">Quantity</th>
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
                                <td>
                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($item['name']); ?></span>
                                </td>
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