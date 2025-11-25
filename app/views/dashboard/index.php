<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::trans('dashboard'); ?> - <?php echo Language::trans('app_name'); ?></title>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom Dashboard CSS -->
    <link href="app/public/assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Include Sidebar -->
        <?php include __DIR__ . '/../partials/header_modern.php'; ?>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="topbar-left">
                    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><?php echo Language::trans('dashboard'); ?></h1>
                </div>
                <div class="topbar-right">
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
                <!-- Welcome Section -->
                <div class="welcome-section">
                    <p class="welcome-message">
                        <?php echo Language::trans('welcome'); ?>, 
                        <strong><?php echo explode(' ', $_SESSION['user_name'])[0]; ?></strong>! 
                        <?php echo Language::trans('welcome_dashboard'); ?>
                    </p>
                </div>

                <!-- Stats Cards Grid -->
                <div class="stats-grid">
                    <!-- Total Balance Card -->
                    <div class="stat-card blue">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title"><?php echo Language::trans('total_balance'); ?></div>
                                <div class="stat-card-value"><?php echo Language::formatCurrency($totalBalance ?? 0); ?></div>
                                <div class="stat-card-footer"><?php echo Language::trans('on_all_accounts'); ?></div>
                            </div>
                            <div class="stat-card-icon">
                                <i class="fas fa-coins"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Income Card -->
                    <div class="stat-card green">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title"><?php echo Language::trans('monthly_income'); ?></div>
                                <div class="stat-card-value"><?php echo Language::formatCurrency($monthlyIncome ?? 0); ?></div>
                                <div class="stat-card-footer"><?php echo Language::trans('current_month_income'); ?></div>
                            </div>
                            <div class="stat-card-icon">
                                <i class="fas fa-arrow-down"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Expenses Card -->
                    <div class="stat-card red">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title"><?php echo Language::trans('monthly_expenses'); ?></div>
                                <div class="stat-card-value"><?php echo Language::formatCurrency($monthlyExpenses ?? 0); ?></div>
                                <div class="stat-card-footer"><?php echo Language::trans('current_month_expenses'); ?></div>
                            </div>
                            <div class="stat-card-icon">
                                <i class="fas fa-arrow-up"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Active Goals Card -->
                    <div class="stat-card yellow">
                        <div class="stat-card-header">
                            <div>
                                <div class="stat-card-title"><?php echo Language::trans('active_goals'); ?></div>
                                <div class="stat-card-value"><?php echo $activeGoals ?? 0; ?></div>
                                <div class="stat-card-footer"><?php echo Language::trans('goals_in_progress'); ?></div>
                            </div>
                            <div class="stat-card-icon">
                                <i class="fas fa-bullseye"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panels Grid - Row 1 -->
                <div class="panels-grid" style="margin-bottom: 1.5rem;">
                    <!-- Quick Actions Panel -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title">
                                <i class="fas fa-bolt text-yellow"></i>
                                <?php echo Language::trans('quick_actions'); ?>
                            </h2>
                        </div>
                        <div class="panel-body">
                            <div class="quick-actions-grid">
                                <a href="index.php?page=transactions&action=create" class="action-btn blue">
                                    <i class="fas fa-plus"></i>
                                    <span><?php echo Language::trans('create_transaction'); ?></span>
                                </a>
                                <a href="index.php?page=accounts&action=create" class="action-btn green">
                                    <i class="fas fa-wallet"></i>
                                    <span><?php echo Language::trans('create_account'); ?></span>
                                </a>
                                <a href="index.php?page=goals&action=create" class="action-btn yellow">
                                    <i class="fas fa-bullseye"></i>
                                    <span><?php echo Language::trans('create_goal'); ?></span>
                                </a>
                                <a href="index.php?page=community&action=create" class="action-btn cyan">
                                    <i class="fas fa-share"></i>
                                    <span><?php echo Language::trans('create_post'); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Transactions Panel -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title">
                                <i class="fas fa-history text-blue"></i>
                                <?php echo Language::trans('recent_transactions'); ?>
                            </h2>
                            <a href="index.php?page=transactions" style="color: var(--primary-blue); text-decoration: none; font-weight: 600; font-size: 0.875rem;">
                                <?php echo Language::trans('view_all'); ?> →
                            </a>
                        </div>
                        <div class="panel-body">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div class="empty-state-title">
                                    <?php echo Language::trans('no_recent_transactions'); ?>
                                </div>
                                <a href="index.php?page=transactions&action=create" class="empty-state-btn">
                                    <i class="fas fa-plus"></i>
                                    <span><?php echo Language::trans('add_first_transaction'); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panels Grid - Row 2 -->
                <div class="panels-grid">
                    <!-- Community Activity Panel -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title">
                                <i class="fas fa-users text-green"></i>
                                <?php echo Language::trans('community_activity'); ?>
                            </h2>
                            <a href="index.php?page=community" style="color: var(--success-green); text-decoration: none; font-weight: 600; font-size: 0.875rem;">
                                <?php echo Language::trans('explore'); ?> →
                            </a>
                        </div>
                        <div class="panel-body">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="empty-state-title">
                                    <?php echo Language::trans('join_community'); ?>
                                </div>
                                <a href="index.php?page=community" class="empty-state-btn green">
                                    <i class="fas fa-users"></i>
                                    <span><?php echo Language::trans('view_discussions'); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Goals Panel -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title">
                                <i class="fas fa-bullseye text-yellow"></i>
                                <?php echo Language::trans('recent_goals'); ?>
                            </h2>
                            <a href="index.php?page=goals" style="color: var(--warning-yellow); text-decoration: none; font-weight: 600; font-size: 0.875rem;">
                                <?php echo Language::trans('view_all'); ?> →
                            </a>
                        </div>
                        <div class="panel-body">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-target"></i>
                                </div>
                                <div class="empty-state-title">
                                    <?php echo Language::trans('no_goals_defined'); ?>
                                </div>
                                <a href="index.php?page=goals&action=create" class="empty-state-btn yellow">
                                    <i class="fas fa-plus"></i>
                                    <span><?php echo Language::trans('create_goal'); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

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
