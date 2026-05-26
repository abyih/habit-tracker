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

if (isset($_GET['search'])) {
    $results = $user->searchUsers(
        $_GET['search'],
        $_SESSION['user_id']
    );
}

$friendsList = $friend->getFriends($_SESSION['user_id']);
$sentRequests = $friend->getSentPendingRequests($_SESSION['user_id']);

?>

<?php require_once 'header.php'; ?>

<div class="row pt-4">
    <!-- LEFT COLUMN: Search & Sent Requests -->
    <div class="col-md-5">
        <!-- SEARCH CARD -->
        <div class="card border mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold">Find New Friends</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="d-flex gap-2">
                    <input type="text" class="form-control" name="search" placeholder="Name or email..."
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="btn btn-primary fw-bold px-3">Search</button>
                    <?php if (isset($_GET['search'])): ?>
                        <a href="friends.php" class="btn btn-outline-secondary">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- SENT REQUESTS -->
        <div class="card border mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h6 class="fw-bold text-uppercase text-muted small">Pending Sent</h6>
            </div>
            <div class="card-body">
                <?php if (count($sentRequests) > 0): ?>
                    <?php foreach ($sentRequests as $pending): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($pending['name']); ?></h6>
                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($pending['email']); ?></p>
                            </div>
                            <form action="../controllers/FriendController.php" method="POST">
                                <input type="hidden" name="friendship_id" value="<?php echo $pending['id']; ?>">
                                <button type="submit" name="remove"
                                    class="btn btn-sm btn-outline-danger border-0">Cancel</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted small mb-0">No outgoing requests.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN: Search Results & My Friends -->
    <div class="col-md-7">

        <?php if (isset($_GET['search'])): ?>
            <h4 class="fw-bold mb-4">Search Results</h4>
            <?php if (!empty($results)): ?>
                <?php foreach ($results as $singleUser):
                    $relationship = $friend->friendshipExists($_SESSION['user_id'], $singleUser['id']);
                    ?>
                    <div class="card border mb-3">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 48px; height: 48px;">
                                        <span
                                            class="fw-bold text-primary"><?php echo strtoupper(substr($singleUser['name'], 0, 1)); ?></span>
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
                                            <button type="submit" name="send_request"
                                                class="btn btn-sm btn-primary px-3 rounded-pill fw-bold">Add Friend</button>
                                        </form>
                                    <?php elseif ($relationship['status'] == 'pending'): ?>
                                        <span
                                            class="badge bg-light text-warning border border-warning-subtle py-2 px-3 rounded-pill">Pending</span>
                                    <?php elseif ($relationship['status'] == 'accepted'): ?>
                                        <span
                                            class="badge bg-light text-success border border-success-subtle py-2 px-3 rounded-pill">Friends</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card border border-dashed py-4 text-center mb-5">
                    <p class="text-muted mb-0">No users found.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- MY FRIENDS LIST -->
        <h4 class="fw-bold mb-4 mt-2">My Friends</h4>
        <?php if (count($friendsList) > 0): ?>
            <?php foreach ($friendsList as $singleFriend): ?>
                <div class="card border mb-3">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 48px; height: 48px;">
                                    <span
                                        class="fw-bold text-success"><?php echo strtoupper(substr($singleFriend['name'], 0, 1)); ?></span>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($singleFriend['name']); ?></h6>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($singleFriend['email']); ?></p>
                                </div>
                            </div>
                            <form action="../controllers/FriendController.php" method="POST"
                                onsubmit="return confirm('Remove friend?');">
                                <input type="hidden" name="friendship_id" value="<?php echo $singleFriend['friendship_id']; ?>">
                                <button type="submit" name="remove"
                                    class="btn btn-sm btn-outline-danger px-3 rounded-pill">Unfriend</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card border border-dashed py-5 text-center">
                <p class="text-muted mb-0">You haven't added any friends yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>