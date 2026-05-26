<?php

class Friend {

    private $conn;
    private $table = "friends";

    public $sender_id;
    public $receiver_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Send friend request
    public function sendRequest() {

        $query = "INSERT INTO " . $this->table . "
                  (sender_id, receiver_id)
                  VALUES
                  (:sender_id, :receiver_id)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':sender_id', $this->sender_id);
        $stmt->bindParam(':receiver_id', $this->receiver_id);

        if($stmt->execute()) {
            return true;
        }

        return false;
    }
 // Get incoming pending requests
public function getPendingRequests($user_id) {

    $query = "SELECT
                    friends.id,
                    users.name,
                    users.email

              FROM friends

              INNER JOIN users
              ON users.id = friends.sender_id

              WHERE friends.receiver_id = :user_id

              AND friends.status = 'pending'";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(':user_id', $user_id);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Accept request
public function acceptRequest($request_id) {

    $query = "UPDATE friends
              SET status = 'accepted'
              WHERE id = :id
              AND status = 'pending'";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $request_id);
    return $stmt->execute();
}
// Get accepted friends
public function getFriends($user_id) {

    $query = "SELECT friends.id as friendship_id,
                 users.id,
                 users.name,
                 users.email
          FROM friends
          INNER JOIN users
          ON (
                users.id = friends.sender_id
                OR
                users.id = friends.receiver_id
             )
          WHERE (
                friends.sender_id = :user_id
                OR
                friends.receiver_id = :user_id
                )
          AND friends.status = 'accepted'
          AND users.id != :user_id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}
// Check existing friendship
public function requestExists() {
    $query = "SELECT id
              FROM " . $this->table . "
              WHERE (
                    sender_id = :sender_id
                    AND receiver_id = :receiver_id
                    )
              OR (
                    sender_id = :receiver_id
                    AND receiver_id = :sender_id
                    )

              LIMIT 1";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':sender_id', $this->sender_id);
    $stmt->bindParam(':receiver_id', $this->receiver_id);
    $stmt->execute();

    return $stmt->rowCount() > 0;
}
// Remove friendship/request
public function removeFriendship($friendship_id) {

    $query = "DELETE FROM " . $this->table . "
              WHERE id = :id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $friendship_id);

    return $stmt->execute();

    }
// Get sent pending requests
public function getSentPendingRequests($user_id) {

    $query = "SELECT friends.id,
                     users.name,
                     users.email
              FROM friends
              INNER JOIN users
              ON users.id = friends.receiver_id
              WHERE friends.sender_id = :user_id
              AND friends.status = 'pending'";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

     }
// Check relationship between users
public function friendshipExists($user1, $user2) {

    $query = "SELECT status
              FROM friends
              WHERE (
                    sender_id = :user1
                    AND receiver_id = :user2
                    )
              OR (
                    sender_id = :user2
                    AND receiver_id = :user1
                    )
              LIMIT 1";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':user1', $user1);
    $stmt->bindParam(':user2', $user2);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);

}

 }
?>