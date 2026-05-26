<?php

require_once '../config/auth.php';
require_once '../config/database.php';
require_once '../models/habit.php';
require_once '../models/habitlog.php';

$database = new Database();
$db = $database->connect();

$habit = new Habit($db);
$habit->user_id = $_SESSION['user_id'];

$totalHabits = $habit->countHabits();

$completedHabits = $habit->completedHabitsCount();

$totalCompletions = $habit->totalCompletions();

$percentage = 0;
if ($totalHabits['total'] > 0) {
    $percentage = ($completedHabits['total'] / $totalHabits['total']) * 100;
}

$bestHabit = $habit->bestHabit();

$habitLog = new HabitLog($db);
$analyticsData = $habitLog->dailyAnalytics($_SESSION['user_id']);

require_once 'header.php';
?>

<div class="row pt-4">
    <div class="col-12 mb-4">
        <h2 class="fw-bold">Welcome back, <span class="text-primary"><?php echo $_SESSION['user_name']; ?></span>
        </h2>
        <!-- <p class="text-muted">Here's a quick look at your habit-tracking progress.</p> -->
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border shadow-sm-none h-100 text-center p-4">
            <h6 class="text-muted text-uppercase fw-semibold mb-3">Productivity Score</h6>
            <div class="display-4 fw-bold text-primary mb-2"><?php echo round($percentage, 0); ?>%</div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                    style="width: <?php echo $percentage; ?>%"></div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-sm-6 col-md-4">
                <div class="card border p-3 text-center">
                    <p class="text-muted mb-1 small uppercase">Total Habits</p>
                    <h3 class="fw-bold mb-0"><?php echo $totalHabits['total']; ?></h3>
                </div>
            </div>
            <div class="col-sm-6 col-md-4">
                <div class="card border p-3 text-center">
                    <p class="text-muted mb-1 small uppercase">Completed Habits</p>
                    <h3 class="fw-bold mb-0"><?php echo $completedHabits['total']; ?></h3>
                </div>
            </div>
            <div class="col-sm-12 col-md-4">
                <div class="card border p-3 text-center">
                    <p class="text-muted mb-1 small uppercase">Total Logs</p>
                    <h3 class="fw-bold mb-0 text-success"><?php echo $totalCompletions['total']; ?></h3>
                </div>
            </div>
            <div class="col-12">
                <div class="card border p-3 d-flex flex-row align-items-center justify-content-between bg-light">
                    <div class="d-flex align-items-center">
                        <!-- <div class="bg-warning text-white p-2 rounded-3 me-3">#</div> -->
                        <div>
                            <p class="text-muted mb-0 small uppercase">Best Performing Habit</p>
                            <h5 class="fw-bold mb-0"><?php echo $bestHabit ? $bestHabit['title'] : "No data yet"; ?>
                            </h5>
                        </div>
                    </div>
                    <a href="habits.php" class="btn btn-sm btn-outline-primary">Manage Habits</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold">Daily Activity</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th class="text-end">Completions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($analyticsData)): ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">No activity logged yet</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($analyticsData as $data): ?>
                                    <tr>
                                        <td class="fw-medium"><?php echo date('M d, Y', strtotime($data['log_date'])); ?></td>
                                        <td class="text-end"><span
                                                class="badge bg-success rounded-pill"><?php echo $data['total']; ?> Done</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 bg-primary text-white p-4 text-center mb-4">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="habits.php" class="btn btn-light fw-bold text-primary">Log a Habit</a>
                <a href="friends.php" class="btn btn-primary border-white">Find Buddies</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>