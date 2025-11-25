<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::trans('dashboard'); ?> - <?php echo Language::trans('app_name'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .card {
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .stats-card {
            border-left: 4px solid;
        }
        .income-card {
            border-left-color: #28a745;
        }
        .expense-card {
            border-left-color: #dc3545;
        }
        .balance-card {
            border-left-color: #007bff;
        }
        .goal-card {
            border-left-color: #ffc107;
        }
        <?php if (Language::getCurrentLanguage() === 'ar'): ?>
        /* RTL specific styles for Arabic */
        .stats-card {
            border-left: none;
            border-right: 4px solid;
        }
        .income-card {
            border-right-color: #28a745;
        }
        .expense-card {
            border-right-color: #dc3545;
        }
        .balance-card {
            border-right-color: #007bff;
        }
        .goal-card {
            border-right-color: #ffc107;
        }
        .me-auto {
            margin-left: auto !important;
            margin-right: 0 !important;
        }
        .ms-auto {
            margin-right: auto !important;
            margin-left: 0 !important;
        }
        .me-1 { margin-left: 0.25rem !important; margin-right: 0 !important; }
        .me-2 { margin-left: 0.5rem !important; margin-right: 0 !important; }
        .me-3 { margin-left: 1rem !important; margin-right: 0 !important; }
        .ms-1 { margin-right: 0.25rem !important; margin-left: 0 !important; }
        .ms-2 { margin-right: 0.5rem !important; margin-left: 0 !important; }
        .ms-3 { margin-right: 1rem !important; margin-left: 0 !important; }
        .text-end { text-align: left !important; }
        .text-start { text-align: right !important; }
        <?php endif; ?>
    </style>
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <!-- Flash Messages -->
    <?php
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        echo '<div class="container mt-3">
                <div class="alert alert-'.$flash['type'].' alert-dismissible fade show">
                    '.$flash['message'].'
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              </div>';
    }
    ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <h1><?php echo Language::trans('dashboard'); ?></h1>
                <p class="lead"><?php echo Language::trans('welcome'); ?>, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?> !</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card balance-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title text-muted"><?php echo Language::trans('total_balance'); ?></h6>
                                <h3 class="card-text text-primary"><?php echo Language::formatCurrency(0); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-euro-sign fa-2x text-primary"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted"><?php echo Language::trans('on_all_accounts'); ?></small></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stats-card income-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title text-muted"><?php echo Language::trans('monthly_income'); ?></h6>
                                <h3 class="card-text text-success"><?php echo Language::formatCurrency(0); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-arrow-down fa-2x text-success"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted"><?php echo Language::trans('current_month_income'); ?></small></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stats-card expense-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title text-muted"><?php echo Language::trans('monthly_expenses'); ?></h6>
                                <h3 class="card-text text-danger"><?php echo Language::formatCurrency(0); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-arrow-up fa-2x text-danger"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted"><?php echo Language::trans('current_month_expenses'); ?></small></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card stats-card goal-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title text-muted"><?php echo Language::trans('active_goals'); ?></h6>
                                <h3 class="card-text text-warning">0</h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-bullseye fa-2x text-warning"></i>
                            </div>
                        </div>
                        <p class="card-text"><small class="text-muted"><?php echo Language::trans('goals_in_progress'); ?></small></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Recent Activity -->
        <div class="row">
            <!-- Quick Actions -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bolt me-2 text-warning"></i><?php echo Language::trans('quick_actions'); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="index.php?page=transactions&action=create" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fas fa-plus me-1"></i><?php echo Language::trans('create_transaction'); ?>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="index.php?page=accounts&action=create" class="btn btn-outline-success w-100 mb-2">
                                    <i class="fas fa-wallet me-1"></i><?php echo Language::trans('create_account'); ?>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="index.php?page=goals&action=create" class="btn btn-outline-warning w-100 mb-2">
                                    <i class="fas fa-bullseye me-1"></i><?php echo Language::trans('create_goal'); ?>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="index.php?page=community&action=create" class="btn btn-outline-info w-100 mb-2">
                                    <i class="fas fa-share me-1"></i><?php echo Language::trans('create_post'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2 text-info"></i><?php echo Language::trans('recent_transactions'); ?>
                        </h5>
                        <a href="index.php?page=transactions" class="btn btn-sm btn-outline-primary"><?php echo Language::trans('view_all'); ?></a>
                    </div>
                    <div class="card-body">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-receipt fa-3x mb-3"></i>
                            <p><?php echo Language::trans('no_recent_transactions'); ?></p>
                            <a href="index.php?page=transactions&action=create" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i><?php echo Language::trans('add_first_transaction'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Community & Goals -->
        <div class="row">
            <!-- Community Activity -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-users me-2 text-success"></i><?php echo Language::trans('community_activity'); ?>
                        </h5>
                        <a href="index.php?page=community" class="btn btn-sm btn-outline-success"><?php echo Language::trans('explore'); ?></a>
                    </div>
                    <div class="card-body">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-comments fa-3x mb-3"></i>
                            <p><?php echo Language::trans('join_community'); ?></p>
                            <a href="index.php?page=community" class="btn btn-success">
                                <i class="fas fa-users me-1"></i><?php echo Language::trans('view_discussions'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Goals -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bullseye me-2 text-warning"></i><?php echo Language::trans('recent_goals'); ?>
                        </h5>
                        <a href="index.php?page=goals" class="btn btn-sm btn-outline-warning"><?php echo Language::trans('view_all'); ?></a>
                    </div>
                    <div class="card-body">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-target fa-3x mb-3"></i>
                            <p><?php echo Language::trans('no_goals_defined'); ?></p>
                            <a href="index.php?page=goals&action=create" class="btn btn-warning">
                                <i class="fas fa-plus me-1"></i><?php echo Language::trans('create_goal'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light mt-5 py-4">
        <div class="container text-center">
            <p class="text-muted mb-0"><?php echo Language::trans('app_name'); ?> Community &copy; 2024 - <?php echo Language::trans('smart_budget_management'); ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading animation to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // RTL specific adjustments
            <?php if (Language::getCurrentLanguage() === 'ar'): ?>
            // Adjust Bootstrap dropdowns for RTL
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.left = 'auto';
                menu.style.right = '0';
            });
            <?php endif; ?>
        });
    </script>
</body>
</html>