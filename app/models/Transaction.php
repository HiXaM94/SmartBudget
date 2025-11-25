<?php
class Transaction {
    private $conn;
    private $table = 'transactions';

    public $id;
    public $account_id;
    public $category_id;
    public $amount;
    public $type;
    public $description;
    public $transaction_date;
    public $attachment;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 SET account_id=:account_id, category_id=:category_id, amount=:amount, 
                     type=:type, description=:description, transaction_date=:transaction_date";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":account_id", $this->account_id);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":amount", $this->amount);
        $stmt->bindParam(":type", $this->type);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":transaction_date", $this->transaction_date);
        
        return $stmt->execute();
    }

    public function readByAccount($account_id) {
        $query = "SELECT t.*, c.name as category_name 
                  FROM " . $this->table . " t 
                  LEFT JOIN categories c ON t.category_id = c.id 
                  WHERE t.account_id = :account_id AND t.description NOT LIKE '[DELETED]%'
                  ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":account_id", $account_id);
        $stmt->execute();
        
        return $stmt;
    }

    public function readByUser($user_id, $filters = [], $limit = null) {
        $query = "SELECT t.*, a.name as account_name, c.name as category_name 
                  FROM " . $this->table . " t 
                  JOIN accounts a ON t.account_id = a.id 
                  LEFT JOIN categories c ON t.category_id = c.id 
                  WHERE a.user_id = :user_id AND t.description NOT LIKE '[DELETED]%'";
        
        // Apply filters
        if (!empty($filters['type']) && $filters['type'] !== 'all') {
            $query .= " AND t.type = :type";
        }
        
        if (!empty($filters['month']) && $filters['month'] !== 'all') {
            $query .= " AND MONTH(t.transaction_date) = :month";
        }
        
        if (!empty($filters['year']) && $filters['year'] !== 'all') {
            $query .= " AND YEAR(t.transaction_date) = :year";
        }

        $query .= " ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT " . intval($limit);
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        
        if (!empty($filters['type']) && $filters['type'] !== 'all') {
            $stmt->bindValue(":type", $filters['type']);
        }
        
        if (!empty($filters['month']) && $filters['month'] !== 'all') {
            $stmt->bindValue(":month", $filters['month']);
        }
        
        if (!empty($filters['year']) && $filters['year'] !== 'all') {
            $stmt->bindValue(":year", $filters['year']);
        }
        
        $stmt->execute();
        
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT t.*, a.user_id, a.name as account_name 
                  FROM " . $this->table . " t 
                  JOIN accounts a ON t.account_id = a.id 
                  WHERE t.id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET account_id = :account_id, category_id = :category_id, 
                      amount = :amount, type = :type, description = :description, 
                      transaction_date = :transaction_date 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":account_id", $this->account_id);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":amount", $this->amount);
        $stmt->bindParam(":type", $this->type);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":transaction_date", $this->transaction_date);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function delete() {
        // Soft delete - prefix description with [DELETED] marker
        $query = "UPDATE " . $this->table . " 
                  SET description = CONCAT('[DELETED] ', description)
                  WHERE id = :id AND description NOT LIKE '[DELETED]%'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function getMonthlySummary($user_id, $month, $year) {
        $query = "SELECT 
                    type,
                    SUM(amount) as total_amount,
                    COUNT(*) as transaction_count
                  FROM " . $this->table . " t 
                  JOIN accounts a ON t.account_id = a.id 
                  WHERE a.user_id = :user_id 
                    AND MONTH(t.transaction_date) = :month 
                    AND YEAR(t.transaction_date) = :year 
                    AND t.description NOT LIKE '[DELETED]%'
                  GROUP BY type";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":month", $month);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        return $stmt;
    }

    // TRASH/RESTORE METHODS
    public function getDeleted($user_id) {
        $query = "SELECT t.*, a.name as account_name, c.name as category_name 
                  FROM " . $this->table . " t 
                  JOIN accounts a ON t.account_id = a.id 
                  LEFT JOIN categories c ON t.category_id = c.id 
                  WHERE a.user_id = :user_id AND t.description LIKE '[DELETED]%'
                  ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        
        return $stmt;
    }

    public function restore() {
        // Remove [DELETED] prefix from description
        $query = "UPDATE " . $this->table . " 
                  SET description = REPLACE(description, '[DELETED] ', '')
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