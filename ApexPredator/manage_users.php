<?php
// This is for manage_users.php

// STEP 1: Start the session at the very top, before any output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // STEP 2: Include the database connection

// --- Security Check ---
// 1. Check if user is logged in and is a SUPER ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'super_admin') {
    $_SESSION['message'] = "Access Denied. You must be a Super Admin.";
    // Redirect normal admins back to the dashboard, others to login
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: login.php');
    }
    exit();
}

$message = '';
$error = '';

// --- Handle Form Submissions ---

// 1. Create New User
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_user'])) {
    $new_username = trim($_POST['new_username']);
    $new_password = $_POST['new_password'];
    $new_role = $_POST['new_role'];
    
    if (empty($new_username) || empty($new_password)) {
        $error = "Username and Password are required.";
    } else {
        // Check if username already exists
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt_check->bind_param("s", $new_username);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        
        if ($result_check->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            // Hash password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt_insert = $conn->prepare("INSERT INTO users (username, password, user_type) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $new_username, $hashed_password, $new_role);
            
            if ($stmt_insert->execute()) {
                $message = "User '$new_username' created successfully with role '$new_role'.";
            } else {
                $error = "Error creating user: " . $conn->error;
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}

// 2. Promote/Demote User
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_role'])) {
    $target_user_id = (int)$_POST['user_id'];
    $new_role = $_POST['user_role'];
    
    $allowed_roles = ['customer', 'admin', 'super_admin'];
    
    if (in_array($new_role, $allowed_roles)) {
        // Prevent Super Admin from demoting themselves accidentally
        if ($target_user_id == $_SESSION['user_id'] && $new_role != 'super_admin') {
             $error = "Error: You cannot demote yourself.";
        } else {
            $stmt = $conn->prepare("UPDATE users SET user_type = ? WHERE id = ?");
            $stmt->bind_param("si", $new_role, $target_user_id);
            
            if ($stmt->execute()) {
                $message = "User #$target_user_id role updated to '$new_role'.";
            } else {
                $error = "Error updating role: " . $conn->error;
            }
            $stmt->close();
        }
    } else {
        $error = "Invalid role selected.";
    }
}

// 3. Reset User Password (NEW FEATURE)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    $target_user_id = (int)$_POST['user_id'];
    
    // The temporary password
    $temp_password = "ApexUser123";
    $hashed_temp_password = password_hash($temp_password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed_temp_password, $target_user_id);
    
    if ($stmt->execute()) {
        $message = "Success: Password for User #$target_user_id reset to '$temp_password'.";
    } else {
        $error = "Error resetting password.";
    }
    $stmt->close();
}

// 4. Delete User
if (isset($_POST['delete_user'])) {
    $target_user_id = (int)$_POST['user_id'];
    
    // Prevent Super Admin from deleting themselves
    if ($target_user_id == $_SESSION['user_id']) {
        $error = "Error: You cannot delete your own account.";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $target_user_id);
        if ($stmt->execute()) {
            $message = "User deleted successfully.";
        } else {
            $error = "Error deleting user.";
        }
        $stmt->close();
    }
}

// --- Fetch All Users ---
$users = array();
$sql = "SELECT id, username, user_type FROM users ORDER BY id ASC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
$conn->close();

$roles = ['customer', 'admin', 'super_admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Super Admin</title>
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

        .role-select { width: 150px; }
        
        .badge-super-admin { background-color: #dc3545; color: white; }
        .badge-admin { background-color: #0d6efd; color: white; }
        .badge-customer { background-color: #6c757d; color: white; }

        .btn-update {
            border-color: var(--dark-bg);
            color: var(--dark-bg);
            transition: all 0.3s;
        }
        .btn-update:hover {
            background-color: var(--dark-bg);
            color: white;
        }
        
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: white;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .card-header-custom {
            background-color: var(--dark-bg);
            color: white;
            padding: 1rem 1.5rem;
            font-family: 'Teko', sans-serif;
            font-size: 1.5rem;
            text-transform: uppercase;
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
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="admin.php">Manage Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_orders.php">Manage Orders</a></li>
                    
                    <!-- Only show "Manage Users" if the user is a super_admin -->
                    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'super_admin'): ?>
                        <li class="nav-item"><a class="nav-link active" href="manage_users.php">Manage Users</a></li>
                    <?php endif; ?>

                    <li class="nav-item"><a class="nav-link" href="index.php">View Store</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5 flex-grow-1">
        <h1 class="page-title">User Management</h1>

        <!-- Display Messages -->
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Create New User Section -->
        <div class="card card-custom">
            <div class="card-header-custom">
                <i class="fas fa-user-plus me-2"></i> Create New User
            </div>
            <div class="card-body p-4">
                <form action="manage_users.php" method="POST" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="new_username" class="form-label fw-bold text-uppercase small">Username</label>
                        <input type="text" class="form-control" id="new_username" name="new_username" required>
                    </div>
                    <div class="col-md-4">
                        <label for="new_password" class="form-label fw-bold text-uppercase small">Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="col-md-2">
                        <label for="new_role" class="form-label fw-bold text-uppercase small">Role</label>
                        <select class="form-select" id="new_role" name="new_role">
                            <option value="customer">Customer</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="create_user" class="btn btn-primary w-100 fw-bold text-uppercase" style="background-color: var(--primary-color); border: none;">Create</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card card-custom">
            <div class="card-header-custom">
                <i class="fas fa-users-cog me-2"></i> Existing Users
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Username</th>
                                <th>Current Role</th>
                                <th>Change Role</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td class="ps-4 fw-bold">#<?php echo $user['id']; ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td>
                                        <?php
                                        $role = $user['user_type'];
                                        $badgeClass = 'badge-customer';
                                        if ($role == 'super_admin') $badgeClass = 'badge-super-admin';
                                        elseif ($role == 'admin') $badgeClass = 'badge-admin';
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?> text-uppercase"><?php echo $role; ?></span>
                                    </td>
                                    <td>
                                        <!-- Update Role Form -->
                                        <form action="manage_users.php" method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <select name="user_role" class="form-select form-select-sm role-select">
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?php echo $role; ?>" <?php echo ($user['user_type'] == $role) ? 'selected' : ''; ?>>
                                                        <?php echo $role; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" name="update_role" class="btn btn-sm btn-update">Update</button>
                                        </form>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <!-- NEW RESET PASSWORD BUTTON -->
                                            <form action="manage_users.php" method="POST" onsubmit="return confirm('Reset password for <?php echo $user['username']; ?> to \'ApexUser123\'?');">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="reset_password" class="btn btn-sm btn-warning" title="Reset Password"><i class="fas fa-key"></i> Reset Pass</button>
                                            </form>
                                            
                                            <!-- DELETE BUTTON -->
                                            <form action="manage_users.php" method="POST" onsubmit="return confirm('Are you sure you want to DELETE this user? This cannot be undone.');">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="delete_user" class="btn btn-sm btn-outline-danger" title="Delete User"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                        </div>
                                    </td>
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
            <small>&copy; 2025 Apex Predator. Super Admin Panel.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php include 'instant.php'; ?>
</body>
</html>