<?php
// Set page variables
$page_title = Language::trans('transactions');
$page_heading = Language::trans('transactions');

// Top bar actions
ob_start();
?>
<a href="index.php?page=transactions&action=create" class="btn-primary-modern">
    <i class="fas fa-plus"></i>
    <span><?php echo Language::trans('new_transaction'); ?></span>
</a>
<?php
$topbar_actions = ob_get_clean();

// Page content
ob_start();
?>

<!-- Filters -->
<div class="filter-card">
    <form method="GET" class="filter-grid">
        <input type="hidden" name="page" value="transactions">
        
        <div class="filter-group">
            <label class="filter-label"><?php echo Language::trans('type'); ?></label>
            <select name="type" class="filter-select">
                <option value=""><?php echo Language::trans('all'); ?></option>
                <option value="income" <?php echo (isset($_GET['type']) && $_GET['type'] === 'income') ? 'selected' : ''; ?>>
                    <?php echo Language::trans('income'); ?>
                </option>
                <option value="expense" <?php echo (isset($_GET['type']) && $_GET['type'] === 'expense') ? 'selected' : ''; ?>>
                    <?php echo Language::trans('expense'); ?>
                </option>
            </select>
        </div>
        
        <div class="filter-group">
            <label class="filter-label"><?php echo Language::trans('month'); ?></label>
            <select name="month" class="filter-select">
                <option value=""><?php echo Language::trans('all_months'); ?></option>
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo $m; ?>" <?php echo (isset($_GET['month']) && $_GET['month'] == $m) ? 'selected' : ''; ?>>
                        <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label class="filter-label"><?php echo Language::trans('year'); ?></label>
            <select name="year" class="filter-select">
                <option value=""><?php echo Language::trans('all_years'); ?></option>
                <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                    <option value="<?php echo $y; ?>" <?php echo (isset($_GET['year']) && $_GET['year'] == $y) ? 'selected' : ''; ?>>
                        <?php echo $y; ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label class="filter-label">&nbsp;</label>
            <button type="submit" class="filter-btn">
                <i class="fas fa-filter"></i> <?php echo Language::trans('filter'); ?>
            </button>
        </div>
    </form>
</div>

<!-- Transactions List -->
<div class="transaction-table-wrapper">
    <?php if (!empty($transactions)): ?>
        <table class="transaction-table">
            <thead>
                <tr>
                    <th><?php echo Language::trans('date'); ?></th>
                    <th><?php echo Language::trans('description'); ?></th>
                    <th><?php echo Language::trans('category'); ?></th>
                    <th><?php echo Language::trans('account'); ?></th>
                    <th style="text-align: right;"><?php echo Language::trans('amount'); ?></th>
                    <th style="text-align: center;"><?php echo Language::trans('actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $transaction): ?>
                <tr>
                    <td>
                        <i class="fas fa-calendar" style="color: var(--gray-400); margin-right: 0.5rem;"></i>
                        <?php echo date('d/m/Y', strtotime($transaction['transaction_date'])); ?>
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($transaction['description']); ?></strong>
                    </td>
                    <td>
                        <span class="transaction-badge <?php echo $transaction['type']; ?>">
                            <?php echo $transaction['category_name'] ?? Language::trans('uncategorized'); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($transaction['account_name']); ?></td>
                    <td style="text-align: right;">
                        <span class="transaction-amount <?php echo $transaction['type']; ?>">
                            <?php echo $transaction['type'] === 'income' ? '+' : '-'; ?>
                            <?php echo Language::formatCurrency($transaction['amount']); ?>
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 0.5rem;">
                            <a href="index.php?page=transactions&action=edit&id=<?php echo $transaction['id']; ?>" 
                               class="account-card-btn" 
                               style="padding: 0.5rem 0.75rem; flex: none;"
                               title="<?php echo Language::trans('edit'); ?>">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" 
                                    class="account-card-btn danger" 
                                    style="padding: 0.5rem 0.75rem; flex: none;"
                                    onclick="deleteTransaction(<?php echo $transaction['id']; ?>, '<?php echo htmlspecialchars($transaction['description']); ?>')"
                                    title="<?php echo Language::trans('delete'); ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state" style="padding: 4rem 2rem;">
            <div class="empty-state-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div class="empty-state-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">
                <?php echo Language::trans('no_transactions'); ?>
            </div>
            <p style="color: var(--gray-600); margin-bottom: 2rem;">
                <?php echo Language::trans('no_transactions_message'); ?>
            </p>
            <a href="index.php?page=transactions&action=create" class="empty-state-btn" style="font-size: 1.125rem; padding: 1rem 2rem;">
                <i class="fas fa-plus"></i>
                <span><?php echo Language::trans('add_first_transaction'); ?></span>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Delete Form (hidden) -->
<form id="deleteForm" method="POST" action="index.php?page=transactions&action=delete" style="display: none;">
    <input type="hidden" name="id" id="deleteId">
</form>

<?php
$page_content = ob_get_clean();

// Extra scripts
ob_start();
?>
<script>
function deleteTransaction(id, description) {
    if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + description + '?')) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}
</script>
<?php
$extra_scripts = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
