<?php
// This is for view_cart.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// Initialize cart array and total
$cart_items = array();
$cart_total = 0;

// Check if the cart session variable exists and is not empty
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    
    // Get all product IDs from the cart
    $product_ids = array_keys($_SESSION['cart']);
    
    // Create placeholders for the SQL IN clause (e.g., ?,?,?)
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    // Prepare the SQL statement to fetch all products in the cart
    $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    
    // Dynamically bind parameters
    $types = str_repeat('i', count($product_ids)); // 'i' for each integer ID
    $stmt->bind_param($types, ...$product_ids);
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            $product_id = $product['id'];
            $quantity = $_SESSION['cart'][$product_id];
            
            // Check if quantity exceeds stock
            if ($quantity > $product['stock']) {
                $quantity = $product['stock']; // Cap at max stock
                $_SESSION['cart'][$product_id] = $quantity; // Update session
                $_SESSION['message'] = "One or more item quantities were adjusted to available stock.";
            }
            
            $subtotal = $product['price'] * $quantity;
            $cart_total += $subtotal;
            
            // Add product and cart data to our items array
            $cart_items[] = [
                'id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'],
                'image_url' => $product['image_url'],
                'stock' => $product['stock'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    }
    $stmt->close();
}

// Handle displaying and clearing session messages
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // Clear the message after displaying it
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart - Apex Predator</title>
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

        /* --- NAVBAR (Matches index.php) --- */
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

        /* --- CART STYLES --- */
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

        .cart-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: white;
            overflow: hidden;
        }

        .table-custom th {
            background-color: var(--dark-bg);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.2rem;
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

        .cart-img { 
            width: 80px; 
            height: 80px; 
            object-fit: contain; 
            border-radius: 8px; 
            background: #fff;
            border: 1px solid #eee;
            padding: 5px;
        }
        
        .product-link {
            text-decoration: none;
            color: var(--dark-bg);
            font-weight: 700;
            font-size: 1.1rem;
            transition: color 0.2s;
        }
        .product-link:hover { color: var(--primary-color); }

        .quantity-input { 
            width: 70px; 
            text-align: center;
            border: 2px solid #eee;
            border-radius: 6px;
            font-weight: 600;
        }
        .quantity-input:focus {
            border-color: var(--primary-color);
            box-shadow: none;
        }

        .btn-custom-primary {
            background-color: var(--dark-bg);
            color: white;
            border: none;
            text-transform: uppercase;
            font-family: 'Teko', sans-serif;
            font-size: 1.2rem;
            padding: 8px 20px;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-custom-primary:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-custom-checkout {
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
        .btn-custom-checkout:hover {
            background-color: var(--primary-hover);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="maintenance.php">Maintenance</a></li>
                     <a class="nav-link" href="engine_simulator.php"><i class="fas fa-cube me-1"></i>Simulator</a>                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link active" href="view_cart.php"><i class="fas fa-shopping-cart me-1"></i>Cart</a></li>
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
            <h1 class="page-title"><i class="fas fa-shopping-cart me-3 text-danger"></i> Your Shopping Cart</h1>
        </div>

        <!-- Display Session Message -->
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <!-- Cart is Empty -->
            <div class="cart-card p-5 text-center">
                <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                <h2 class="mb-3 font-family-teko">Your Cart is Empty</h2>
                <p class="text-muted mb-4">Looks like you haven't added any parts yet.</p>
                <a href="index.php" class="btn btn-custom-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            <!-- Cart Has Items -->
            <form action="cart.php" method="POST">
                <input type="hidden" name="action" value="update">
                <div class="row g-4">
                    <!-- Left Side: Items List -->
                    <div class="col-lg-8">
                        <div class="cart-card">
                            <div class="table-responsive">
                                <table class="table table-custom mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col" colspan="2">Product</th>
                                            <th scope="col">Price</th>
                                            <th scope="col" class="text-center">Quantity</th>
                                            <th scope="col">Total</th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart_items as $item): ?>
                                            <tr>
                                                <td style="width: 100px;">
                                                    <a href="product_detail.php?id=<?php echo $item['id']; ?>">
                                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-img">
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="product_detail.php?id=<?php echo $item['id']; ?>" class="product-link">
                                                        <?php echo htmlspecialchars($item['name']); ?>
                                                    </a>
                                                    <?php if ($item['quantity'] > $item['stock']): ?>
                                                        <div class="mt-1"><small class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> Only <?php echo $item['stock']; ?> left!</small></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="fw-bold">RM<?php echo number_format($item['price'], 2); ?></td>
                                                <td class="text-center">
                                                    <input type="number" name="quantities[<?php echo $item['id']; ?>]" class="form-control quantity-input mx-auto" value="<?php echo $item['quantity']; ?>" min="0" max="<?php echo $item['stock']; ?>">
                                                </td>
                                                <td class="fw-bold text-danger">RM<?php echo number_format($item['subtotal'], 2); ?></td>
                                                <td class="text-end">
                                                    <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Remove item?');" title="Remove Item">
                                                        <i class="fas fa-times"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-3">
                            <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                            <button type="submit" class="btn btn-custom-primary"><i class="fas fa-sync-alt me-2"></i> Update Cart</button>
                        </div>
                    </div>

                    <!-- Right Side: Summary -->
                    <div class="col-lg-4">
                        <div class="summary-card shadow">
                            <h3 class="summary-title">Order Summary</h3>
                            
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>RM<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            <div class="summary-row text-white-50">
                                <span>Shipping</span>
                                <span>Calculated at checkout</span>
                            </div>
                            
                            <hr class="border-secondary">
                            
                            <div class="summary-total">
                                <span>Total</span>
                                <span>RM<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            
                            <a href="checkout.php" class="btn btn-custom-checkout">
                                Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            
                            <div class="mt-4 text-center text-white-50 small">
                                <i class="fas fa-lock me-1"></i> Secure Checkout
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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