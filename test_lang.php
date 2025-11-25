<?php
require_once 'app/utils/Language.php';
Language::init();

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>">
<head>
    <title>Language Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Language Test</h1>
        
        <div class="card">
            <div class="card-body">
                <h3>Current Language: <?php echo Language::getCurrentLanguage(); ?></h3>
                <p>Translation test: <?php echo Language::trans('welcome'); ?></p>
                <p>Currency test: <?php echo Language::formatCurrency(1234.56); ?></p>
                
                <h4>Switch Language:</h4>
                <a href="test_lang.php?lang=en" class="btn btn-primary">English</a>
                <a href="test_lang.php?lang=fr" class="btn btn-primary">Français</a>
                <a href="test_lang.php?lang=ar" class="btn btn-primary">العربية</a>
                
                <h4 class="mt-4">Session Data:</h4>
                <pre><?php var_dump($_SESSION); ?></pre>
            </div>
        </div>
    </div>
</body>
</html>