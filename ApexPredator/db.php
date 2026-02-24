<?php
// db.php
// This file connects to your database.
// ** We have REMOVED session_start() from this file. **
// ** Sessions will be started on a per-page basis. **

$db_host = 'localhost';
$db_user = 'root';        // Default UniServerZ username
$db_pass = 'root';        // Default UniServerZ password
$db_name = 'car_store_db'; // The database you created

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

?>
<?php include 'instant.php'; ?>