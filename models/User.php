<?php

class User {

    private $conn;
    private $table = "users";
    public $id;
    public $name;
    public $email;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register user
    public function register() {

        $query = "INSERT INTO " . $this->table . "
                  (name, email, password)
                  VALUES
                  (:name, :email, :password)";

        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = htmlspecialchars(strip_tags($this->password));

        // Hash password
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $hashed_password);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Check if email already exists
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

// Login user
public function login() {

    $query = "SELECT * FROM " . $this->table . "
              WHERE email = :email
              LIMIT 1";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':email', $this->email);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if($row) {
        // Verify password
        if(password_verify($this->password, $row['password'])) {
            return $row;
        }
    }

    return false;
}
// Get all users except current user
public function getOtherUsers() {
    $query = "SELECT id, name, email
              FROM users
              WHERE id != :id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $this->id);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
// Search users
public function searchUsers($keyword, $current_user_id) {

    $query = "SELECT id, name, email
              FROM users
              WHERE (
                    name LIKE :keyword
                    OR
                    email LIKE :keyword
                    )
              AND id != :current_user_id";

    $stmt = $this->conn->prepare($query);
    $searchTerm = "%" . $keyword . "%";
    $stmt->bindParam(':keyword', $searchTerm);
    $stmt->bindParam(
        ':current_user_id',
        $current_user_id
    );

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
?>
