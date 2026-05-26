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

<div class="pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Community Leaderboard</h4>
        <span class="badge bg-light text-dark border py-2 px-3 rounded-pill fw-semibold">
            All Time Performance
        </span>
    </div>

    <div class="card border shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase small fw-bold text-muted" style="width: 100px;">Rank</th>
                        <th class="py-3 text-uppercase small fw-bold text-muted">User</th>
                        <th class="pe-4 py-3 text-uppercase small fw-bold text-muted text-end">Total Completions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rank = 1;
                    foreach ($leaders as $leader):
                        $rankBadge = 'bg-light text-dark border';
                        if ($rank === 1)
                            $rankBadge = 'bg-dark text-white';
                        elseif ($rank === 2)
                            $rankBadge = 'bg-secondary text-white';
                        ?>
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="badge <?php echo $rankBadge; ?> rounded-pill px-3 py-2 fw-bold">
                                    #<?php echo $rank; ?>
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold"><?php echo htmlspecialchars($leader['name']); ?></span>
                                    <?php if (isset($_SESSION['user_name']) && $leader['name'] === $_SESSION['user_name']): ?>
                                        <span class="badge bg-primary ms-2 small">You</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <span class="h5 fw-bold mb-0"><?php echo number_format($leader['total']); ?></span>
                                <span class="text-muted small ms-1">logs</span>
                            </td>
                        </tr>
                        <?php
                        $rank++;
                    endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (empty($leaders)): ?>
        <div class="text-center py-5 bg-white rounded border mt-4">
            <p class="text-muted mb-0">No stats available yet. Start logging your habits!</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>