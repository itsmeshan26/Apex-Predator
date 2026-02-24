<?php
// This is for admin.php

include 'db.php'; // Include the database connection

// Start the session at the top
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and has appropriate access level
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] != 'super_admin')) {
    $_SESSION['message'] = "You must be an admin to access this page.";
    header('Location: login.php');
    exit;
}

$message = '';
$product_to_edit = null; 
$edit_mode = false;

// --- C-U-D Logic: Handle form submissions ---

// Check for DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    
    // Optional: Delete the local image file too if it exists
    $stmt_img = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt_img->bind_param("i", $delete_id);
    $stmt_img->execute();
    $res_img = $stmt_img->get_result();
    if ($row_img = $res_img->fetch_assoc()) {
        if (strpos($row_img['image_url'], 'Assets/img/products/') !== false) {
            @unlink($row_img['image_url']);
        }
    }
    $stmt_img->close();

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $message = "Product deleted successfully!";
    } else {
        $message = "Error deleting product: " . $conn->error;
    }
    $stmt->close();
}

// Check for CREATE or UPDATE request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];
    $update_id = isset($_POST['update_id']) ? (int)$_POST['update_id'] : 0;
    
    // Image Handling Logic
    $image_url = $_POST['existing_image_url'] ?? ''; // Keep old image if updating

    // Check if a file was uploaded
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = 'Assets/img/products/';
        
        // Ensure directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // --- NEW FILENAME LOGIC: Sanitizing Product Name ---
        $file_extension = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        
        // Sanitize the product name: 
        // 1. Lowercase
        // 2. Replace spaces and special characters with underscores
        $sanitized_name = preg_replace('/[^a-z0-9_\-]/', '_', strtolower($name));
        
        // Append a short unique ID or timestamp to prevent duplicate filename issues in the same folder
        $new_filename = $sanitized_name . '_' . time() . '.' . $file_extension;
        $target_file = $upload_dir . $new_filename;

        // Move uploaded file
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
            // Optional: If updating, delete the old file to save space
            if (!empty($_POST['existing_image_url']) && strpos($_POST['existing_image_url'], 'Assets/img/products/') !== false) {
                @unlink($_POST['existing_image_url']);
            }
            $image_url = $target_file; // Update the URL to the local path
        }
    } 
    // Fallback: If they provided a manual URL instead of an upload
    elseif (!empty($_POST['image_url_manual'])) {
        $image_url = $_POST['image_url_manual'];
    }

    if (empty($name) || empty($price) || !isset($stock)) {
        $message = "Name, Price, and Stock are required.";
    } else {
        if ($update_id > 0) {
            $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, image_url = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdissi", $name, $description, $price, $stock, $category, $image_url, $update_id);
            if ($stmt->execute()) { $message = "Product updated successfully!"; }
        } else {
            $sql = "INSERT INTO products (name, description, price, stock, category, image_url) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdiss", $name, $description, $price, $stock, $category, $image_url);
            if ($stmt->execute()) { $message = "Product added successfully!"; }
        }
        $stmt->close();
    }
}

// Check for EDIT request
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $product_to_edit = $result->fetch_assoc();
        $edit_mode = true;
    }
    $stmt->close();
}

// Read products
$products = array();
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) { $products[] = $row; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Apex Predator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300;400;500;600;700&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #e63946; 
            --dark-bg: #111111;
            --accent-gray: #f8f9fa;
        }
        body { font-family: 'Rajdhani', sans-serif; background-color: var(--accent-gray); color: #222; }
        .navbar { background-color: var(--dark-bg) !important; border-bottom: 2px solid var(--primary-color); }
        .navbar-brand { font-family: 'Teko', sans-serif; font-size: 2.2rem; text-transform: uppercase; color: white !important; }
        .navbar-brand span { color: var(--primary-color); }
        .nav-link { font-weight: 600; text-transform: uppercase; color: #ccc !important; margin-left: 15px; }

        .admin-card { border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: white; overflow: hidden; margin-bottom: 2rem; }
        .card-header-custom { background-color: var(--dark-bg); color: white; padding: 1rem 1.5rem; font-family: 'Teko', sans-serif; font-size: 1.5rem; text-transform: uppercase; }

        /* --- DRAG & DROP STYLES --- */
        .upload-area {
            border: 2px dashed #ccc;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: #fafafa;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }
        .upload-area:hover, .upload-area.dragover { border-color: var(--primary-color); background: #fff1f2; }
        .upload-area i { font-size: 3rem; color: #aaa; margin-bottom: 1rem; }
        .upload-area.has-image i { display: none; }
        #imagePreview { max-height: 200px; display: none; border-radius: 8px; margin: 0 auto; }
        #fileInput { display: none; }

        .table-custom th { background-color: var(--dark-bg); color: white; font-family: 'Teko'; text-transform: uppercase; }
        .product-table-img { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
        .btn-action { background-color: var(--primary-color); color: white; font-family: 'Teko'; font-size: 1.2rem; padding: 8px 20px; text-transform: uppercase; border: none; border-radius: 6px; }
        footer { background-color: #111; color: #888; padding: 2rem 0; margin-top: auto; border-top: 4px solid var(--primary-color); }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-flag-checkered"></i> Apex<span>Predator</span></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="all_products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_orders.php">Orders</a></li>
                    <?php if ($_SESSION['user_type'] == 'super_admin'): ?><li class="nav-item"><a class="nav-link" href="manage_users.php">Users</a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 flex-grow-1">
        <h1 class="font-family-teko text-uppercase border-start border-danger border-5 ps-3 mb-4">Inventory Management</h1>

        <?php if ($message): ?>
            <div class="alert alert-success shadow-sm"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="admin-card">
            <div class="card-header-custom"><?php echo $edit_mode ? 'Edit Product' : 'Add New Product'; ?></div>
            <div class="card-body p-4">
                <form action="admin.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="update_id" value="<?php echo $product_to_edit['id']; ?>">
                        <input type="hidden" name="existing_image_url" value="<?php echo $product_to_edit['image_url']; ?>">
                    <?php endif; ?>

                    <div class="row g-4">
                        <!-- Left Column: Details -->
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-uppercase small">Product Name</label>
                                <input type="text" class="form-control" name="name" id="productName" value="<?php echo $product_to_edit['name'] ?? ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-uppercase small">Description</label>
                                <textarea class="form-control" name="description" rows="4"><?php echo $product_to_edit['description'] ?? ''; ?></textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-uppercase small">Price (RM)</label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $product_to_edit['price'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-uppercase small">Stock</label>
                                    <input type="number" class="form-control" name="stock" value="<?php echo $product_to_edit['stock'] ?? '0'; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-uppercase small">Category</label>
                                    <select class="form-select" name="category">
                                        <option value="Performance" <?php echo (isset($product_to_edit) && $product_to_edit['category']=='Performance')?'selected':''; ?>>Performance</option>
                                        <option value="Maintenance" <?php echo (isset($product_to_edit) && $product_to_edit['category']=='Maintenance')?'selected':''; ?>>Maintenance</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label fw-bold text-uppercase small">OR Paste Manual URL (Optional)</label>
                                <input type="text" class="form-control form-control-sm" name="image_url_manual" placeholder="https://...">
                            </div>
                        </div>

                        <!-- Right Column: Interactive Upload -->
                        <div class="col-lg-4">
                            <label class="form-label fw-bold text-uppercase small">Product Image</label>
                            <div class="upload-area <?php echo $edit_mode ? 'has-image' : ''; ?>" id="dropZone" onclick="document.getElementById('fileInput').click()">
                                <input type="file" name="image_file" id="fileInput" accept="image/*">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p id="uploadText">Drag & Drop or Click to Upload</p>
                                <img src="<?php echo $product_to_edit['image_url'] ?? ''; ?>" id="imagePreview" style="<?php echo $edit_mode ? 'display:block' : ''; ?>">
                            </div>
                            <p class="text-muted small mt-2"><i class="fas fa-info-circle"></i> Local images will be named after the Product Name.</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn-action"><?php echo $edit_mode ? 'Save Changes' : 'Create Product'; ?></button>
                        <?php if ($edit_mode): ?><a href="admin.php" class="btn btn-secondary ms-2 py-2 fw-bold text-uppercase">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <h2 class="font-family-teko text-uppercase mt-5">Inventory List</h2>
        <div class="admin-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $row): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="product-table-img" onerror="this.src='https://placehold.co/60x60?text=No+Img'"></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['category']); ?></span></td>
                            <td class="fw-bold text-danger">RM<?php echo number_format($row['price'], 2); ?></td>
                            <td><?php echo $row['stock']; ?></td>
                            <td class="text-end">
                                <a href="admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="fas fa-pen"></i></a>
                                <a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer><div class="container text-center"><small>&copy; 2025 Apex Predator. Admin Terminal.</small></div></footer>

    <script>
        // --- Drag and Drop JS ---
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('imagePreview');
        const uploadText = document.getElementById('uploadText');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, e => {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });

        dropZone.addEventListener('dragover', () => dropZone.classList.add('dragover'));
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));

        dropZone.addEventListener('drop', (e) => {
            dropZone.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length) {
                fileInput.files = files;
                handleFiles(files[0]);
            }
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length) handleFiles(fileInput.files[0]);
        });

        function handleFiles(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                dropZone.classList.add('has-image');
                uploadText.style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    </script>
</body>
</html>