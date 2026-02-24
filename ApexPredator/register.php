<?php
// This is for register.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

$error_message = '';
$success_message = '';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error_message = "Please fill in all fields.";
    } elseif ($password != $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error_message = "Username already taken. Please choose another one.";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user (default user_type is 'customer')
            $insert_stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert_stmt->bind_param("ss", $username, $hashed_password);
            
            if ($insert_stmt->execute()) {
                $success_message = "Registration successful! You can now <a href='login.php'>login</a>.";
            } else {
                $error_message = "Registration failed. Please try again.";
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Apex Predator</title>
    <!-- Load Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300;400;500;600;700&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- GLOBAL STYLES (Matches login.php) --- */
        :root {
            --primary-color: #e63946; 
            --primary-hover: #d62839;
            --dark-bg: #111111;
            --card-bg: #ffffff;
            --text-dark: #222222;
        }

        body { 
            font-family: 'Rajdhani', sans-serif; 
            background-color: var(--dark-bg);
            color: var(--text-dark);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 450px; /* Slightly wider than login for more fields */
            overflow: hidden;
        }

        .card-header-custom {
            background-color: transparent;
            padding: 2rem 2rem 1rem;
            text-align: center;
            border-bottom: none;
        }

        .brand-logo {
            font-family: 'Teko', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--dark-bg);
            margin-bottom: 0;
            line-height: 1;
        }
        .brand-logo span { color: var(--primary-color); }
        
        .card-subtitle {
            color: #666;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .card-body-custom {
            padding: 1rem 2rem 2rem;
        }

        .form-label {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: #555;
        }

        .form-control {
            border: 2px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.1);
        }

        .btn-register {
            background-color: var(--primary-color);
            color: white;
            border: none;
            text-transform: uppercase;
            font-family: 'Teko', sans-serif;
            font-size: 1.4rem;
            padding: 8px 0;
            letter-spacing: 1px;
            border-radius: 6px;
            width: 100%;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        .btn-register:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
            color: white;
        }

        .footer-links {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        .footer-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .footer-links a:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }
        
        .divider {
            height: 1px;
            background-color: #eee;
            margin: 1.5rem 0;
        }
        
        .btn-back {
            color: #777;
            font-size: 0.85rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: color 0.2s;
        }
        .btn-back:hover { color: var(--dark-bg); }

    </style>
</head>
<body>

    <div class="register-card animate__animated animate__fadeInUp">
        
        <div class="card-header-custom">
            <h1 class="brand-logo"><i class="fas fa-flag-checkered me-2"></i>Apex<span>Predator</span></h1>
            <p class="card-subtitle">Create your new account</p>
        </div>
        
        <div class="card-body-custom">
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div><?php echo $error_message; ?></div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <div><?php echo $success_message; ?></div>
                </div>
            <?php endif; ?>

            <?php if (empty($success_message)): ?>
            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="username" name="username" placeholder="Choose a username" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="Create a password" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0" id="confirm_password" name="confirm_password" placeholder="Repeat password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-register">Register <i class="fas fa-user-plus ms-2"></i></button>
            </form>
            <?php endif; ?>
            
            <div class="footer-links">
                <p class="mb-1">Already have an account? <a href="login.php">Login here</a></p>
            </div>
            
            <div class="divider"></div>
            
            <a href="index.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Store
            </a>
            
        </div>
    </div>
    
<?php include 'instant.php'; ?>
</body>
</html>