<?php
// Set page variables
$page_title = Language::trans('edit') . ' ' . Language::trans('transaction');
$page_heading = Language::trans('edit') . ' ' . Language::trans('transaction');

// Page content
ob_start();
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-edit text-blue"></i>
                <?php echo Language::trans('edit'); ?> <?php echo Language::trans('transaction'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <?php if (isset($error) && $error): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger-red); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <p style="margin: 0; color: var(--danger-red);"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Type -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('type'); ?> *</label>
                        <select class="filter-select" id="type" name="type" required>
                            <option value=""><?php echo Language::trans('select_type'); ?></option>
                            <option value="income" <?php echo $transaction['type'] === 'income' ? 'selected' : ''; ?>><?php echo Language::trans('income'); ?></option>
                            <option value="expense" <?php echo $transaction['type'] === 'expense' ? 'selected' : ''; ?>><?php echo Language::trans('expense'); ?></option>
                        </select>
                    </div>

                    <!-- Account -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('account'); ?> *</label>
                        <select class="filter-select" id="account_id" name="account_id" required>
                            <option value=""><?php echo Language::trans('select_type'); ?></option>
                            <?php foreach ($accounts as $account): ?>
                                <option value="<?php echo $account['id']; ?>" <?php echo $transaction['account_id'] == $account['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($account['name']); ?> 
                                    (<?php echo Language::formatCurrency($account['balance']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Amount -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('amount'); ?> *</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="number" step="0.01" class="filter-input" id="amount" name="amount" required value="<?php echo $transaction['amount']; ?>" style="flex: 1;">
                            <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;"><?php echo Language::trans('currency_symbol'); ?></span>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('date'); ?> *</label>
                        <input type="date" class="filter-input" id="transaction_date" name="transaction_date" required value="<?php echo $transaction['transaction_date']; ?>">
                    </div>
                </div>

                <!-- Description -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('description'); ?> *</label>
                    <textarea class="filter-input" id="description" name="description" rows="3" required style="resize: vertical;"><?php echo htmlspecialchars($transaction['description']); ?></textarea>
                </div>

                <!-- Category -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('category'); ?></label>
                    <select class="filter-select" id="category_id" name="category_id">
                        <option value=""><?php echo Language::trans('uncategorized'); ?></option>
                        <option value="1" <?php echo $transaction['category_id'] == 1 ? 'selected' : ''; ?>>Salaire</option>
                        <option value="2" <?php echo $transaction['category_id'] == 2 ? 'selected' : ''; ?>>Prime</option>
                        <option value="5" <?php echo $transaction['category_id'] == 5 ? 'selected' : ''; ?>>Alimentation</option>
                        <option value="6" <?php echo $transaction['category_id'] == 6 ? 'selected' : ''; ?>>Logement</option>
                        <option value="7" <?php echo $transaction['category_id'] == 7 ? 'selected' : ''; ?>>Transport</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=transactions" class="btn-secondary-modern">
                        <i class="fas fa-arrow-left"></i>
                        <span><?php echo Language::trans('back'); ?></span>
                    </a>
                    <button type="submit" class="btn-primary-modern">
                        <i class="fas fa-save"></i>
                        <span><?php echo Language::trans('save'); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$page_content = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
