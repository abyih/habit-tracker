<?php

session_start();

require_once '../config/Database.php';
require_once '../models/Habit.php';
require_once '../models/HabitLog.php';
require_once '../services/HabitService.php';

// AUTHENTICATION GUARD
if(!isset($_SESSION['user_id'])) {
   header("Location: ../views/login.php");
    exit();
}

// DATABASE CONNECTION
$database = new Database();
$db = $database->connect();
$habit = new Habit($db);
$habitService = new HabitService($db);


// ADD HABIT
if(isset($_POST['add_habit'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $frequency_type = $_POST['frequency_type'];
    $frequency_value = (int) $_POST['frequency_value'];

    // VALIDATION
    if(empty($title)) {
        die("Title is required");
    }
    if(strlen($title) > 100) {
       die("Title too long");
    }
    if(strlen($description) > 500) {
        die("Description too long");
    }
    if(
        $frequency_type !== 'daily' &&
        $frequency_type !== 'weekly'
    ) {
        die("Invalid frequency type");
    }

    if($frequency_value < 1 || $frequency_value > 100) {
        die("Invalid frequency value");
    }
 // CREATE HABIT
    $success = $habitService->createHabit(
        $_SESSION['user_id'],
        $title,
        $description,
        $frequency_type,
        $frequency_value
    );

    if($success) {

        header("Location: ../views/habits.php");
        exit();

    } else {
        echo $habitService->error;
    }
}

// DELETE HABIT
if(isset($_POST['delete_habit'])) {
    $habit->id = $_POST['habit_id'];
    $habit->user_id = $_SESSION['user_id']; 
  if(!$habit->verifyOwnership()) {
        die("Unauthorized action!");
    }
  if($habit->deleteHabit()) {
        header("Location: ../views/habits.php");
        exit();
    } else {
        echo "Failed to delete!";
    }
}
// MARK HABIT DONE
if(isset($_POST['mark_done'])) {

    $habit->id = $_POST['habit_id'];
    $habit->user_id = $_SESSION['user_id'];
    if(!$habit->verifyOwnership()) {
        die("Unauthorized action!");
    }

    $habitLog = new HabitLog($db);
    $habitLog->habit_id = $_POST['habit_id'];
    
 // MARK DONE
    if($habitLog->markDone()) {
        header("Location: ../views/habits.php");
        exit();
    } else {
        echo "Habit already marked today or failed!";
    }
}


// UPDATE HABIT
if(isset($_POST['update_habit'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $frequency_type = $_POST['frequency_type'];
    $frequency_value = (int) $_POST['frequency_value'];

 // VALIDATION
  
    if(empty($title)) {
        die("Title is required");
    }

    if(strlen($title) > 100) {
        die("Title too long");
    }
    if(strlen($description) > 500) {
        die("Description too long");
    }

    if(
        $frequency_type !== 'daily' &&
        $frequency_type !== 'weekly'
    ) {
        die("Invalid frequency type");
    }

    if($frequency_value < 1 || $frequency_value > 100) {
        die("Invalid frequency value");
    }
 
 // SET HABIT DATA
    $habit->id = $_POST['habit_id'];
    $habit->user_id = $_SESSION['user_id'];
    $habit->title = $title;
    $habit->description = $description;
    $habit->frequency_type = $frequency_type;
    $habit->frequency_value = $frequency_value;

// VERIFY OWNERSHIP
    if(!$habit->verifyOwnership()) {
        die("Unauthorized action!");
    }
// UPDATE HABIT
    if($habit->updateHabit()) {
        header("Location: ../views/habits.php");
        exit();
    } else {
        echo "Failed to update!";
    }
}

?>