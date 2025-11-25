<?php
// Load language helper (already loaded in index.php)
$current_page = $_GET['page'] ?? 'dashboard';
$current_lang = Language::getCurrentLanguage();
$languages = [
    'en' => 'English',
    'fr' => 'Français',
    'ar' => 'العربية'
];
?>
<!-- Vertical Sidebar Navigation -->
<aside class="sidebar" id="sidebar">
    <!-- Logo Section -->
    <div class="sidebar-logo">
        <a href="<?php echo Language::url('dashboard'); ?>">
            <i class="fas fa-chart-pie"></i>
            <span><?php echo Language::trans('app_name'); ?></span>
        </a>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <div class="nav-section-title">Menu Principal</div>
        
        <div class="nav-item">
            <a class="nav-link <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>" 
               href="<?php echo Language::url('dashboard'); ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span><?php echo Language::trans('dashboard'); ?></span>
            </a>
        </div>

        <div class="nav-item">
            <a class="nav-link <?php echo $current_page === 'accounts' ? 'active' : ''; ?>" 
               href="<?php echo Language::url('accounts'); ?>">
                <i class="fas fa-wallet"></i>
                <span><?php echo Language::trans('accounts'); ?></span>
            </a>
        </div>

        <div class="nav-item">
            <a class="nav-link <?php echo $current_page === 'transactions' ? 'active' : ''; ?>" 
               href="<?php echo Language::url('transactions'); ?>">
                <i class="fas fa-exchange-alt"></i>
                <span><?php echo Language::trans('transactions'); ?></span>
            </a>
        </div>

        <div class="nav-item">
            <a class="nav-link <?php echo $current_page === 'goals' ? 'active' : ''; ?>" 
               href="<?php echo Language::url('goals'); ?>">
                <i class="fas fa-bullseye"></i>
                <span><?php echo Language::trans('goals'); ?></span>
            </a>
        </div>

        <div class="nav-section-title">Social</div>

        <div class="nav-item">
            <a class="nav-link <?php echo $current_page === 'community' ? 'active' : ''; ?>" 
               href="<?php echo Language::url('community'); ?>">
                <i class="fas fa-users"></i>
                <span><?php echo Language::trans('community'); ?></span>
            </a>
        </div>

        <div class="nav-section-title">Autres</div>

        <div class="nav-item">
            <a class="nav-link <?php echo $current_page === 'trash' ? 'active' : ''; ?>" 
               href="<?php echo Language::url('trash'); ?>">
                <i class="fas fa-trash-restore"></i>
                <span><?php echo Language::trans('trash'); ?></span>
            </a>
        </div>
    </nav>

    <!-- User Section -->
    <div class="sidebar-user">
        <!-- User Info -->
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-details">
                <span class="user-name"><?php echo $_SESSION['user_name']; ?></span>
                <span class="user-role">Utilisateur</span>
            </div>
        </div>

        <!-- Language Dropdown -->
        <div class="language-dropdown">
            <button class="language-btn" onclick="toggleLanguageMenu()">
                <span>
                    <i class="fas fa-language"></i>
                    <?php echo $languages[$current_lang] ?? $current_lang; ?>
                </span>
                <i class="fas fa-chevron-up"></i>
            </button>
            <div class="language-menu" id="languageMenu">
                <?php foreach ($languages as $code => $name): ?>
                    <?php
                    $params = $_GET;
                    $params['lang'] = $code;
                    $url = 'index.php?' . http_build_query($params);
                    ?>
                    <a href="<?php echo $url; ?>" 
                       class="language-option <?php echo $current_lang === $code ? 'selected' : ''; ?>">
                        <span><?php echo $name; ?></span>
                        <?php if ($current_lang === $code): ?>
                            <i class="fas fa-check"></i>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</aside>

<script>
function toggleLanguageMenu() {
    const menu = document.getElementById('languageMenu');
    menu.classList.toggle('active');
}

// Close language menu when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.querySelector('.language-dropdown');
    const menu = document.getElementById('languageMenu');
    
    if (dropdown && !dropdown.contains(event.target)) {
        menu.classList.remove('active');
    }
});

// Mobile menu toggle
function toggleMobileMenu() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('mobile-open');
}
</script>
