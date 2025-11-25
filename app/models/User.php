<?php
class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $email;
    public $password;
    public $first_name;
    public $last_name;
    public $role;
    public $avatar;
    public $is_active;
    public $email_verified;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register() {
        $query = "INSERT INTO " . $this->table . " 
                 SET email=:email, password=:password, first_name=:first_name, 
                     last_name=:last_name, verification_token=:verification_token";
        
        $stmt = $this->conn->prepare($query);
        
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
        $verification_token = bin2hex(random_bytes(32));
        
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":verification_token", $verification_token);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // public function login() {
    //     $query = "SELECT id, email, password, first_name, last_name, role, is_active, email_verified 
    //               FROM " . $this->table . " 
    //               WHERE email = :email AND is_active = 1";
        
    //     $stmt = $this->conn->prepare($query);
    //     $stmt->bindParam(":email", $this->email);
    //     $stmt->execute();
        
    //     if($stmt->rowCount() == 1) {
    //         $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
    //         if(password_verify($this->password, $row['password'])) {
    //             $this->id = $row['id'];
    //             $this->first_name = $row['first_name'];
    //             $this->last_name = $row['last_name'];
    //             $this->role = $row['role'];
    //             $this->email_verified = $row['email_verified'];
    //             return true;
    //         }
    //     }
    //     return false;
    // }

    public function login() {
    $query = "SELECT id, email, password, first_name, last_name, role, is_active, email_verified 
              FROM " . $this->table . " 
              WHERE email = :email AND is_active = 1";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":email", $this->email);
    $stmt->execute();
    
    if($stmt->rowCount() == 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Temporary debug output
        if (isset($_GET['debug_login'])) {
            echo "<div style='background: yellow; padding: 10px; margin: 10px;'>";
            echo "<strong>DEBUG LOGIN:</strong><br>";
            echo "Input email: " . $this->email . "<br>";
            echo "Input password: " . $this->password . "<br>";
            echo "Stored hash: " . $row['password'] . "<br>";
            echo "Password verify: " . (password_verify($this->password, $row['password']) ? 'TRUE' : 'FALSE') . "<br>";
            echo "</div>";
        }
        
        if(password_verify($this->password, $row['password'])) {
            $this->id = $row['id'];
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->role = $row['role'];
            $this->email_verified = $row['email_verified'];
            return true;
        }
    }
    return false;
}

    public function emailExists() {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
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
}
?>