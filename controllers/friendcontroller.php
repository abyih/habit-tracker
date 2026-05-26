<?php

session_start();

require_once '../config/Database.php';
require_once '../models/Friend.php';

$database = new Database();
$db = $database->connect();

$friend = new Friend($db);


// SEND FRIEND REQUEST
if (isset($_POST['send_request'])) {

    $friend->sender_id = $_SESSION['user_id'];
    $friend->receiver_id = $_POST['receiver_id'];
    if ($friend->requestExists()) {
        die("Friend request already exists!");
    }
    if ($friend->sendRequest()) {
        header("Location: ../views/friends.php");
        exit();
    } else {
        echo "Failed to send request!";
    }
}

// ACCEPT FRIEND REQUEST
if (isset($_POST['accept_request'])) {
    $friend->id = $_POST['request_id'];
    if ($friend->acceptRequest($friend->id)) {
        header("Location: ../views/requests.php");
        exit();
    } else {
        echo "Failed to accept request!";
    }
}

// REMOVE FRIEND / CANCEL REQUEST 
if (isset($_POST['remove'])) {
    $friend->id = $_POST['friendship_id'];
    if ($friend->removeFriendship($friend->id)) {
        header("Location: ../views/friends.php");
        exit();
    } else {
        echo "Failed to remove relationship!";
    }
}

// DECLINE FRIEND REQUEST (via GET)
if (isset($_GET['decline'])) {
    $friend->id = $_GET['decline'];
    // We can reuse removeFriendship because declining a pending request 
    // simply means deleting that row from the friendship table
    if ($friend->removeFriendship($friend->id)) {
        header("Location: ../views/requests.php");
        exit();
    } else {
        echo "Failed to decline request!";
    }
}

?>