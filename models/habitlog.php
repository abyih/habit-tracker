<?php

class HabitLog
{

    private $conn;
    private $table = "habit_logs";

    public $id;
    public $habit_id;
    public $log_date;
    public $status;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Mark habit as done
    public function markDone()
    {

        // Today's date
        $this->log_date = date('Y-m-d');
        $this->status = 'done';

        // GET HABIT DATA

        $habitModel = new Habit($this->conn);
        $habitModel->id = $this->habit_id;
        $habitData = $habitModel->getHabitById();

        // Safety check
        if (!$habitData) {
            return false;
        }
        // CHECK CURRENT COUNT
        $todayCount = $this->getTodayCount();

        // WEEKLY vs DAILY Logic
        if ($habitData['frequency_type'] == 'weekly') {
            // For weekly habits: Disable if already done ONCE today OR reached weekly target
            if ($todayCount['total'] >= 1) {
                return false;
            }
            $weeklyCount = $this->getWeeklyCompletionCount();
            if ($weeklyCount['total'] >= $habitData['frequency_value']) {
                return false;
            }
        } else {
            // For daily habits: Disable if reached daily target
            if ($todayCount['total'] >= $habitData['frequency_value']) {
                return false;
            }
        }

        // INSERT LOG
        $query = "INSERT INTO " . $this->table . "
              (habit_id, log_date, status)
              VALUES
              (:habit_id, :log_date, :status)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':habit_id', $this->habit_id);
        $stmt->bindParam(':log_date', $this->log_date);
        $stmt->bindParam(':status', $this->status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }


    public function getTodayCount()
    {
        $today = date('Y-m-d');

        $query = "SELECT COUNT(*) as total
              FROM " . $this->table . "
              WHERE habit_id = :habit_id
              AND log_date = :log_date";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':habit_id', $this->habit_id);
        $stmt->bindParam(':log_date', $today);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get completion count
    public function getTodayCompletionCount()
    {

        $today = date('Y-m-d');

        $query = "SELECT COUNT(*) as total
              FROM " . $this->table . "
              WHERE habit_id = :habit_id
              AND log_date = :log_date
              AND status = 'done'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':habit_id', $this->habit_id);
        $stmt->bindParam(':log_date', $today);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get weekly completion count
    public function getWeeklyCompletionCount()
    {
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));

        $query = "SELECT COUNT(*) as total
              FROM " . $this->table . "
              WHERE habit_id = :habit_id
              AND log_date BETWEEN :start AND :end
              AND status = 'done'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':habit_id', $this->habit_id);
        $stmt->bindParam(':start', $startOfWeek);
        $stmt->bindParam(':end', $endOfWeek);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Calculate streak
    public function calculateStreak()
    {

        $query = "SELECT log_date
              FROM " . $this->table . "
              WHERE habit_id = :habit_id
              AND status = 'done'
              ORDER BY log_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':habit_id', $this->habit_id);
        $stmt->execute();
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $streak = 0;
        $currentDate = date('Y-m-d');

        foreach ($logs as $log) {
            if ($log['log_date'] == $currentDate) {
                $streak++;
                $currentDate = date(
                    'Y-m-d',
                    strtotime($currentDate . ' -1 day')
                );
            } else {
                break;
            }
        }
        return $streak;

    }
    // Daily completion analytics
    public function dailyAnalytics($user_id)
    {

        $query = "SELECT log_date,
                     COUNT(habit_logs.id) as total
              FROM habit_logs
              INNER JOIN habits
              ON habits.id = habit_logs.habit_id
              WHERE habits.user_id = :user_id
              AND habit_logs.status = 'done'

              GROUP BY log_date
              ORDER BY log_date ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>