<?php

require_once '../config/auth.php';
require_once '../config/Database.php';
require_once '../models/Habit.php';

$database = new Database();
$db = $database->connect();

$habit = new Habit($db);

$leaders = $habit->leaderboard();

?>

<?php require_once 'header.php'; ?>

<h2>Leaderboard</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>Rank</th>
        <th>User</th>
        <th>Total Completions</th>
    </tr>

    <?php

    $rank = 1;

    foreach($leaders as $leader):

    ?>

        <tr>

            <td>
                <?php echo $rank; ?>
            </td>

            <td>
                <?php echo $leader['name']; ?>
            </td>

            <td>
                <?php echo $leader['total']; ?>
            </td>

        </tr>

    <?php

        $rank++;

    endforeach;

    ?>

</table>

<?php require_once 'footer.php'; ?>