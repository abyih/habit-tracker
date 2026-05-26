<?php
session_start();
require_once '../config/Database.php';
require_once '../models/User.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Database connection
    $database = new Database();
    $db = $database->connect();

    // Create user object
    $user = new User($db);

    // Get form data
    $user->name = $_POST['name'];
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    // Check if passwords match
    if ($user->password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match!";
        $_SESSION['old'] = $_POST;
        header("Location: ../views/register.php");
        exit();
    }

    // Check for duplicate email
    if ($user->emailExists()) {
        $_SESSION['error'] = "Email is already registered!";
        $_SESSION['old'] = $_POST;
        header("Location: ../views/register.php");
        exit();
    }

    // Register user
    if ($user->register()) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: ../views/login.php");
        exit();
    } else {
        $_SESSION['error'] = "Registration failed! Email might already be taken.";
        $_SESSION['old'] = $_POST;
        header("Location: ../views/register.php");
        exit();
    }
}
?>