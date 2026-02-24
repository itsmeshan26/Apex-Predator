<?php
// This is for product_detail.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Get the Product ---
$product_id = 0;
$product = null;
$error_message = '';

if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    
    // Fetch product from database
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $product = $result->fetch_assoc();
    } else {
        $error_message = "Product not found.";
    }
    $stmt->close();
} else {
    $error_message = "No product specified.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Title changes based on product -->
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product Detail'; ?> - Apex Predator</title>
    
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

        /* --- PRODUCT DETAIL STYLES --- */
        .product-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background: white;
            overflow: hidden;
            margin-top: 2rem;
        }
        
        .product-detail-img {
            width: 100%;
            height: auto;
            max-height: 600px;
            object-fit: contain;
            border-radius: 8px;
            padding: 1rem;
            background: #fff;
        }

        .product-category {
            background-color: var(--dark-bg);
            color: white;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 1rem;
            letter-spacing: 1px;
        }
        
        .product-title {
            font-family: 'Teko', sans-serif;
            font-size: 3.5rem;
            line-height: 1;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin-bottom: 0.5rem;
        }
        
        .product-price {
            font-family: 'Teko', sans-serif;
            font-size: 2.5rem;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .product-desc {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #555;
            margin-bottom: 2rem;
        }
        
        .stock-status {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .text-success { color: #198754 !important; }
        .text-warning { color: #ffc107 !important; }
        .text-danger { color: var(--primary-color) !important; }

        .quantity-label {
            font-family: 'Teko', sans-serif;
            font-size: 1.2rem;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .quantity-select {
            width: 100%;
            max-width: 100px;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1.1rem;
            text-align: center;
            font-weight: 600;
        }
        .quantity-select:focus {
            border-color: var(--primary-color);
            box-shadow: none;
        }

        .btn-add-cart {
            background-color: var(--primary-color);
            color: white;
            border: none;
            text-transform: uppercase;
            font-family: 'Teko', sans-serif;
            font-size: 1.6rem;
            padding: 10px 0;
            letter-spacing: 1px;
            border-radius: 6px;
            width: 100%;
            transition: all 0.3s;
            clip-path: polygon(5% 0, 100% 0, 100% 100%, 0 100%, 0 20%);
        }
        .btn-add-cart:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
            color: white;
        }
        .btn-add-cart:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .divider {
            height: 1px;
            background-color: #eee;
            margin: 1.5rem 0;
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

        <?php if ($error_message): ?>
            <!-- Show error if product not found -->
            <div class="alert alert-danger text-center shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo htmlspecialchars($error_message); ?>
                <a href="index.php" class="alert-link ms-2">Go back to store</a>
            </div>
            
        <?php elseif ($product): ?>
            <!-- Product Found: Display Details -->
            <div class="product-card">
                <div class="row g-0">
                    <div class="col-lg-6 bg-white d-flex align-items-center justify-content-center p-4">
                        <!-- Product Image -->
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-detail-img">
                    </div>
                    
                    <div class="col-lg-6 p-4 p-md-5 d-flex flex-column bg-light">
                        <!-- Product Info -->
                        <div>
                            <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                            <div class="product-price">RM<?php echo number_format($product['price'], 2); ?></div>
                            
                            <div class="divider"></div>
                            
                            <p class="product-desc"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                            
                            <div class="stock-status">
                                <?php if ($product['stock'] > 10): ?>
                                    <span class="text-success"><i class="fas fa-check-circle me-2"></i> In Stock (<?php echo $product['stock']; ?> available)</span>
                                <?php elseif ($product['stock'] > 0): ?>
                                    <span class="text-warning"><i class="fas fa-exclamation-circle me-2"></i> Low Stock: Only <?php echo $product['stock']; ?> left!</span>
                                <?php else: ?>
                                    <span class="text-danger"><i class="fas fa-times-circle me-2"></i> Out of Stock</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Add to Cart Form -->
                        <form action="cart.php" method="POST" class="mt-auto">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            
                            <div class="row align-items-end g-3">
                                <div class="col-4 col-md-3">
                                    <label for="quantity" class="quantity-label">Qty</label>
                                    <?php if ($product['stock'] > 0): ?>
                                        <input type="number" class="form-control quantity-select" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                    <?php else: ?>
                                        <input type="number" class="form-control quantity-select" id="quantity" name="quantity" value="0" disabled>
                                    <?php endif; ?>
                                </div>
                                <div class="col-8 col-md-9">
                                    <button type="submit" class="btn-add-cart" <?php echo ($product['stock'] <= 0) ? 'disabled' : ''; ?>>
                                        <?php echo ($product['stock'] <= 0) ? 'Unavailable' : 'Add to Cart <i class="fas fa-shopping-bag ms-2"></i>'; ?>
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="index.php" class="text-decoration-none text-muted fw-bold text-uppercase"><i class="fas fa-arrow-left me-2"></i> Back to Products</a>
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