<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::trans('trash'); ?> - <?php echo Language::trans('app_name'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-trash-restore me-2"></i><?php echo Language::trans('trash'); ?></h1>
        </div>

        <?php 
        $total_items = count($deleted_accounts) + count($deleted_transactions) + count($deleted_goals) + count($deleted_posts);
        ?>

        <?php if ($total_items > 0): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <?php echo Language::trans('trash_message'); ?>
            </div>

            <!-- Deleted Accounts -->
            <?php if (!empty($deleted_accounts)): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-wallet me-2"></i><?php echo Language::trans('accounts'); ?> 
                        <span class="badge bg-secondary"><?php echo count($deleted_accounts); ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo Language::trans('account_name'); ?></th>
                                    <th><?php echo Language::trans('type'); ?></th>
                                    <th><?php echo Language::trans('balance'); ?></th>
                                    <th><?php echo Language::trans('actions'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deleted_accounts as $account): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($account['name']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $account['type'] === 'courant' ? 'primary' : ($account['type'] === 'epargne' ? 'success' : 'warning'); ?>">
                                            <?php echo Language::trans('account_type_' . $account['type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo Language::formatCurrency($account['balance']); ?></td>
                                    <td>
                                        <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                            <input type="hidden" name="type" value="account">
                                            <input type="hidden" name="id" value="<?php echo $account['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-undo me-1"></i><?php echo Language::trans('restore'); ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Deleted Transactions -->
            <?php if (!empty($deleted_transactions)): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-exchange-alt me-2"></i><?php echo Language::trans('transactions'); ?> 
                        <span class="badge bg-secondary"><?php echo count($deleted_transactions); ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo Language::trans('date'); ?></th>
                                    <th><?php echo Language::trans('description'); ?></th>
                                    <th><?php echo Language::trans('account'); ?></th>
                                    <th><?php echo Language::trans('amount'); ?></th>
                                    <th><?php echo Language::trans('actions'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deleted_transactions as $transaction): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($transaction['transaction_date'])); ?></td>
                                    <td><?php echo htmlspecialchars(str_replace('[DELETED] ', '', $transaction['description'])); ?></td>
                                    <td><?php echo htmlspecialchars($transaction['account_name']); ?></td>
                                    <td class="<?php echo $transaction['type'] === 'income' ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo $transaction['type'] === 'income' ? '+' : '-'; ?>
                                        <?php echo Language::formatCurrency($transaction['amount']); ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                            <input type="hidden" name="type" value="transaction">
                                            <input type="hidden" name="id" value="<?php echo $transaction['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-undo me-1"></i><?php echo Language::trans('restore'); ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Deleted Goals -->
            <?php if (!empty($deleted_goals)): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bullseye me-2"></i><?php echo Language::trans('goals'); ?> 
                        <span class="badge bg-secondary"><?php echo count($deleted_goals); ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo Language::trans('goal_title'); ?></th>
                                    <th><?php echo Language::trans('target_amount'); ?></th>
                                    <th><?php echo Language::trans('current_amount'); ?></th>
                                    <th><?php echo Language::trans('actions'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deleted_goals as $goal): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars(str_replace('[DELETED] ', '', $goal['title'])); ?></td>
                                    <td><?php echo Language::formatCurrency($goal['target_amount']); ?></td>
                                    <td><?php echo Language::formatCurrency($goal['current_amount']); ?></td>
                                    <td>
                                        <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                            <input type="hidden" name="type" value="goal">
                                            <input type="hidden" name="id" value="<?php echo $goal['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-undo me-1"></i><?php echo Language::trans('restore'); ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Deleted Posts -->
            <?php if (!empty($deleted_posts)): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-comments me-2"></i><?php echo Language::trans('posts'); ?> 
                        <span class="badge bg-secondary"><?php echo count($deleted_posts); ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo Language::trans('title'); ?></th>
                                    <th><?php echo Language::trans('type'); ?></th>
                                    <th><?php echo Language::trans('date'); ?></th>
                                    <th><?php echo Language::trans('actions'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deleted_posts as $post): ?>
                                <tr>
                                    <td><?php 
                                        $display_text = $post['title'] ?? substr($post['content'], 0, 50) . '...';
                                        echo htmlspecialchars(str_replace('[DELETED] ', '', $display_text)); 
                                    ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $post['type'] === 'goal' ? 'success' : ($post['type'] === 'tip' ? 'info' : 'warning'); ?>">
                                            <?php echo Language::trans($post['type'] . '_post'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                            <input type="hidden" name="type" value="post">
                                            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-undo me-1"></i><?php echo Language::trans('restore'); ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-trash-restore fa-4x text-muted mb-3"></i>
                    <h4><?php echo Language::trans('no_deleted_items'); ?></h4>
                    <p class="text-muted"><?php echo Language::trans('trash_message'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
