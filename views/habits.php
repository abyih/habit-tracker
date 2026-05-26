<?php

require_once '../config/auth.php';
require_once '../config/Database.php';
require_once '../models/Habit.php';
require_once '../models/HabitLog.php';

$database = new Database();
$db = $database->connect();
$habit = new Habit($db);

$habit->user_id = $_SESSION['user_id'];

$stmt = $habit->getHabitsByUser();
$habits = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php require_once 'header.php'; ?>

<div class="row pt-4">
  <div class="col-md-5">
    <div class="card border mb-4">
      <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="fw-bold">Add New Habit</h5>
      </div>
      <div class="card-body">
        <form action="../controllers/HabitController.php" method="POST">
          <div class="mb-3">
            <label class="form-label small text-muted text-uppercase fw-semibold">Habit Title</label>
            <input type="text" class="form-control" name="title" placeholder="e.g. Morning Run" required>
          </div>

          <div class="mb-3">
            <label class="form-label small text-muted text-uppercase fw-semibold">Description</label>
            <textarea class="form-control" name="description" rows="2" placeholder="Optional details..."></textarea>
          </div>

          <div class="row g-3">
            <div class="col-6">
              <label class="form-label small text-muted text-uppercase fw-semibold">Frequency</label>
              <select class="form-select" name="frequency_type" required>
                <option value="daily">Daily</option>
                <option value="weekly">Weekly</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small text-muted text-uppercase fw-semibold">Target Count</label>
              <input type="number" class="form-control" name="frequency_value" min="1" max="100" value="1" required>
            </div>
          </div>

          <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary fw-bold" name="add_habit">Add Habit</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- HABIT LIST -->
  <div class="col-md-7">
    <h4 class="fw-bold mb-4">My Habits</h4>

    <?php if (count($habits) > 0): ?>
      <?php foreach ($habits as $habitItem):
        $habitLog = new HabitLog($db);
        $habitLog->habit_id = $habitItem['id'];

        $todayCount = $habitLog->getTodayCompletionCount()['total'];
        $isWeekly = ($habitItem['frequency_type'] === 'weekly');

        if ($isWeekly) {
          $completed = $habitLog->getWeeklyCompletionCount()['total'];
        } else {
          $completed = $todayCount;
        }

        $target = $habitItem['frequency_value'];
        $progress = min(100, ($completed / $target) * 100);

        // Determine button state and text
        $isDisabled = false;
        $btnText = "Mark Done";

        if ($isWeekly) {
          if ($todayCount >= 1) {
            $isDisabled = true;
            $btnText = "Done Today";
          } elseif ($completed >= $target) {
            $isDisabled = true;
            $btnText = "Target Met";
          }
        } else {
          if ($completed >= $target) {
            $isDisabled = true;
            $btnText = "Completed";
          }
        }
        ?>
        <div class="card border mb-4">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div>
                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($habitItem['title']); ?></h5>
                <p class="text-muted small mb-0"><?php echo htmlspecialchars($habitItem['description']); ?></p>
              </div>
              <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3 py-2">
                <?php echo ucfirst($habitItem['frequency_type']); ?>
              </span>
            </div>

            <div class="row align-items-center mb-3">
              <div class="col">
                <div class="progress" style="height: 8px;">
                  <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $progress; ?>%"></div>
                </div>
              </div>
              <div class="col-auto">
                <span class="small fw-bold"><?php echo round($progress); ?>%</span>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-3">
              <div class="text-center">
                <p class="text-muted small mb-0 font-monospace">PROGRESS</p>
                <h6 class="fw-bold mb-0"><?php echo $completed; ?> / <?php echo $target; ?></h6>
              </div>
              <div class="text-center">
                <p class="text-muted small mb-0 font-monospace">STREAK</p>
                <h6 class="fw-bold mb-0"><?php echo $habitLog->calculateStreak(); ?> days</h6>
              </div>
              <div>
                <form action="../controllers/HabitController.php" method="POST">
                  <input type="hidden" name="habit_id" value="<?php echo $habitItem['id']; ?>">
                  <button type="submit"
                    class="btn btn-sm <?php echo $isDisabled ? 'btn-secondary' : 'btn-success'; ?> px-3 fw-bold rounded-pill"
                    name="mark_done" <?php echo $isDisabled ? 'disabled' : ''; ?>>
                    <?php echo $btnText; ?>
                  </button>
                </form>
              </div>
            </div>

            <div class="d-flex gap-2">
              <a href="editHabit.php?id=<?php echo $habitItem['id']; ?>"
                class="btn btn-sm btn-outline-secondary px-3">Edit</a>
              <form action="../controllers/HabitController.php" method="POST" class="d-inline"
                onsubmit="return confirm('Are you sure?');">
                <input type="hidden" name="habit_id" value="<?php echo $habitItem['id']; ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger px-3" name="delete_habit">Delete</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="card border border-dashed py-5 text-center">
        <p class="text-muted mb-0">No habits found. Time to create one!</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'footer.php'; ?>