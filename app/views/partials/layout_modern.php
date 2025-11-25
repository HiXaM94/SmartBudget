<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'SmartBudget'; ?> - <?php echo Language::trans('app_name'); ?></title>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom Dashboard CSS -->
    <link href="app/public/assets/css/dashboard.css" rel="stylesheet">
    
    <!-- RTL CSS for Arabic -->
    <?php if (Language::getCurrentLanguage() === 'ar'): ?>
        <link href="app/public/assets/css/rtl.css" rel="stylesheet">
    <?php endif; ?>
    
    <!-- Page Specific Styles -->
    <?php if (isset($extra_styles)): ?>
        <?php echo $extra_styles; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Include Sidebar -->
        <?php include __DIR__ . '/header_modern.php'; ?>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="topbar-left">
                    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><?php echo $page_heading ?? Language::trans('dashboard'); ?></h1>
                </div>
                <div class="topbar-right">
                    <?php if (isset($topbar_actions)): ?>
                        <?php echo $topbar_actions; ?>
                    <?php endif; ?>
                    <a href="<?php echo Language::url('auth', 'logout'); ?>" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span><?php echo Language::trans('logout'); ?></span>
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            <?php
            if (isset($_SESSION['flash_message'])) {
                $flash = $_SESSION['flash_message'];
                unset($_SESSION['flash_message']);
                echo '<div class="flash-message ' . $flash['type'] . '">
                        ' . $flash['message'] . '
                      </div>';
            }
            ?>

            <!-- Content Section -->
            <div class="content">
                <?php echo $page_content; ?>
            </div>
        </main>
    </div>

    <!-- Page Specific Scripts -->
    <?php if (isset($extra_scripts)): ?>
        <?php echo $extra_scripts; ?>
    <?php endif; ?>

    <!-- JavaScript for Animations -->
    <script>
        // Animate cards on load
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Animate panels
            const panels = document.querySelectorAll('.panel');
            panels.forEach((panel, index) => {
                panel.style.opacity = '0';
                panel.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    panel.style.transition = 'all 0.5s ease';
                    panel.style.opacity = '1';
                    panel.style.transform = 'translateY(0)';
                }, 400 + (index * 100));
            });

            // Animate account cards
            const accountCards = document.querySelectorAll('.account-card');
            accountCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Auto-hide flash messages after 5 seconds
            const flashMessage = document.querySelector('.flash-message');
            if (flashMessage) {
                setTimeout(() => {
                    flashMessage.style.transition = 'all 0.3s ease';
                    flashMessage.style.opacity = '0';
                    flashMessage.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        flashMessage.remove();
                    }, 300);
                }, 5000);
            }
        });
    </script>
</body>
</html>
