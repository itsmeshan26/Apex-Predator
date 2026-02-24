<?php
// This is for index.php

include 'db.php'; // Include the database connection

// Start the session at the top of every PHP file that needs to access session variables
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apex Predator Parts</title>
    <!-- Load Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300;400;500;600;700&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- GLOBAL STYLES --- */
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
            overflow-x: hidden;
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

        /* --- HERO SECTION --- */
        .hero-section {
            position: relative;
            background: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1920&auto=format&fit=crop'); /* Realistic Car Image */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 8rem 0;
            text-align: left;
            overflow: hidden;
        }
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.6) 50%, rgba(0,0,0,0.2) 100%);
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero-title {
            font-family: 'Teko', sans-serif;
            font-size: 5.5rem;
            line-height: 0.9;
            text-transform: uppercase;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }
        .hero-title span { color: var(--primary-color); }
        .hero-text {
            font-size: 1.4rem;
            max-width: 600px;
            margin-bottom: 2.5rem;
            color: #ddd;
            font-weight: 500;
        }
        .btn-hero {
            background-color: var(--primary-color);
            color: white;
            padding: 12px 35px;
            font-family: 'Teko', sans-serif;
            font-size: 1.5rem;
            text-transform: uppercase;
            border: none;
            border-radius: 0;
            transition: all 0.3s;
            letter-spacing: 1px;
            clip-path: polygon(10% 0, 100% 0, 100% 70%, 90% 100%, 0 100%, 0 30%);
            text-decoration: none;
            display: inline-block;
        }
        .btn-hero:hover {
            background-color: white;
            color: var(--dark-bg);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(230, 57, 70, 0.4);
        }

        /* --- SECTION HEADERS --- */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 3rem;
            border-bottom: 1px solid #ddd;
            padding-bottom: 1rem;
        }
        .section-title {
            font-family: 'Teko', sans-serif;
            font-size: 3rem;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin: 0;
            position: relative;
        }
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: -1rem;
            width: 80px;
            height: 4px;
            background-color: var(--primary-color);
        }

        /* --- PRODUCT CARDS --- */
        .product-card {
            border: none;
            border-radius: 8px;
            background: var(--card-bg);
            height: 100%;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
            position: relative;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--primary-color);
            color: white;
            padding: 4px 12px;
            font-family: 'Teko', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            z-index: 2;
            clip-path: polygon(10% 0, 100% 0, 100% 100%, 0 100%, 0 20%);
        }

        .product-img-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background-color: #fff;
            border-bottom: 1px solid #f0f0f0;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 20px;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-img { transform: scale(1.1); }

        .card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-meta {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .card-title {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1.3rem;
            line-height: 1.2;
            margin-bottom: 1rem;
            color: var(--dark-bg);
            transition: color 0.3s;
        }
        .product-card:hover .card-title { color: var(--primary-color); }

        .card-footer-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            border-top: 1px solid #eee;
            padding-top: 1rem;
        }

        .price-tag {
            font-family: 'Teko', sans-serif;
            font-size: 2rem;
            color: var(--dark-bg);
            font-weight: 700;
            line-height: 1;
            margin: 0;
        }

        .btn-view {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 5px 15px;
            font-family: 'Teko', sans-serif;
            font-size: 1.1rem;
            text-transform: uppercase;
            font-weight: 600;
            transition: all 0.3s;
        }

        .product-card:hover .btn-view {
            background: var(--primary-color);
            color: white;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #111;
            color: #888;
            padding: 4rem 0 2rem;
            margin-top: 5rem;
            border-top: 4px solid var(--primary-color);
        }
        .footer-brand {
            font-family: 'Teko', sans-serif;
            font-size: 2.5rem;
            color: white;
            text-transform: uppercase;
            margin-bottom: 1rem;
            display: inline-block;
            text-decoration: none;
        }
        .footer-brand span { color: var(--primary-color); }
        .hover-white:hover { color: white !important; }
        
        /* Popover Customization */
        .popover {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            font-family: 'Rajdhani', sans-serif;
        }
        .popover-header {
            background-color: var(--dark-bg);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.3rem;
            padding: 0.8rem 1rem;
        }
        .popover-body {
            padding: 1rem;
            font-size: 1rem;
            color: #444;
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <!-- NEW LINK: Catalog -->
                        <a class="nav-link" href="all_products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="maintenance.php">Maintenance</a>
                    </li>
                    <li class="nav-item">
                     <a class="nav-link" href="engine_simulator.php"><i class="fas fa-cube me-1"></i>Simulator</a>                    </li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="view_cart.php"><i class="fas fa-shopping-cart me-1"></i>Cart</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="order_history.php">Orders</a>
                        </li>
                        <?php if (isset($_SESSION['user_type']) && ($_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'super_admin')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin.php">Dashboard</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="hero-title">Dominate <br><span>The Tarmac</span></h1>
            <p class="hero-text">Precision engineering for the ultimate driving machine. Shop our curated selection of high-performance parts and maintenance essentials.</p>
            <!-- Link to Full Catalog -->
            <a href="all_products.php" class="btn btn-hero">Shop Now <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container" id="products">
        
        <!-- Product Grid Header -->
        <div class="section-header">
            <h2 class="section-title">Latest Arrivals</h2>
            <!-- Link to Full Catalog -->
            <a href="all_products.php" class="text-decoration-none text-muted fw-bold text-uppercase">View All <i class="fas fa-chevron-right ms-1"></i></a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
            
            <?php
            // Re-establish connection just in case it was closed
            if (empty($conn) || !$conn->ping()) {
                include 'db.php';
            }
            
            // READ operation - Modified for Latest 10 Products by ID
            // Assuming higher ID = newer
            $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 9";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    
                    // Popover Content
                    $popover_content = '<div>';
                    $popover_content .= '<p class="mb-2">' . htmlspecialchars(substr($row['description'], 0, 150)) . '...</p>';
                    
                    if ($row['stock'] > 10) {
                        $popover_content .= '<div class="d-flex align-items-center text-success"><i class="fas fa-check-circle me-2"></i><strong>In Stock</strong></div>';
                    } elseif ($row['stock'] > 0) {
                        $popover_content .= '<div class="d-flex align-items-center text-warning"><i class="fas fa-exclamation-circle me-2"></i><strong>Low Stock (' . $row['stock'] . ')</strong></div>';
                    } else {
                        $popover_content .= '<div class="d-flex align-items-center text-danger"><i class="fas fa-times-circle me-2"></i><strong>Out of Stock</strong></div>';
                    }
                    $popover_content .= '</div>';
                    
                    echo '<div class="col">';
                    // Make the entire card a clickable link to the product detail page
                    // Add the new popover attributes here
                    echo '  <a href="product_detail.php?id=' . htmlspecialchars($row['id']) . '" 
                                class="product-card shadow-sm" 
                                data-bs-toggle="popover" 
                                data-bs-placement="top" 
                                data-bs-trigger="hover" 
                                data-bs-html="true" 
                                data-bs-content="' . htmlspecialchars($popover_content) . '" 
                                title="' . htmlspecialchars($row['name']) . '">';
                    
                    echo '    <div class="card-badge">' . htmlspecialchars($row['category']) . '</div>';

                    echo '    <div class="product-img-wrapper">';
                    echo '      <img src="' . htmlspecialchars($row['image_url']) . '" class="product-img" alt="' . htmlspecialchars($row['name']) . '">';
                    echo '    </div>';
                    
                    echo '    <div class="card-body">';
                    echo '      <div>';
                    echo '          <div class="card-meta">Apex Series</div>';
                    echo '          <h5 class="card-title">' . htmlspecialchars($row['name']) . '</h5>';
                    echo '      </div>';
                    
                    echo '      <div class="card-footer-custom">';
                    echo '          <p class="price-tag">RM' . number_format($row['price'], 2) . '</p>';
                    echo '          <button class="btn-view"><i class="fas fa-eye"></i></button>';
                    echo '      </div>';
                    
                    echo '    </div>';
                    echo '  </a>'; 
                    echo '</div>';
                }
            } else {
                echo '<div class="col-12 text-center py-5">';
                echo '  <i class="fas fa-box-open fa-3x text-muted mb-3"></i>';
                echo '  <p class="text-muted fs-4">No products found.</p>';
                echo '</div>';
            }
            $conn->close();
            ?>
            
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <a href="#" class="footer-brand">Apex<span>Predator</span></a>
                    <p>Your premier destination for high-performance automotive parts and expert maintenance advice. Driven by passion, engineered for speed.</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="text-white text-uppercase mb-3 font-family-teko">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-decoration-none text-muted hover-white">Home</a></li>
                        <li><a href="all_products.php" class="text-decoration-none text-muted hover-white">Catalog</a></li>
                        <li><a href="maintenance.php" class="text-decoration-none text-muted hover-white">Maintenance Tool</a></li>
                        <li><a href="http://localhost/CarSimulator/" class="text-decoration-none text-muted hover-white">3D Simulator</a></li>
                        <li><a href="view_cart.php" class="text-decoration-none text-muted hover-white">My Cart</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="text-white text-uppercase mb-3 font-family-teko">Contact Us</h5>
                    <p><i class="fas fa-map-marker-alt me-2 text-danger"></i> 35, Jalan PJU 1a/20a, Ara Damansara, 47301 Petaling Jaya, Selangor</p>
                    <p><i class="fas fa-phone me-2 text-danger"></i> +60 17-677 3226</p>
                    <p><i class="fas fa-envelope me-2 text-danger"></i> support@apexpredator.com</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center">
                <small>&copy; 2025 Apex Predator. All Rights Reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Load Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- NEW SCRIPT for initializing popovers -->
    <script>
        // Initialize all popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl, {
                trigger: 'hover' // Show on hover
            })
        })
    </script>
    <?php include 'instant.php'; ?>
    
</body>
</html>