<?php
class Post {
    private $conn;
    private $table = 'posts';

    public $id;
    public $user_id;
    public $title;
    public $content;
    public $type;
    public $is_public;
    public $is_deleted;
    public $likes_count;
    public $comments_count;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                 SET user_id=:user_id, title=:title, content=:content, type=:type, is_public=:is_public";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":content", $this->content);
        $stmt->bindParam(":type", $this->type);
        $stmt->bindParam(":is_public", $this->is_public);
        return $stmt->execute();
    }

    public function readAll($limit = null) {
        $query = "SELECT p.*, u.first_name, u.last_name 
                  FROM " . $this->table . " p 
                  JOIN users u ON p.user_id = u.id 
                  WHERE p.is_public = 1 
                  AND (p.content NOT LIKE '[DELETED]%' OR p.content IS NULL)
                  ORDER BY p.created_at DESC";
        if ($limit) {
            $query .= " LIMIT " . $limit;
        }
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readByUser($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  AND (content NOT LIKE '[DELETED]%' OR content IS NULL)
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $query = "SELECT p.*, u.first_name, u.last_name 
                  FROM " . $this->table . " p 
                  JOIN users u ON p.user_id = u.id 
                  WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, content = :content, type = :type, is_public = :is_public 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":content", $this->content);
        $stmt->bindParam(":type", $this->type);
        $stmt->bindParam(":is_public", $this->is_public);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    public function delete() {
        $query = "UPDATE " . $this->table . " 
                  SET content = CONCAT('[DELETED] ', content)
                  WHERE id = :id AND content NOT LIKE '[DELETED]%'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    public function addLike($post_id, $user_id) {
        $checkQuery = "SELECT id FROM likes WHERE post_id = :post_id AND user_id = :user_id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(":post_id", $post_id);
        $checkStmt->bindParam(":user_id", $user_id);
        $checkStmt->execute();
        if ($checkStmt->rowCount() > 0) {
            return false;
        }
        $likeQuery = "INSERT INTO likes (post_id, user_id) VALUES (:post_id, :user_id)";
        $likeStmt = $this->conn->prepare($likeQuery);
        $likeStmt->bindParam(":post_id", $post_id);
        $likeStmt->bindParam(":user_id", $user_id);
        if ($likeStmt->execute()) {
            $updateQuery = "UPDATE " . $this->table . " SET likes_count = likes_count + 1 WHERE id = :post_id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(":post_id", $post_id);
            return $updateStmt->execute();
        }
        return false;
    }

    // TRASH/RESTORE METHODS
    public function getDeleted($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id AND content LIKE '[DELETED]%'
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function restore() {
        $query = "UPDATE " . $this->table . " 
                  SET content = REPLACE(content, '[DELETED] ', '')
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

    public function getComments($post_id) {
        $query = "SELECT c.*, u.first_name, u.last_name 
                  FROM comments c 
                  JOIN users u ON c.user_id = u.id 
                  WHERE c.post_id = :post_id 
                  ORDER BY c.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":post_id", $post_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>