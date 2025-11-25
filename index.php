<?php
session_start();

// Define base path
define('BASE_PATH', __DIR__);

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Manual file loading in correct order
$required_files = [
    // Config files
    BASE_PATH . '/config/database.php',
    BASE_PATH . '/config/config.php',
    
    // Utility files
    BASE_PATH . '/app/utils/Helpers.php',
    BASE_PATH . '/app/utils/Auth.php',
    BASE_PATH . '/app/utils/Validation.php',
    BASE_PATH . '/app/utils/Language.php', 
    
    // Model files
    BASE_PATH . '/app/models/User.php',
    BASE_PATH . '/app/models/Account.php',
    BASE_PATH . '/app/models/Transaction.php',
    BASE_PATH . '/app/models/Goal.php',
    BASE_PATH . '/app/models/Post.php',
    
    // Controller files
    BASE_PATH . '/app/controllers/AuthController.php',
    BASE_PATH . '/app/controllers/DashboardController.php',
    BASE_PATH . '/app/controllers/AccountController.php',
    BASE_PATH . '/app/controllers/TransactionController.php',
    BASE_PATH . '/app/controllers/GoalController.php',
    BASE_PATH . '/app/controllers/CommunityController.php',
    BASE_PATH . '/app/controllers/TrashController.php'
];

// Load all required files
foreach ($required_files as $file) {
    if (file_exists($file)) {
        require_once $file;
    } else {
        // Show friendly error message
        http_response_code(500);
        die("
        <!DOCTYPE html>
        <html>
        <head>
            <title>System Error - SmartBudget</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body>
            <div class='container mt-5'>
                <div class='alert alert-danger'>
                    <h4>Configuration Error</h4>
                    <p>Missing required file: <code>" . basename($file) . "</code></p>
                    <p><strong>File path:</strong> " . $file . "</p>
                    <p>Please make sure all application files are properly installed.</p>
                </div>
                <div class='card'>
                    <div class='card-header'>Required Files Check</div>
                    <div class='card-body'>
                        <ul class='list-group'>
        " . implode('', array_map(function($f) {
            return "<li class='list-group-item " . (file_exists($f) ? 'list-group-item-success' : 'list-group-item-danger') . "'>" . 
                   basename($f) . " - " . (file_exists($f) ? '✓ Found' : '✗ Missing') . "</li>";
        }, $required_files)) . "
                        </ul>
                    </div>
                </div>
            </div>
        </body>
        </html>");
    }
}


// Initialize Language
Language::init();

// Initialize database connection
try {
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    http_response_code(500);
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>Database Error - SmartBudget</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body>
        <div class='container mt-5'>
            <div class='alert alert-danger'>
                <h4>Database Connection Error</h4>
                <p>" . htmlspecialchars($e->getMessage()) . "</p>
                <hr>
                <h5>Troubleshooting Steps:</h5>
                <ol>
                    <li>Make sure MySQL is running in XAMPP</li>
                    <li>Check if the database 'smartbudget' exists</li>
                    <li>Verify username/password in config/database.php</li>
                    <li>Run the database migration script in phpMyAdmin</li>
                </ol>
                <p><strong>SQL to create database:</strong><br>
                <code>CREATE DATABASE smartbudget CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;</code></p>
            </div>
        </div>
    </body>
    </html>");
}

// Get page and action from URL with sanitization
$page = isset($_GET['page']) ? htmlspecialchars($_GET['page']) : 'home';
$action = isset($_GET['action']) ? htmlspecialchars($_GET['action']) : 'index';

// Simple routing system
$controller = null;
switch($page) {
    case 'auth':
        $controller = new AuthController($db);
        break;
        
    case 'dashboard':
        $controller = new DashboardController($db);
        break;
        
    case 'accounts':
        $controller = new AccountController($db);
        break;
        
    case 'transactions':
        $controller = new TransactionController($db);
        break;
        
    case 'goals':
        $controller = new GoalController($db);
        break;
        
    case 'community':
        $controller = new CommunityController($db);
        break;
        
    case 'trash':
        $controller = new TrashController($db);
        break;
        
    default:
        // Redirect based on authentication status
        if (Auth::check()) {
            header("Location: index.php?page=dashboard");
        } else {
            header("Location: index.php?page=auth&action=login");
        }
        exit();
}

// Check authentication for protected pages
$public_pages = ['auth'];
if (!in_array($page, $public_pages) && !Auth::check()) {
    Helpers::setFlashMessage('error', 'Veuillez vous connecter pour accéder à cette page.');
    header("Location: index.php?page=auth&action=login");
    exit();
}

// Execute controller action
try {
    if ($controller && method_exists($controller, $action)) {
        $controller->$action();
    } else {
        // 404 - Page not found
        http_response_code(404);
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Page Not Found - SmartBudget</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body>
            <nav class='navbar navbar-expand-lg navbar-dark bg-primary'>
                <div class='container'>
                    <a class='navbar-brand' href='index.php'>SmartBudget</a>
                </div>
            </nav>
            <div class='container mt-5 text-center'>
                <h1>404 - Page Not Found</h1>
                <p class='lead'>La page que vous recherchez n'existe pas.</p>
                <div class='mt-4'>
                    " . (Auth::check() ? 
                    "<a href='index.php?page=dashboard' class='btn btn-primary me-2'>Tableau de Bord</a>" : 
                    "<a href='index.php?page=auth&action=login' class='btn btn-primary me-2'>Se Connecter</a>") . "
                    <a href='index.php' class='btn btn-outline-secondary'>Page d'Accueil</a>
                </div>
                <div class='mt-4 text-muted'>
                    <small>
                        Page: <code>$page</code> | 
                        Action: <code>$action</code> | 
                        Controller: <code>" . ($controller ? get_class($controller) : 'None') . "</code>
                    </small>
                </div>
            </div>
        </body>
        </html>";
    }
} catch (Exception $e) {
    // Handle any unexpected errors
    http_response_code(500);
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Application Error - SmartBudget</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body>
        <div class='container mt-5'>
            <div class='alert alert-danger'>
                <h4>Application Error</h4>
                <p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
                <p><strong>File:</strong> " . $e->getFile() . " (Line: " . $e->getLine() . ")</p>
                <hr>
                <h5>Stack Trace:</h5>
                <pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>
            </div>
            <div class='text-center'>
                <a href='index.php' class='btn btn-primary'>Retour à l'accueil</a>
            </div>
        </div>
    </body>
    </html>";
}
?>