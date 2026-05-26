<?php

require_once '../config/auth.php';
require_once '../config/Database.php';
require_once '../models/User.php';
require_once '../models/Friend.php';

$database = new Database();
$db = $database->connect();

$user = new User($db);
$friend = new Friend($db);

$results = [];

if(isset($_GET['search'])) {

    $results = $user->searchUsers(
        $_GET['search'],
        $_SESSION['user_id']
    );
}

?>

<?php require_once 'header.php'; ?>

<div class="row pt-4">
    <div class="col-md-5">
        <div class="card border mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold">Find Friends</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="d-flex gap-2">
                    <input type="text" class="form-control" name="search" placeholder="Search by name or email..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Search</button>
                </form>
            </div>
        </div>

        <div class="alert alert-light border-start border-primary border-4 small">
            <h6 class="fw-bold mb-1">Why add friends?</h6>
            <p class="mb-0 text-muted">Adding friends allows you to see each other's progress and stay accountable on the Leaderboard.</p>
        </div>
    </div>

    <div class="col-md-7">
        <h4 class="fw-bold mb-4">Search Results</h4>
        
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $singleUser): 
                $relationship = $friend->friendshipExists($_SESSION['user_id'], $singleUser['id']);
            ?>
                <div class="card border mb-3">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                    <span class="fw-bold text-primary"><?php echo strtoupper(substr($singleUser['name'], 0, 1)); ?></span>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($singleUser['name']); ?></h6>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($singleUser['email']); ?></p>
                                </div>
                            </div>
                            
                            <div>
                                <?php if ($singleUser['id'] == $_SESSION['user_id']): ?>
                                    <span class="badge bg-light text-muted border py-2 px-3 rounded-pill">You</span>
                                <?php elseif (!$relationship): ?>
                                    <form action="../controllers/FriendController.php" method="POST">
                                        <input type="hidden" name="receiver_id" value="<?php echo $singleUser['id']; ?>">
                                        <button type="submit" name="send_request" class="btn btn-sm btn-primary px-3 rounded-pill fw-bold">
                                            Add Friend
                                        </button>
                                    </form>
                                <?php elseif ($relationship['status'] == 'pending'): ?>
                                    <span class="badge bg-light text-warning border border-warning-subtle py-2 px-3 rounded-pill">
                                        Pending
                                    </span>
                                <?php elseif ($relationship['status'] == 'accepted'): ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-light text-success border border-success-subtle py-2 px-3 rounded-pill">
                                            Friends
                                        </span>
                                        <form action="../controllers/FriendController.php" method="POST" onsubmit="return confirm('Remove friend?');">
                                            <input type="hidden" name="friendship_id" value="<?php echo $relationship['id']; ?>">
                                            <button type="submit" name="remove" class="btn btn-sm btn-outline-danger border-0">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif (isset($_GET['search'])): ?>
            <div class="card border border-dashed py-5 text-center">
                <p class="text-muted mb-0">No users found matching your search.</p>
            </div>
        <?php else: ?>
            <div class="card border border-dashed py-5 text-center">
                <p class="text-muted mb-0">Use the search box to find people you know.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>

<hr>

<h2>My Friends</h2>

<?php

$friends = $friend->getFriends($_SESSION['user_id']);

?>

<?php if(count($friends) > 0): ?>

    <?php foreach($friends as $singleFriend): ?>

        <div style="border:1px solid green;
                    padding:10px;
                    margin-bottom:10px;">

            <h3><?php echo $singleFriend['name']; ?></h3>
            <p><?php echo $singleFriend['email']; ?></p>

            <form action="../controllers/FriendController.php"
                  method="POST">

                <input type="hidden"
                       name="friendship_id"
                       value="<?php echo $singleFriend['friendship_id']; ?>">

                <button type="submit" name="remove">
                    Remove Friend
                </button>

            </form>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No friends yet.</p>

<?php endif; ?>

<hr>

<h2>Pending Requests Sent</h2>

<?php

$pendingRequests =
    $friend->getSentPendingRequests($_SESSION['user_id']);

?>

<?php if(count($pendingRequests) > 0): ?>

    <?php foreach($pendingRequests as $pending): ?>

        <div style="border:1px solid orange;
                    padding:10px;
                    margin-bottom:10px;">

            <h3><?php echo $pending['name']; ?></h3>
            <p><?php echo $pending['email']; ?></p>

            <form action="../controllers/FriendController.php"
                  method="POST">

                <input type="hidden"
                       name="friendship_id"
                       value="<?php echo $pending['id']; ?>">

                <button type="submit" name="remove">
                    Cancel Request
                </button>

            </form>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No pending requests sent.</p>

<?php endif; ?>

<?php require_once 'footer.php'; ?>