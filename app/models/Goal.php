<?php
class Goal {
    private $conn;
    private $table = 'goals';

    public $id;
    public $user_id;
    public $title;
    public $target_amount;
    public $current_amount;
    public $deadline;
    public $status;

    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 SET user_id=:user_id, title=:title, target_amount=:target_amount, 
                     current_amount=:current_amount, deadline=:deadline, color=:color";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":target_amount", $this->target_amount);
        $stmt->bindParam(":current_amount", $this->current_amount);
        $stmt->bindParam(":deadline", $this->deadline);
        $stmt->bindParam(":color", $this->color);
        
        return $stmt->execute();
    }

    public function readByUser() {
        // Check if is_deleted column exists, if not use title filter
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  AND (title NOT LIKE '[DELETED]%' OR title IS NULL)
                  ORDER BY 
                    CASE status 
                        WHEN 'active' THEN 1 
                        WHEN 'completed' THEN 2 
                        ELSE 3 
                    END,
                    deadline ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->execute();
        
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        if($stmt->rowCount() == 1) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, target_amount = :target_amount, 
                      deadline = :deadline, color = :color 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":target_amount", $this->target_amount);
        $stmt->bindParam(":deadline", $this->deadline);
        $stmt->bindParam(":color", $this->color);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function delete() {
        // Soft delete - prefix title with [DELETED] marker
        $query = "UPDATE " . $this->table . " 
                  SET title = CONCAT('[DELETED] ', title)
                  WHERE id = :id AND title NOT LIKE '[DELETED]%'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function updateProgress($amount) {
        $query = "UPDATE " . $this->table . " 
                  SET current_amount = current_amount + :amount 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":amount", $amount);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function getProgressPercentage() {
        if ($this->target_amount <= 0) return 0;
        return min(100, ($this->current_amount / $this->target_amount) * 100);
    }

    public function updateStatus() {
        $progress = $this->getProgressPercentage();
        $new_status = $progress >= 100 ? 'completed' : 'active';
        
        $query = "UPDATE " . $this->table . " 
                  SET status = :status 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $new_status);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    // TRASH/RESTORE METHODS
    public function getDeleted($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id AND title LIKE '[DELETED]%'
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        
        return $stmt;
    }

    public function restore() {
        // Remove [DELETED] prefix from title
        $query = "UPDATE " . $this->table . " 
                  SET title = REPLACE(title, '[DELETED] ', '')
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }
    public function permanentDelete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>