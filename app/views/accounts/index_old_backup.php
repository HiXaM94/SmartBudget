<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::trans('my_accounts'); ?> - <?php echo Language::trans('app_name'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .account-card {
            transition: transform 0.2s;
            border-left: 4px solid;
        }
        .account-card:hover {
            transform: translateY(-5px);
        }
        .courant { border-left-color: #007bff; }
        .epargne { border-left-color: #28a745; }
        .investissement { border-left-color: #ffc107; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-wallet me-2"></i><?php echo Language::trans('my_accounts'); ?></h1>
            <a href="index.php?page=accounts&action=create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i><?php echo Language::trans('new_account'); ?>
            </a>
        </div>

        <!-- Total Balance Summary -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="card-title"><?php echo Language::trans('total_balance'); ?></h5>
                                <h2 class="card-text"><?php echo Language::formatCurrency($total_balance); ?></h2>
                                <p class="card-text"><?php echo Language::trans('consolidated_balance'); ?></p>
                            </div>
                            <div class="col-md-4 text-end">
                                <i class="fas fa-chart-line fa-4x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accounts Grid -->
        <div class="row">
            <?php if (!empty($accounts)): ?>
                <?php foreach ($accounts as $account): ?>
                <div class="col-md-4 mb-4">
                    <div class="card account-card h-100 <?php echo $account['type']; ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($account['name']); ?></h5>
                                    <span class="badge bg-<?php 
                                        echo $account['type'] === 'courant' ? 'primary' : 
                                             ($account['type'] === 'epargne' ? 'success' : 'warning'); 
                                    ?>">
                                        <?php echo Language::trans('account_type_' . $account['type']); ?>
                                    </span>
                                </div>
                                <i class="fas fa-wallet fa-2x text-muted"></i>
                            </div>
                            
                            <h3 class="card-text text-<?php echo $account['balance'] >= 0 ? 'success' : 'danger'; ?> mb-3">
                                <?php echo Language::formatCurrency($account['balance']); ?>
                            </h3>
                            
                            <p class="card-text text-muted">
                                <small>
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo Language::trans('created_on'); ?> <?php echo date('d/m/Y', strtotime($account['created_at'])); ?>
                                </small>
                            </p>
                            
                            <div class="btn-group w-100" role="group">
                                <a href="index.php?page=transactions&account_id=<?php echo $account['id']; ?>" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-list me-1"></i><?php echo Language::trans('view_transactions'); ?>
                                </a>
                                <a href="index.php?page=accounts&action=edit&id=<?php echo $account['id']; ?>" 
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-edit me-1"></i><?php echo Language::trans('edit'); ?>
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm" 
                                        onclick="deleteAccount(<?php echo $account['id']; ?>, '<?php echo htmlspecialchars($account['name']); ?>')">
                                    <i class="fas fa-trash me-1"></i><?php echo Language::trans('delete'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-wallet fa-4x text-muted mb-3"></i>
                            <h4><?php echo Language::trans('no_accounts_created'); ?></h4>
                            <p class="text-muted"><?php echo Language::trans('create_first_account_message'); ?></p>
                            <a href="index.php?page=accounts&action=create" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-1"></i><?php echo Language::trans('create_first_account'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Stats -->
        <?php if (!empty($accounts)): ?>
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('number_of_accounts'); ?></h6>
                        <h3 class="text-primary"><?php echo count($accounts); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('checking_accounts'); ?></h6>
                        <h3 class="text-info">
                            <?php echo count(array_filter($accounts, function($acc) { return $acc['type'] === 'courant'; })); ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('savings_accounts'); ?></h6>
                        <h3 class="text-success">
                            <?php echo count(array_filter($accounts, function($acc) { return $acc['type'] === 'epargne'; })); ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('investment_accounts'); ?></h6>
                        <h3 class="text-warning">
                            <?php echo count(array_filter($accounts, function($acc) { return $acc['type'] === 'investissement'; })); ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Delete Form (hidden) -->
    <form id="deleteForm" method="POST" action="index.php?page=accounts&action=delete" style="display: none;">
        <input type="hidden" name="id" id="deleteId">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteAccount(id, name) {
            if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + name + '?')) {
                document.getElementById('deleteId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>