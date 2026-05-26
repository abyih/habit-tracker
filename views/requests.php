<?php

require_once '../config/auth.php';
require_once '../config/Database.php';
require_once '../models/Friend.php';

$database = new Database();
$db = $database->connect();

$friend = new Friend($db);

$requests = $friend->getPendingRequests(
    $_SESSION['user_id']
);

?>

<?php require_once 'header.php'; ?>

<h2>Pending Friend Requests</h2>

<?php if(count($requests) > 0): ?>

    <?php foreach($requests as $request): ?>

        <div style="border:1px solid black;
                    padding:10px;
                    margin-bottom:10px;">

            <h3>
                <?php echo $request['name']; ?>
            </h3>

            <p>
                <?php echo $request['email']; ?>
            </p>

        <form action="../controllers/FriendController.php" method="POST">

    <input type="hidden" 
    name="request_id" value="<?php echo $request['id']; ?>">

    <button type="submit" name="accept_request">
        Accept
    </button>

</form>
<br>

<a href="../controllers/FriendController.php?decline=<?php echo $request['id']; ?>">

    Decline Request

</a>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No pending requests.</p>

<?php endif; ?>

<?php require_once 'footer.php'; ?>