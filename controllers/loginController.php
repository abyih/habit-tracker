<?php
session_start();
require_once '../config/Database.php';
require_once '../models/User.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Database connection
    $database = new Database();
    $db = $database->connect();
    $user = new User($db);

    // Form data
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];
    // Login
    $loggedInUser = $user->login();
    if($loggedInUser) {
        // Store session data
        $_SESSION['user_id'] = $loggedInUser['id'];
        $_SESSION['user_name'] = $loggedInUser['name'];

        \header("Location: ../views/dashboard.php");
exit();
    } else {
        $_SESSION['error'] = "Invalid email or password!";
        $_SESSION['old'] = $_POST;
        header("Location: ../views/login.php");
        exit();
    }
}
?>