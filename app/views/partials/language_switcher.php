<?php
$currentLang = Language::getCurrentLanguage();
$languages = [
    'en' => 'English',
    'fr' => 'Français', 
    'ar' => 'العربية'
];

// Get current page info
$currentPage = $_GET['page'] ?? 'dashboard';
$currentAction = $_GET['action'] ?? 'index';
?>
<div class="dropdown">
    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
            data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-language me-1"></i>
        <?php echo Language::getLanguageName($currentLang); ?>
    </button>
    <ul class="dropdown-menu">
        <?php foreach ($languages as $code => $name): ?>
            <?php
            // Build URL with all current parameters + new language
            $urlParams = $_GET;
            $urlParams['lang'] = $code;
            $url = 'index.php?' . http_build_query($urlParams);
            ?>
            <li>
                <a class="dropdown-item <?php echo $currentLang === $code ? 'active' : ''; ?>" 
                   href="<?php echo $url; ?>">
                    <?php echo $name; ?>
                    <?php if ($currentLang === $code): ?>
                        <i class="fas fa-check ms-2"></i>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>