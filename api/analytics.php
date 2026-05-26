<?php

session_start();

header('Content-Type: application/json');

require_once '../config/Database.php';
require_once '../models/HabitLog.php';

if(!isset($_SESSION['user_id'])) {

    echo json_encode([
        'error' => 'Unauthorized'
    ]);

    exit();
}

$database = new Database();
$db = $database->connect();

$habitLog = new HabitLog($db);

$data = $habitLog->dailyAnalytics(
    $_SESSION['user_id']
);

echo json_encode($data);
?>