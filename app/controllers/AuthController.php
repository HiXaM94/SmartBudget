<?php
class AuthController {
    private $user;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        // Manually include User class to ensure it's loaded
        require_once __DIR__ . '/../models/User.php';
        $this->user = new User($db);
    }

    public function login() {
        // Check if user is already logged in
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?page=dashboard");
            exit();
        }

        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            $this->user->email = $email;
            $this->user->password = $password;
            
            // Debug: Check if user exists
            if ($this->user->emailExists()) {
                // Try to login
                if($this->user->login()) {
                    $_SESSION['user_id'] = $this->user->id;
                    $_SESSION['user_email'] = $this->user->email;
                    $_SESSION['user_name'] = $this->user->first_name . ' ' . $this->user->last_name;
                    $_SESSION['user_role'] = $this->user->role;
                    
                    header("Location: index.php?page=dashboard");
                    exit();
                } else {
                    $error = Language::trans('invalid_password', 'Mot de passe incorrect pour cet email.');
                }
            } else {
                $error = Language::trans('account_not_found', 'Aucun compte trouvé avec cet email.');
            }
        }
        
        // Show login form
        echo '
        <!DOCTYPE html>
        <html lang="'.Language::getCurrentLanguage().'" dir="'.(Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr').'">
        <head>
            <title>'.Language::trans('login').' - '.Language::trans('app_name').'</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                .auth-container { 
                    min-height: 100vh; 
                    background: rgba(248, 249, 250, 0.9); 
                    display: flex; 
                    align-items: center; 
                    justify-content: center; 
                    padding: 20px; 
                }
                .auth-card { 
                    background: white; 
                    border-radius: 15px; 
                    box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
                    padding: 2rem; 
                    width: 100%; 
                    max-width: 400px; 
                }
            </style>
        </head>
        <body>
            <div class="auth-container">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">'.Language::trans('app_name').'</h2>
                        <p class="text-muted">'.Language::trans('login_subtitle', 'Connectez-vous à votre compte').'</p>
                    </div>
                    '.(isset($error) && $error !== '' ? '<div class="alert alert-danger">'.$error.'</div>' : '').'
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">'.Language::trans('email').'</label>
                            <input type="email" name="email" class="form-control" required value="demo@example.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">'.Language::trans('password').'</label>
                            <input type="password" name="password" class="form-control" required value="123456">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">'.Language::trans('login').'</button>
                        <div class="text-center">
                            <a href="index.php?page=auth&action=register" class="text-decoration-none">'.Language::trans('create_account', 'Créer un compte').'</a>
                        </div>
                        
                        <!-- Language Switcher -->
                        <div class="text-center mt-3">
                            <div class="btn-group btn-group-sm">
                                <a href="index.php?page=auth&action=login&lang=fr" class="btn btn-outline-secondary '.(Language::getCurrentLanguage() === 'fr' ? 'active' : '').'">FR</a>
                                <a href="index.php?page=auth&action=login&lang=en" class="btn btn-outline-secondary '.(Language::getCurrentLanguage() === 'en' ? 'active' : '').'">EN</a>
                                <a href="index.php?page=auth&action=login&lang=ar" class="btn btn-outline-secondary '.(Language::getCurrentLanguage() === 'ar' ? 'active' : '').'">AR</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </body>
        </html>';
    }

    public function register() {
        // Check if user is already logged in
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?page=dashboard");
            exit();
        }

        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->user->email = $_POST['email'];
            $this->user->password = $_POST['password'];
            $this->user->first_name = $_POST['first_name'];
            $this->user->last_name = $_POST['last_name'];
            
            // Basic validation
            if (empty($this->user->email) || empty($this->user->password) || empty($this->user->first_name) || empty($this->user->last_name)) {
                $error = Language::trans('all_fields_required', "Tous les champs sont obligatoires.");
            } elseif (!filter_var($this->user->email, FILTER_VALIDATE_EMAIL)) {
                $error = Language::trans('invalid_email', "Format d'email invalide.");
            } elseif (strlen($this->user->password) < 6) {
                $error = Language::trans('password_too_short', "Le mot de passe doit contenir au moins 6 caractères.");
            } else {
                if(!$this->user->emailExists()) {
                    if($this->user->register()) {
                        $success = Language::trans('registration_success', "Compte créé avec succès! Vous pouvez maintenant vous connecter.");
                    } else {
                        $error = Language::trans('registration_error', "Erreur lors de la création du compte. Veuillez réessayer.");
                    }
                } else {
                    $error = Language::trans('email_taken', "Cet email est déjà utilisé.");
                }
            }
        }
        
        echo '
        <!DOCTYPE html>
        <html lang="'.Language::getCurrentLanguage().'" dir="'.(Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr').'">
        <head>
            <title>'.Language::trans('register').' - '.Language::trans('app_name').'</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                .auth-container { 
                    min-height: 100vh; 
                    background: rgba(248, 249, 250, 0.9); 
                    display: flex; 
                    align-items: center; 
                    justify-content: center; 
                    padding: 20px; 
                }
                .auth-card { 
                    background: white; 
                    border-radius: 15px; 
                    box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
                    padding: 2rem; 
                    width: 100%; 
                    max-width: 450px; 
                }
            </style>
        </head>
        <body>
            <div class="auth-container">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">'.Language::trans('app_name').'</h2>
                        <p class="text-muted">'.Language::trans('create_account_subtitle', 'Créez votre compte').'</p>
                    </div>
                    '.(isset($error) && $error !== '' ? '<div class="alert alert-danger">'.$error.'</div>' : '').'
                    '.(isset($success) && $success !== '' ? '<div class="alert alert-success">'.$success.'</div>' : '').'
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">'.Language::trans('first_name').'</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">'.Language::trans('last_name').'</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">'.Language::trans('email').'</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">'.Language::trans('password').'</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                            <div class="form-text">'.Language::trans('password_min_length', 'Minimum 6 caractères').'</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">'.Language::trans('register_button', 'Créer mon compte').'</button>
                        <div class="text-center">
                            <a href="index.php?page=auth&action=login" class="text-decoration-none">'.Language::trans('already_have_account', 'Déjà un compte? Se connecter').'</a>
                        </div>
                        
                        <!-- Language Switcher -->
                        <div class="text-center mt-3">
                            <div class="btn-group btn-group-sm">
                                <a href="index.php?page=auth&action=register&lang=fr" class="btn btn-outline-secondary '.(Language::getCurrentLanguage() === 'fr' ? 'active' : '').'">FR</a>
                                <a href="index.php?page=auth&action=register&lang=en" class="btn btn-outline-secondary '.(Language::getCurrentLanguage() === 'en' ? 'active' : '').'">EN</a>
                                <a href="index.php?page=auth&action=register&lang=ar" class="btn btn-outline-secondary '.(Language::getCurrentLanguage() === 'ar' ? 'active' : '').'">AR</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </body>
        </html>';
    }

    public function logout() {
        // Destroy all session variables
        $_SESSION = array();
        
        // Destroy the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destroy the session
        session_destroy();
        
        // Redirect to login page
        header("Location: index.php?page=auth&action=login");
        exit();
    }
}
?>