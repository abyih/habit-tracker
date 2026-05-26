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

<div class="pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Accountability Partners</h4>
        <span class="badge bg-light text-dark border py-2 px-3 rounded-pill fw-semibold">
            <?php echo count($friends); ?> Partners
        </span>
    </div>

    <?php if (count($friends) > 0): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($friends as $singleFriend): ?>
                <?php
                $habit = new Habit($db);
                $habit->user_id = $singleFriend['id'];
                $totalHabits = $habit->countHabits()['total'];
                $totalCompletions = $habit->totalCompletions()['total'];
                ?>
                <div class="col">
                    <div class="card border h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 54px; height: 54px; min-width: 54px;">
                                    <span class="fw-bold text-primary fs-5">
                                        <?php echo strtoupper(substr($singleFriend['name'], 0, 1)); ?>
                                    </span>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($singleFriend['name']); ?></h6>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($singleFriend['email']); ?></p>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="bg-light p-3 rounded text-center">
                                        <div class="small text-muted text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">
                                            Habits</div>
                                        <div class="h4 fw-bold mb-0 text-dark"><?php echo $totalHabits; ?></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-light p-3 rounded text-center">
                                        <div class="small text-muted text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">
                                            Logs</div>
                                        <div class="h4 fw-bold mb-0 text-dark"><?php echo $totalCompletions; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 py-3 d-grid">
                            <a href="leaderboard.php" class="btn btn-outline-dark btn-sm fw-bold">View Leaderboard</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded border">
            <h5 class="text-muted mb-3">No accountability partners yet</h5>
            <p class="text-secondary mb-4 small">Connect with friends to track each other's habit progress and stay
                motivated!</p>
            <a href="friends.php" class="btn btn-primary fw-bold px-4">Find Friends</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>