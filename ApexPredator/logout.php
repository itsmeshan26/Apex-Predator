<?php
// This script logs the user out.

// Must start session to access session variables
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the login page or home page
header("Location: index.php");
exit;
?>
<?php include 'instant.php'; ?>
