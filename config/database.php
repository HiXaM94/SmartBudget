<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'smartbudget';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", 
                                $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            // More detailed error message
            $error_msg = "Database connection failed: " . $exception->getMessage();
            $error_msg .= "\nPlease make sure the database 'smartbudget' exists.";
            throw new Exception($error_msg);
        }
        return $this->conn;
    }
}
?>