<?php
// Load language helper (already loaded in index.php)
$current_page = $_GET['page'] ?? 'dashboard';
$current_lang = Language::getCurrentLanguage();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?php echo Language::url('dashboard'); ?>">
            <i class="fas fa-chart-pie me-2"></i><?php echo Language::trans('app_name'); ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>"
                       href="<?php echo Language::url('dashboard'); ?>">
                        <i class="fas fa-tachometer-alt me-1"></i><?php echo Language::trans('dashboard'); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'accounts' ? 'active' : ''; ?>"
                       href="<?php echo Language::url('accounts'); ?>">
                        <i class="fas fa-wallet me-1"></i><?php echo Language::trans('accounts'); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'transactions' ? 'active' : ''; ?>"
                       href="<?php echo Language::url('transactions'); ?>">
                        <i class="fas fa-exchange-alt me-1"></i><?php echo Language::trans('transactions'); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'goals' ? 'active' : ''; ?>"
                       href="<?php echo Language::url('goals'); ?>">
                        <i class="fas fa-bullseye me-1"></i><?php echo Language::trans('goals'); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'community' ? 'active' : ''; ?>"
                       href="<?php echo Language::url('community'); ?>">
                        <i class="fas fa-users me-1"></i><?php echo Language::trans('community'); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page === 'trash' ? 'active' : ''; ?>"
                       href="<?php echo Language::url('trash'); ?>">
                        <i class="fas fa-trash-restore me-1"></i><?php echo Language::trans('trash'); ?>
                    </a>
                </li>
            </ul>
            <div class="navbar-nav align-items-center">
                <!-- Language Switcher -->
                <?php
                $languages = [
                    'en' => 'English',
                    'fr' => 'Français',
                    'ar' => 'العربية'
                ];
                ?>
                <div class="dropdown">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-language me-1"></i>
                        <?php echo $languages[$current_lang] ?? $current_lang; ?>
                    </button>
                    <ul class="dropdown-menu">
                        <?php foreach ($languages as $code => $name): ?>
                            <?php
                            $params = $_GET;
                            $params['lang'] = $code;
                            $url = 'index.php?' . http_build_query($params);
                            ?>
                            <li>
                                <a class="dropdown-item <?php echo $current_lang === $code ? 'active' : ''; ?>"
                                   href="<?php echo $url; ?>">
                                    <?php echo $name; ?>
                                    <?php if ($current_lang === $code): ?>
                                        <i class="fas fa-check ms-2"></i>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <span class="navbar-text me-3 ms-3">
                    <i class="fas fa-user me-1"></i><?php echo $_SESSION['user_name']; ?>
                </span>
                <a class="nav-link" href="<?php echo Language::url('auth', 'logout'); ?>">
                    <i class="fas fa-sign-out-alt me-1"></i><?php echo Language::trans('logout'); ?>
                </a>
            </div>
        </div>
    </div>
</nav>

<?php
// Flash Messages
if (isset($_SESSION['flash_message'])) {
    $flash = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
    echo '<div class="container mt-3">
            <div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show">
                ' . $flash['message'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          </div>';
}
?>