<?php

require_once '../models/Habit.php';

class HabitService {

    private $habit;
    public $error;

 public function __construct($db) {
        $this->habit = new Habit($db);
 }

    // Create habit safely
  public function createHabit(
        $user_id,
        $title,
        $description,
        $frequency_type,
        $frequency_value
    ) {
        // Validate title
        if(strlen($title) < 3) {
            $this->error =
                "Title must be at least 3 characters.";

            return false;
        }

        // Sanitize input
        $title = htmlspecialchars(strip_tags($title));
        $description =htmlspecialchars(strip_tags($description));

        // Assign values
        $this->habit->user_id = $user_id;
        $this->habit->title = $title;
        $this->habit->description =$description;
        $this->habit->frequency_type = $frequency_type;
        $this->habit->frequency_value = $frequency_value;

        // Save habit
        return $this->habit->createHabit();
    }
}