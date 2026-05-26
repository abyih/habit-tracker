<?php

require_once '../config/auth.php';
require_once '../config/Database.php';
require_once '../models/Friend.php';
require_once '../models/Habit.php';
require_once '../models/HabitLog.php';

$database = new Database();
$db = $database->connect();

$friend = new Friend($db);

$friends = $friend->getFriends(
    $_SESSION['user_id']
);

?>

<?php require_once 'header.php'; ?>

<h2>Accountability Partners</h2>

<?php if(count($friends) > 0): ?>

    <?php foreach($friends as $singleFriend): ?>

        <?php

        $habit = new Habit($db);

        $habit->user_id = $singleFriend['id'];

        $totalHabits = $habit->countHabits();

        $totalCompletions = $habit->totalCompletions();

        ?>

        <div style="border:1px solid black;
                    padding:10px;
                    margin-bottom:15px;">

            <h3>
                <?php echo $singleFriend['name']; ?>
            </h3>

            <p>
                <?php echo $singleFriend['email']; ?>
            </p>

            <p>
                Total Habits:
                <?php echo $totalHabits['total']; ?>
            </p>

            <p>
                Total Completions:
                <?php echo $totalCompletions['total']; ?>
            </p>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No accountability partners yet.</p>

<?php endif; ?>

<?php require_once 'footer.php'; ?>