<?php

class Habit {

    private $conn;
    private $table = "habits";

    public $id;
    public $user_id;
    public $title;
    public $description;
    public $frequency_type;
    public $frequency_value;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create habit
    public function createHabit() {

        $query = "INSERT INTO " . $this->table . "
                  (user_id, title, description, frequency_type, frequency_value)
                  VALUES
                  (:user_id, :title, :description, :frequency_type, :frequency_value)";

        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->frequency_type = htmlspecialchars(strip_tags($this->frequency_type));
        $this->frequency_value = htmlspecialchars(strip_tags($this->frequency_value));

        // Bind values
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':frequency_type', $this->frequency_type);
        $stmt->bindParam(':frequency_value', $this->frequency_value);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Get habits for logged-in user
    public function getHabitsByUser() {

        $query = "SELECT * FROM " . $this->table . "
                  WHERE user_id = :user_id
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt;
    }
    // Delete habit
public function deleteHabit() {

    $query = "DELETE FROM " . $this->table . "
              WHERE id = :id
              AND user_id = :user_id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $this->id);
    $stmt->bindParam(':user_id', $this->user_id);

    if($stmt->execute()) {
        return true;
    }

    return false;
}

// Get single habit
public function getHabitById() {

    $query = "SELECT *
              FROM " . $this->table . "
              WHERE id = :id
              LIMIT 1";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $this->id);
    $stmt->execute();
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
// Update habit
public function updateHabit() {

$query = "UPDATE " . $this->table . "
          SET title = :title,
              description = :description,
              frequency_type = :frequency_type,
              frequency_value = :frequency_value
          WHERE id = :id
          AND user_id = :user_id";

    $stmt = $this->conn->prepare($query);

    // Sanitize data
    $this->title = htmlspecialchars(strip_tags($this->title));
    $this->description = htmlspecialchars(strip_tags($this->description));
    $this->frequency_type = htmlspecialchars(strip_tags($this->frequency_type));
    $this->frequency_value = htmlspecialchars(strip_tags($this->frequency_value));
    // Bind values
    $stmt->bindParam(':title', $this->title);
    $stmt->bindParam( ':description', $this->description);
    $stmt->bindParam(':id', $this->id);
    $stmt->bindParam(':user_id', $this->user_id);
    $stmt->bindParam(':frequency_type', $this->frequency_type);
$stmt->bindParam(':frequency_value', $this->frequency_value);

    if($stmt->execute()) {
        return true;
    }

    return false;
}
public function getExpectedCompletions($days = 1) {

    $query = "SELECT SUM(
                CASE 
                    WHEN frequency_type = 'daily' THEN frequency_value * :days
                    WHEN frequency_type = 'weekly' THEN frequency_value
                    ELSE frequency_value * :days
                END
              ) as expected
              FROM habits
              WHERE user_id = :user_id";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':user_id', $this->user_id);
    $stmt->bindParam(':days', $days);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
// Count total habits
public function countHabits() {

    $query = "SELECT COUNT(*) as total
              FROM " . $this->table . "
              WHERE user_id = :user_id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':user_id', $this->user_id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
// Count total completions
public function totalCompletions() {

    $query = "SELECT COUNT(habit_logs.id) as total
              FROM habits
              INNER JOIN habit_logs
              ON habits.id = habit_logs.habit_id
              WHERE habits.user_id = :user_id
              AND habit_logs.status = 'done'";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':user_id', $this->user_id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
//Count completed HABITS
 public function completedHabitsCount() {

        $query = "SELECT COUNT(DISTINCT habits.id) as total
                  FROM habits
                  INNER JOIN habit_logs
                  ON habits.id = habit_logs.habit_id
                  WHERE habits.user_id = :user_id
                  AND habit_logs.status = 'done'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
// Get most completed habit
public function bestHabit() {

    $query = "SELECT habits.title,
                     COUNT(habit_logs.id) as total
              FROM habits

              INNER JOIN habit_logs
              ON habits.id = habit_logs.habit_id

              WHERE habits.user_id = :user_id
              AND habit_logs.status = 'done'

              GROUP BY habits.id

              ORDER BY total DESC

              LIMIT 1";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':user_id', $this->user_id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Global leaderboard
public function leaderboard() {

    $query = "SELECT users.name,
                     COUNT(habit_logs.id) as total

              FROM users

              INNER JOIN habits
              ON users.id = habits.user_id

              INNER JOIN habit_logs
              ON habits.id = habit_logs.habit_id

              WHERE habit_logs.status = 'done'

              GROUP BY users.id

              ORDER BY total DESC";

    $stmt = $this->conn->prepare($query);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Verify habit ownership
public function verifyOwnership() {

    $query = "SELECT id
              FROM " . $this->table . "
              WHERE id = :id
              AND user_id = :user_id
              LIMIT 1";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':id', $this->id);
    $stmt->bindParam(':user_id', $this->user_id);

    $stmt->execute();

    return $stmt->rowCount() > 0;
}
}
?>