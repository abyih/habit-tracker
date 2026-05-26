<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header("Location: views/login.php");
    exit();
}

// If they are logged in, redirect them to the dashboard
header("Location: views/dashboard.php");
exit();
?>