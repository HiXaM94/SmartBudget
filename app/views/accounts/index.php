<?php
// Set page variables
$page_title = Language::trans('my_accounts');
$page_heading = Language::trans('my_accounts');

// Top bar actions
ob_start();
?>
<a href="index.php?page=accounts&action=create" class="btn-primary-modern">
    <i class="fas fa-plus"></i>
    <span><?php echo Language::trans('new_account'); ?></span>
</a>
<?php
$topbar_actions = ob_get_clean();

// Page content
ob_start();
?>

<!-- Summary Banner -->
<div class="summary-banner">
    <div class="summary-banner-content">
        <div class="summary-banner-text">
            <h2><?php echo Language::formatCurrency($total_balance); ?></h2>
            <p><?php echo Language::trans('total_balance'); ?> - <?php echo Language::trans('consolidated_balance'); ?></p>
        </div>
        <div class="summary-banner-icon">
            <i class="fas fa-chart-line"></i>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<?php if (!empty($accounts)): ?>
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('number_of_accounts'); ?></div>
                <div class="stat-card-value"><?php echo count($accounts); ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('checking_accounts'); ?></div>
                <div class="stat-card-value">
                    <?php echo count(array_filter($accounts, function($acc) { return $acc['type'] === 'courant'; })); ?>
                </div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-money-check-alt"></i>
            </div>
        </div>
    </div>

    <div class="stat-card green">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('savings_accounts'); ?></div>
                <div class="stat-card-value">
                    <?php echo count(array_filter($accounts, function($acc) { return $acc['type'] === 'epargne'; })); ?>
                </div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-piggy-bank"></i>
            </div>
        </div>
    </div>

    <div class="stat-card yellow">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('investment_accounts'); ?></div>
                <div class="stat-card-value">
                    <?php echo count(array_filter($accounts, function($acc) { return $acc['type'] === 'investissement'; })); ?>
                </div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Accounts Grid -->
<?php if (!empty($accounts)): ?>
    <div class="panels-grid">
        <?php foreach ($accounts as $account): ?>
        <div class="account-card <?php echo $account['type']; ?>">
            <div class="account-card-header">
                <div>
                    <h3 class="account-card-title"><?php echo htmlspecialchars($account['name']); ?></h3>
                    <span class="account-card-type" style="background: currentColor; color: white;">
                        <?php echo Language::trans('account_type_' . $account['type']); ?>
                    </span>
                </div>
                <div class="account-card-icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
            
            <div class="account-card-balance <?php echo $account['balance'] >= 0 ? 'positive' : 'negative'; ?>">
                <?php echo Language::formatCurrency($account['balance']); ?>
            </div>
            
            <p style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 1rem;">
                <i class="fas fa-calendar"></i>
                <?php echo Language::trans('created_on'); ?> <?php echo date('d/m/Y', strtotime($account['created_at'])); ?>
            </p>
            
            <div class="account-card-footer">
                <a href="index.php?page=transactions&account_id=<?php echo $account['id']; ?>" 
                   class="account-card-btn primary">
                    <i class="fas fa-list"></i> <?php echo Language::trans('view_transactions'); ?>
                </a>
                <a href="index.php?page=accounts&action=edit&id=<?php echo $account['id']; ?>" 
                   class="account-card-btn">
                    <i class="fas fa-edit"></i> <?php echo Language::trans('edit'); ?>
                </a>
                <button type="button" class="account-card-btn danger" 
                        onclick="deleteAccount(<?php echo $account['id']; ?>, '<?php echo htmlspecialchars($account['name']); ?>')">
                    <i class="fas fa-trash"></i> <?php echo Language::trans('delete'); ?>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state" style="padding: 4rem 2rem;">
        <div class="empty-state-icon">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="empty-state-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">
            <?php echo Language::trans('no_accounts_created'); ?>
        </div>
        <p style="color: var(--gray-600); margin-bottom: 2rem;">
            <?php echo Language::trans('create_first_account_message'); ?>
        </p>
        <a href="index.php?page=accounts&action=create" class="empty-state-btn" style="font-size: 1.125rem; padding: 1rem 2rem;">
            <i class="fas fa-plus"></i>
            <span><?php echo Language::trans('create_first_account'); ?></span>
        </a>
    </div>
<?php endif; ?>

<!-- Delete Form (hidden) -->
<form id="deleteForm" method="POST" action="index.php?page=accounts&action=delete" style="display: none;">
    <input type="hidden" name="id" id="deleteId">
</form>

<?php
$page_content = ob_get_clean();

// Extra scripts
ob_start();
?>
<script>
function deleteAccount(id, name) {
    if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + name + '?')) {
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
