<?php
// Set page variables
$page_title = Language::trans('new_transaction');
$page_heading = Language::trans('new_transaction');

// Page content
ob_start();
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-plus text-blue"></i>
                <?php echo Language::trans('new_transaction'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <?php if (isset($error)): ?>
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
                            <option value="income"><?php echo Language::trans('income'); ?></option>
                            <option value="expense"><?php echo Language::trans('expense'); ?></option>
                        </select>
                    </div>

                    <!-- Account -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('account'); ?> *</label>
                        <select class="filter-select" id="account_id" name="account_id" required>
                            <option value=""><?php echo Language::trans('select_account'); ?></option>
                            <?php foreach ($accounts as $account): ?>
                                <option value="<?php echo $account['id']; ?>">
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
                            <input type="number" step="0.01" class="filter-input" id="amount" name="amount" required placeholder="0.00" style="flex: 1;">
                            <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">DH</span>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('date'); ?> *</label>
                        <input type="date" class="filter-input" id="transaction_date" name="transaction_date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <!-- Description -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('description'); ?> *</label>
                    <textarea class="filter-input" id="description" name="description" rows="3" required placeholder="<?php echo Language::trans('transaction_description_placeholder'); ?>" style="resize: vertical;"></textarea>
                </div>

                <!-- Category -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('category'); ?></label>
                    <select class="filter-select" id="category_id" name="category_id">
                        <option value=""><?php echo Language::trans('uncategorized'); ?></option>
                        <?php
                        // Group categories by type
                        $incomeCategories = array_filter($categories, function($cat) { return $cat['type'] === 'income'; });
                        $expenseCategories = array_filter($categories, function($cat) { return $cat['type'] === 'expense'; });
                        
                        // Category name translation mapping
                        $categoryTranslations = [
                            'Salaire' => 'category_salary',
                            'Prime' => 'category_bonus',
                            'Investissements' => 'category_investments',
                            'Autre revenu' => 'category_other_income',
                            'Alimentation' => 'category_food',
                            'Logement' => 'category_housing',
                            'Transport' => 'category_transport',
                            'Loisirs' => 'category_leisure',
                            'Santé' => 'category_health',
                            'Éducation' => 'category_education',
                            'Autre dépense' => 'category_other_expense'
                        ];
                        ?>
                        <?php if (!empty($incomeCategories)): ?>
                            <optgroup label="<?php echo Language::trans('income'); ?>">
                                <?php foreach ($incomeCategories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php 
                                        $translationKey = $categoryTranslations[$category['name']] ?? null;
                                        echo $translationKey ? Language::trans($translationKey) : htmlspecialchars($category['name']); 
                                        ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endif; ?>
                        <?php if (!empty($expenseCategories)): ?>
                            <optgroup label="<?php echo Language::trans('expense'); ?>">
                                <?php foreach ($expenseCategories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php 
                                        $translationKey = $categoryTranslations[$category['name']] ?? null;
                                        echo $translationKey ? Language::trans($translationKey) : htmlspecialchars($category['name']); 
                                        ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=transactions&lang=<?php echo Language::getCurrentLanguage(); ?>" class="btn-secondary-modern">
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

// Extra scripts
ob_start();
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const amountInput = document.getElementById('amount');
    
    typeSelect.addEventListener('change', function() {
        if (this.value === 'income') {
            amountInput.placeholder = '<?php echo Language::trans("amount_received_placeholder"); ?>';
        } else if (this.value === 'expense') {
            amountInput.placeholder = '<?php echo Language::trans("amount_spent_placeholder"); ?>';
        } else {
            amountInput.placeholder = '0.00';
        }
    });
});
</script>
<?php
$extra_scripts = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
