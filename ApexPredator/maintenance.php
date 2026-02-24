<?php
// This is for maintenance.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// Initialize variables
$mileage = '';
$model = '';
$year = '';
$output_lines = array();
$error_message = '';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form data
    $mileage = isset($_POST['mileage']) ? trim($_POST['mileage']) : '';
    $model = isset($_POST['model']) ? trim($_POST['model']) : '';
    $year = isset($_POST['year']) ? trim($_POST['year']) : '';

    // --- Validate Input ---
    if (empty($model) || empty($year) || empty($mileage)) {
        $error_message = "All fields are required. Please enter a valid Model, Year, and Mileage.";
    } 
    elseif (!is_numeric($year) || !is_numeric($mileage)) {
        $error_message = "Year and Mileage must be numbers.";
    } 
    elseif ((int)$year <= 1900 || (int)$mileage < 0) {
        $error_message = "Please enter a valid Year (e.g., 2020) and Mileage (e.g., 50000).";
    }
    else {
        // --- Input is valid, call the Java program ---
        
        $clean_year = (int)$year;
        $clean_mileage = (int)$mileage;
        $safe_model = escapeshellarg($model);

        // Absolute path to the directory containing the class file
        $work_dir = __DIR__;
        
        // Check if class file exists
        if (!file_exists($work_dir . '/MaintenanceCalculator.class')) {
            $error_message = "Error: The Java program (MaintenanceCalculator.class) was not found in " . $work_dir . ". Please compile it.";
        } else {
            // Construct command: 
            // 1. Change directory to the working directory (cd /d handles drive letters on Windows)
            // 2. Run java with just the class name (no path needed since we are in the dir)
            // 3. Redirect stderr to stdout to capture errors
            $command = "cd /d \"$work_dir\" && java MaintenanceCalculator $safe_model $clean_year $clean_mileage 2>&1";

            // Execute the command and capture the output
            exec($command, $output_lines, $return_var);

            // Check if the Java program returned an error
            // Note: successful java execution might still output text, so we rely on return_var mostly
            // but capturing output_lines is key for the result.
            if ($return_var !== 0) {
                $error_message = "An error occurred while getting the maintenance schedule.";
                if (!empty($output_lines)) {
                     $debug_info = implode("<br>", array_map('htmlspecialchars', $output_lines));
                     $error_message .= "<br><strong>Debug Details:</strong><br>" . $debug_info;
                     $error_message .= "<br><strong>Command Executed:</strong><br>" . htmlspecialchars($command);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Schedule - Apex Predator</title>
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
        .maintenance-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background: white;
            overflow: hidden;
        }
        
        .page-title {
            font-family: 'Teko', sans-serif;
            font-size: 3.5rem;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .page-subtitle {
            text-align: center;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            font-size: 1.1rem;
        }

        .form-label {
            font-family: 'Teko', sans-serif;
            font-size: 1.3rem;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin-bottom: 0.2rem;
        }

        .form-control {
            border: 2px solid #eee;
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.1);
        }

        .btn-submit {
            background-color: var(--primary-color);
            color: white;
            border: none;
            text-transform: uppercase;
            font-family: 'Teko', sans-serif;
            font-size: 1.5rem;
            padding: 10px 0;
            letter-spacing: 1px;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        .btn-submit:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
            color: white;
        }

        /* --- RESULT BOX --- */
        .result-box {
            background-color: #f8fff9;
            border: 1px solid #d4edda;
            border-radius: 12px;
            padding: 2rem;
            margin-top: 2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }
        .result-title {
            font-family: 'Teko', sans-serif;
            font-size: 2rem;
            color: #155724;
            margin-bottom: 1rem;
            border-bottom: 2px solid #c3e6cb;
            padding-bottom: 0.5rem;
        }
        .result-lead {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        .result-list {
            list-style: none;
            padding-left: 0;
        }
        .result-list li {
            padding: 8px 0;
            border-bottom: 1px dashed #ddd;
            display: flex;
            align-items: center;
        }
        .result-list li::before {
            content: '\f0ad'; /* Wrench icon */
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: var(--primary-color);
            margin-right: 10px;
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
                    <!-- Products Link -->
                    <li class="nav-item">
                        <a class="nav-link" href="all_products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="maintenance.php">Maintenance</a>
                    </li>
                    <li class="nav-item">
                     <a class="nav-link" href="engine_simulator.php"><i class="fas fa-cube me-1"></i>Simulator</a>                    </li>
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
        
        <h1 class="page-title">Maintenance Calculator</h1>
        <p class="page-subtitle">Powered by our custom Java backend engine to keep your vehicle running at peak performance.</p>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="maintenance-card p-4 p-md-5">
                    
                    <!-- Form -->
                    <form action="maintenance.php" method="POST">
                        <div class="row g-4">
                            <!-- Car Model -->
                            <div class="col-md-6">
                                <label for="model" class="form-label">Car Model</label>
                                <input type="text" class="form-control" id="model" name="model" placeholder="e.g., Subaru WRX STI" value="<?php echo htmlspecialchars($model); ?>" required>
                            </div>
                            
                            <!-- Vehicle Year -->
                            <div class="col-md-6">
                                <label for="year" class="form-label">Vehicle Year</label>
                                <input type="number" class="form-control" id="year" name="year" placeholder="e.g., 2020" value="<?php echo htmlspecialchars($year); ?>" required>
                            </div>
                            
                            <!-- Mileage -->
                            <div class="col-12">
                                <label for="mileage" class="form-label">Current Mileage</label>
                                <input type="number" class="form-control" id="mileage" name="mileage" placeholder="e.g., 45000" value="<?php echo htmlspecialchars($mileage); ?>" required>
                                <div class="form-text">Enter the total mileage shown on your odometer.</div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-submit">Generate Schedule <i class="fas fa-cogs ms-2"></i></button>
                        </div>
                    </form>

                    <!-- Display Error -->
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger mt-4 d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-circle fa-lg me-3"></i>
                            <div><?php echo $error_message; ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Display Result -->
                    <?php if (!empty($output_lines) && $return_var === 0): ?>
                        <div class="result-box">
                            <h4 class="result-title"><i class="fas fa-clipboard-list me-2"></i> Recommended Services</h4>
                            <?php
                            // The first line from Java is the title/summary
                            echo "<p class='result-lead'>" . htmlspecialchars($output_lines[0]) . "</p>";
                            
                            // The second line is the comma-separated list
                            // We need to split by comma (,) as your Java code outputs it that way
                            if (isset($output_lines[1])) {
                                $recommendations = explode(',', $output_lines[1]);
                                echo "<ul class='result-list'>";
                                foreach ($recommendations as $rec) {
                                    echo "<li>" . htmlspecialchars(trim($rec)) . "</li>";
                                }
                                echo "</ul>";
                            }
                            ?>
                            <div class="mt-3 text-end">
                                <!-- Link to Products Catalog -->
                                <a href="all_products.php" class="btn btn-outline-success btn-sm text-uppercase fw-bold">Shop Parts for this Service</a>
                            </div>
                        </div>
                    <?php endif; ?>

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

    <!-- Load Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php include 'instant.php'; ?>
</body>
</html>