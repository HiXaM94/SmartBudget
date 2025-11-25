<?php
class Auth {
    
    public static function check() {
        return isset($_SESSION['user_id']);
    }
    
    public static function user() {
        if (self::check()) {
            return [
                'id' => $_SESSION['user_id'],
                'email' => $_SESSION['user_email'],
                'name' => $_SESSION['user_name'],
                'role' => $_SESSION['user_role']
            ];
        }
        return null;
    }
    
    public static function isAdmin() {
        return self::check() && $_SESSION['user_role'] === 'admin';
    }
    
    public static function requireAuth() {
        if (!self::check()) {
            Helpers::redirect('index.php?page=auth&action=login');
        }
    }
}
?>