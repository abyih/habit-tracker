<?php

require_once '../config/auth.php';
require_once '../config/Database.php';
require_once '../models/Habit.php';

$database = new Database();
$db = $database->connect();

$habit = new Habit($db);

$habit->id = $_GET['id'];
$habit->user_id = $_SESSION['user_id'];

if (!$habit->verifyOwnership()) {

    die("Unauthorized access!");
}
$result = $habit->getHabitById();

?>

<?php require_once 'header.php'; ?>

<div class="row pt-5 justify-content-center">
    <div class="col-md-6">
        <div class="card border">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="fw-bold mb-0">Edit Habit</h4>
                    <a href="habits.php" class="btn btn-sm btn-outline-secondary">Back to List</a>
                </div>
            </div>
            <div class="card-body p-4">
                <form action="../controllers/HabitController.php" method="POST">
                    <input type="hidden" name="habit_id" value="<?php echo $result['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label small text-muted text-uppercase fw-semibold">Habit Title</label>
                        <input type="text" class="form-control" name="title"
                            value="<?php echo htmlspecialchars($result['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted text-uppercase fw-semibold">Description</label>
                        <textarea class="form-control" name="description"
                            rows="3"><?php echo htmlspecialchars($result['description']); ?></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label small text-muted text-uppercase fw-semibold">Frequency</label>
                            <select class="form-select" name="frequency_type">
                                <option value="daily" <?php echo ($result['frequency_type'] == 'daily') ? 'selected' : ''; ?>>Daily</option>
                                <option value="weekly" <?php echo ($result['frequency_type'] == 'weekly') ? 'selected' : ''; ?>>Weekly</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted text-uppercase fw-semibold">Target Count</label>
                            <input type="number" class="form-control" name="frequency_value" min="1" max="100"
                                value="<?php echo $result['frequency_value']; ?>" required>
                        </div>
                    </div>

                    <div class="d-grid mt-4 gap-2">
                        <button type="submit" class="btn btn-primary fw-bold py-2" name="update_habit">Save
                            Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>

<?php require_once 'footer.php'; ?>