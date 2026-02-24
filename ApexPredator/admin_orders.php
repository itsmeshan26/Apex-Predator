<?php
// This is for admin_orders.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Security Check ---
// 1. Check if user is logged in and has appropriate access level
// Allow both 'admin' and 'super_admin' to access this page
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] != 'super_admin')) {
    $_SESSION['message'] = "You must be an admin to access this page.";
    header('Location: login.php');
    exit();
}

$message = '';

// --- Handle Order Status Update ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['order_status'];
    
    // List of allowed statuses
    $allowed_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
    
    if (in_array($new_status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        
        if ($stmt->execute()) {
            $message = "Order #$order_id status updated to '$new_status'.";
        } else {
            $message = "Error updating status: " . $conn->error;
        }
        $stmt->close();
    } else {
        $message = "Invalid status selected.";
    }
}

// --- Fetch All Orders ---
$orders = array();
// We JOIN with the users table to get the customer's username
$sql = "SELECT orders.*, users.username 
        FROM orders 
        JOIN users ON orders.user_id = users.id 
        ORDER BY orders.created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$conn->close();

// This is the list of options for the dropdown
$order_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin Dashboard</title>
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
            font-size: 3rem;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
            padding-left: 20px;
        }

        .admin-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: white;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-custom th {
            background-color: var(--dark-bg);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.1rem;
            font-weight: 500;
            letter-spacing: 1px;
            border: none;
            padding: 15px;
            text-transform: uppercase;
        }
        
        .table-custom td {
            vertical-align: middle;
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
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

        .status-select {
            border: 2px solid #eee;
            border-radius: 6px;
            font-size: 0.9rem;
            padding: 5px 10px;
            cursor: pointer;
        }
        .status-select:focus {
            border-color: var(--primary-color);
            box-shadow: none;
        }

        .btn-update {
            background-color: var(--dark-bg);
            color: white;
            border: none;
            padding: 6px 15px;
            font-family: 'Teko', sans-serif;
            font-size: 1rem;
            text-transform: uppercase;
            border-radius: 6px;
            transition: all 0.3s;
        }
        .btn-update:hover {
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
                    <li class="nav-item"><a class="nav-link" href="admin.php">Manage Products</a></li>
                    <li class="nav-item"><a class="nav-link active" href="admin_orders.php">Manage Orders</a></li>
                    
                    <!-- ONLY SHOW FOR SUPER ADMIN -->
                    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'super_admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="manage_users.php">Manage Users</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item"><a class="nav-link" href="index.php">View Store</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5 flex-grow-1">
        <div class="page-header">
            <h1 class="page-title">Manage All Orders</h1>
        </div>

        <!-- Display Messages -->
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Orders Table -->
        <div class="admin-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 10%">Order ID</th>
                                <th style="width: 15%">Date</th>
                                <th style="width: 15%">Customer</th>
                                <th style="width: 15%">Total</th>
                                <th style="width: 15%">Current Status</th>
                                <th style="width: 30%">Update Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">No orders found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td class="fw-bold">#<?php echo $order['id']; ?></td>
                                        <td><small class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?php echo htmlspecialchars(date('d M Y', strtotime($order['created_at']))); ?></small></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($order['username']); ?></td>
                                        <td class="text-success fw-bold">RM<?php echo number_format($order['total_price'], 2); ?></td>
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
                                        <td>
                                            <!-- Update Status Form -->
                                            <form action="admin_orders.php" method="POST" class="d-flex align-items-center">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="order_status" class="form-select status-select me-2">
                                                    <?php foreach ($order_statuses as $status): ?>
                                                        <option value="<?php echo $status; ?>" <?php echo ($order['order_status'] == $status) ? 'selected' : ''; ?>>
                                                            <?php echo $status; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" name="update_status" class="btn-update">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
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