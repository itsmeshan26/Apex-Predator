<?php
// This is for order_history.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Security Check ---
// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "You must be logged in to view your order history.";
    header('Location: login.php');
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$orders = array();

// --- Fetch all orders for this user ---
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Order History - Apex Predator</title>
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
        .page-title {
            font-family: 'Teko', sans-serif;
            font-size: 3.5rem;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
            padding-left: 20px;
        }

        .orders-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: white;
            overflow: hidden;
        }

        .table-custom {
            margin-bottom: 0;
        }

        .table-custom th {
            background-color: var(--dark-bg);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.2rem;
            font-weight: 500;
            letter-spacing: 1px;
            border: none;
            padding: 18px;
            text-transform: uppercase;
        }
        
        .table-custom td {
            vertical-align: middle;
            padding: 18px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 1.05rem;
        }
        
        .table-custom tr:last-child td {
            border-bottom: none;
        }
        
        .table-custom tr:hover {
            background-color: #fcfcfc;
        }

        .status-badge {
            font-family: 'Teko', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .badge-pending { background-color: #ffc107; color: #000; }
        .badge-completed { background-color: #198754; color: #fff; }
        .badge-shipped { background-color: #0dcaf0; color: #000; }
        .badge-cancelled { background-color: #dc3545; color: #fff; }
        .badge-default { background-color: #6c757d; color: #fff; }

        .btn-view {
            background-color: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 6px 15px;
            font-family: 'Teko', sans-serif;
            font-size: 1rem;
            text-transform: uppercase;
            border-radius: 4px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-view:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* --- FOOTER (Matches index.php) --- */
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
                     <a class="nav-link" href="engine_simulator.php"><i class="fas fa-cube me-1"></i>Simulator</a>                    </li>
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
        <h1 class="page-title">My Order History</h1>

        <?php if (empty($orders)): ?>
            <div class="alert alert-info shadow-sm border-0 p-4" role="alert">
                <h4 class="alert-heading font-family-teko text-uppercase"><i class="fas fa-info-circle me-2"></i> No Orders Yet</h4>
                <p>You haven't placed any orders with us. Check out our latest performance parts!</p>
                <hr>
                <a href="index.php" class="btn btn-view">Start Shopping <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        <?php else: ?>
            <div class="orders-card">
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Order ID</th>
                                <th scope="col">Date</th>
                                <th scope="col">Total Price</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td class="fw-bold">#<?php echo htmlspecialchars($order['id']); ?></td>
                                    <td><i class="far fa-calendar-alt me-2 text-muted"></i><?php echo htmlspecialchars(date('d M Y', strtotime($order['created_at']))); ?></td>
                                    <td class="fw-bold text-success">RM<?php echo number_format($order['total_price'], 2); ?></td>
                                    
                                    <!-- Dynamic Badge Logic -->
                                    <td>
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
                                    </td>
                                    
                                    <td class="text-end">
                                        <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn-view">
                                            View Details <i class="fas fa-chevron-right ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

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