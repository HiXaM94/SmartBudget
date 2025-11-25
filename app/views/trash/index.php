<?php
// Set page variables
$page_title = Language::trans('trash');
$page_heading = Language::trans('trash');

// Calculate total items
$total_items = count($deleted_accounts) + count($deleted_transactions) + count($deleted_goals) + count($deleted_posts);

// Page content
ob_start();
?>

<!-- Statistics -->
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card red">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Total Éléments</div>
                <div class="stat-card-value"><?php echo $total_items; ?></div>
                <div class="stat-card-footer">Dans la corbeille</div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-trash-restore"></i>
            </div>
        </div>
    </div>

    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('accounts'); ?></div>
                <div class="stat-card-value"><?php echo count($deleted_accounts); ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

    <div class="stat-card green">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('transactions'); ?></div>
                <div class="stat-card-value"><?php echo count($deleted_transactions); ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
        </div>
    </div>

    <div class="stat-card yellow">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('goals'); ?> & <?php echo Language::trans('posts'); ?></div>
                <div class="stat-card-value"><?php echo count($deleted_goals) + count($deleted_posts); ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-bullseye"></i>
            </div>
        </div>
    </div>
</div>

<?php if ($total_items > 0): ?>
    <!-- Info Message -->
    <div style="background: rgba(37, 99, 235, 0.1); border-left: 4px solid var(--primary-blue); padding: 1rem 1.5rem; border-radius: var(--radius-md); margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <i class="fas fa-info-circle" style="color: var(--primary-blue); font-size: 1.5rem;"></i>
            <p style="margin: 0; color: var(--gray-700);"><?php echo Language::trans('trash_message'); ?></p>
        </div>
    </div>

    <!-- Deleted Accounts -->
    <?php if (!empty($deleted_accounts)): ?>
    <div class="panel" style="margin-bottom: 1.5rem;">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-wallet text-blue"></i>
                <?php echo Language::trans('accounts'); ?>
                <span class="transaction-badge expense" style="margin-left: 0.5rem;"><?php echo count($deleted_accounts); ?></span>
            </h2>
        </div>
        <div class="panel-body" style="padding: 0;">
            <div class="transaction-table-wrapper" style="box-shadow: none;">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th><?php echo Language::trans('account_name'); ?></th>
                            <th><?php echo Language::trans('type'); ?></th>
                            <th style="text-align: right;"><?php echo Language::trans('balance'); ?></th>
                            <th style="text-align: center;"><?php echo Language::trans('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deleted_accounts as $account): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($account['name']); ?></strong></td>
                            <td>
                                <span class="transaction-badge <?php echo $account['type'] === 'courant' ? 'income' : ($account['type'] === 'epargne' ? 'income' : 'expense'); ?>">
                                    <?php echo Language::trans('account_type_' . $account['type']); ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <strong><?php echo Language::formatCurrency($account['balance']); ?></strong>
                            </td>
                            <td style="text-align: center;">
                                <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                    <input type="hidden" name="type" value="account">
                                    <input type="hidden" name="id" value="<?php echo $account['id']; ?>">
                                    <button type="submit" class="account-card-btn primary" style="padding: 0.5rem 1rem; flex: none;">
                                        <i class="fas fa-undo"></i> <?php echo Language::trans('restore'); ?>
                                    </button>
                                </form>
                                <form method="POST" action="index.php?page=trash&action=delete" style="display: inline; margin-left: 0.5rem;" onsubmit="return confirm('<?php echo Language::trans('confirm_delete'); ?>');">
                                    <input type="hidden" name="type" value="account">
                                    <input type="hidden" name="id" value="<?php echo $account['id']; ?>">
                                    <button type="submit" class="account-card-btn danger" style="padding: 0.5rem 1rem; flex: none; background-color: #ef4444; color: white;">
                                        <i class="fas fa-trash"></i>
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
    <div class="panel" style="margin-bottom: 1.5rem;">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-exchange-alt text-green"></i>
                <?php echo Language::trans('transactions'); ?>
                <span class="transaction-badge expense" style="margin-left: 0.5rem;"><?php echo count($deleted_transactions); ?></span>
            </h2>
        </div>
        <div class="panel-body" style="padding: 0;">
            <div class="transaction-table-wrapper" style="box-shadow: none;">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th><?php echo Language::trans('date'); ?></th>
                            <th><?php echo Language::trans('description'); ?></th>
                            <th><?php echo Language::trans('account'); ?></th>
                            <th style="text-align: right;"><?php echo Language::trans('amount'); ?></th>
                            <th style="text-align: center;"><?php echo Language::trans('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deleted_transactions as $transaction): ?>
                        <tr>
                            <td>
                                <i class="fas fa-calendar" style="color: var(--gray-400); margin-right: 0.5rem;"></i>
                                <?php echo date('d/m/Y', strtotime($transaction['transaction_date'])); ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars(str_replace('[DELETED] ', '', $transaction['description'])); ?></strong></td>
                            <td><?php echo htmlspecialchars($transaction['account_name']); ?></td>
                            <td style="text-align: right;">
                                <span class="transaction-amount <?php echo $transaction['type']; ?>">
                                    <?php echo $transaction['type'] === 'income' ? '+' : '-'; ?>
                                    <?php echo Language::formatCurrency($transaction['amount']); ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                    <input type="hidden" name="type" value="transaction">
                                    <input type="hidden" name="id" value="<?php echo $transaction['id']; ?>">
                                    <button type="submit" class="account-card-btn primary" style="padding: 0.5rem 1rem; flex: none;">
                                        <i class="fas fa-undo"></i> <?php echo Language::trans('restore'); ?>
                                    </button>
                                </form>
                                <form method="POST" action="index.php?page=trash&action=delete" style="display: inline; margin-left: 0.5rem;" onsubmit="return confirm('<?php echo Language::trans('confirm_delete'); ?>');">
                                    <input type="hidden" name="type" value="transaction">
                                    <input type="hidden" name="id" value="<?php echo $transaction['id']; ?>">
                                    <button type="submit" class="account-card-btn danger" style="padding: 0.5rem 1rem; flex: none; background-color: #ef4444; color: white;">
                                        <i class="fas fa-trash"></i>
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
    <div class="panel" style="margin-bottom: 1.5rem;">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-bullseye text-yellow"></i>
                <?php echo Language::trans('goals'); ?>
                <span class="transaction-badge expense" style="margin-left: 0.5rem;"><?php echo count($deleted_goals); ?></span>
            </h2>
        </div>
        <div class="panel-body" style="padding: 0;">
            <div class="transaction-table-wrapper" style="box-shadow: none;">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th><?php echo Language::trans('goal_title'); ?></th>
                            <th style="text-align: right;"><?php echo Language::trans('target_amount'); ?></th>
                            <th style="text-align: right;"><?php echo Language::trans('current_amount'); ?></th>
                            <th style="text-align: center;"><?php echo Language::trans('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deleted_goals as $goal): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars(str_replace('[DELETED] ', '', $goal['title'])); ?></strong></td>
                            <td style="text-align: right;"><?php echo Language::formatCurrency($goal['target_amount']); ?></td>
                            <td style="text-align: right;"><?php echo Language::formatCurrency($goal['current_amount']); ?></td>
                            <td style="text-align: center;">
                                <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                    <input type="hidden" name="type" value="goal">
                                    <input type="hidden" name="id" value="<?php echo $goal['id']; ?>">
                                    <button type="submit" class="account-card-btn primary" style="padding: 0.5rem 1rem; flex: none;">
                                        <i class="fas fa-undo"></i> <?php echo Language::trans('restore'); ?>
                                    </button>
                                </form>
                                <form method="POST" action="index.php?page=trash&action=delete" style="display: inline; margin-left: 0.5rem;" onsubmit="return confirm('<?php echo Language::trans('confirm_delete'); ?>');">
                                    <input type="hidden" name="type" value="goal">
                                    <input type="hidden" name="id" value="<?php echo $goal['id']; ?>">
                                    <button type="submit" class="account-card-btn danger" style="padding: 0.5rem 1rem; flex: none; background-color: #ef4444; color: white;">
                                        <i class="fas fa-trash"></i>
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
    <div class="panel" style="margin-bottom: 1.5rem;">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-comments text-blue"></i>
                <?php echo Language::trans('posts'); ?>
                <span class="transaction-badge expense" style="margin-left: 0.5rem;"><?php echo count($deleted_posts); ?></span>
            </h2>
        </div>
        <div class="panel-body" style="padding: 0;">
            <div class="transaction-table-wrapper" style="box-shadow: none;">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th><?php echo Language::trans('title'); ?></th>
                            <th><?php echo Language::trans('type'); ?></th>
                            <th><?php echo Language::trans('date'); ?></th>
                            <th style="text-align: center;"><?php echo Language::trans('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deleted_posts as $post): ?>
                        <tr>
                            <td>
                                <strong><?php 
                                    $display_text = $post['title'] ?? substr($post['content'], 0, 50) . '...';
                                    echo htmlspecialchars(str_replace('[DELETED] ', '', $display_text)); 
                                ?></strong>
                            </td>
                            <td>
                                <span class="transaction-badge <?php echo $post['type'] === 'goal' ? 'income' : ($post['type'] === 'tip' ? 'income' : 'expense'); ?>">
                                    <?php echo Language::trans($post['type'] . '_post'); ?>
                                </span>
                            </td>
                            <td>
                                <i class="fas fa-calendar" style="color: var(--gray-400); margin-right: 0.5rem;"></i>
                                <?php echo date('d/m/Y', strtotime($post['created_at'])); ?>
                            </td>
                            <td style="text-align: center;">
                                <form method="POST" action="index.php?page=trash&action=restore" style="display: inline;">
                                    <input type="hidden" name="type" value="post">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" class="account-card-btn primary" style="padding: 0.5rem 1rem; flex: none;">
                                        <i class="fas fa-undo"></i> <?php echo Language::trans('restore'); ?>
                                    </button>
                                </form>
                                <form method="POST" action="index.php?page=trash&action=delete" style="display: inline; margin-left: 0.5rem;" onsubmit="return confirm('<?php echo Language::trans('confirm_delete'); ?>');">
                                    <input type="hidden" name="type" value="post">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" class="account-card-btn danger" style="padding: 0.5rem 1rem; flex: none; background-color: #ef4444; color: white;">
                                        <i class="fas fa-trash"></i>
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
    <!-- Empty State -->
    <div class="empty-state" style="padding: 4rem 2rem;">
        <div class="empty-state-icon">
            <i class="fas fa-trash-restore"></i>
        </div>
        <div class="empty-state-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">
            <?php echo Language::trans('no_deleted_items'); ?>
        </div>
        <p style="color: var(--gray-600); margin-bottom: 2rem;">
            <?php echo Language::trans('trash_message'); ?>
        </p>
    </div>
<?php endif; ?>

<?php
$page_content = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
