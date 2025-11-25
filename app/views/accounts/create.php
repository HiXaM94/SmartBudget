<?php
// Set page variables
$page_title = Language::trans('new_account');
$page_heading = Language::trans('new_account');

// Page content
ob_start();
?>

<div style="max-width: 800px; margin: 0 auto;">
    <!-- Form Card -->
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-plus text-blue"></i>
                <?php echo Language::trans('new_account'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <?php if (isset($error)): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger-red); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <p style="margin: 0; color: var(--danger-red);"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST">
                <!-- Account Name -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('account_name'); ?> *</label>
                    <input type="text" class="filter-input" id="name" name="name" required 
                           placeholder="<?php echo Language::trans('account_name_placeholder'); ?>">
                </div>

                <!-- Account Type -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('account_type'); ?> *</label>
                    <select class="filter-select" id="type" name="type" required>
                        <option value=""><?php echo Language::trans('select_type'); ?></option>
                        <option value="courant"><?php echo Language::trans('account_type_courant'); ?></option>
                        <option value="epargne"><?php echo Language::trans('account_type_epargne'); ?></option>
                        <option value="investissement"><?php echo Language::trans('account_type_investissement'); ?></option>
                    </select>
                </div>

                <!-- Initial Balance -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('initial_balance'); ?></label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="number" step="0.01" class="filter-input" id="balance" name="balance" 
                               value="0.00" placeholder="0,00" style="flex: 1;">
                        <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">
                            <?php echo Language::trans('currency_symbol'); ?>
                        </span>
                    </div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                        <?php echo Language::trans('initial_balance_help'); ?>
                    </p>
                </div>

                <!-- Currency -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('currency'); ?></label>
                    <select class="filter-select" id="currency" name="currency">
                        <option value="EUR" selected><?php echo Language::trans('currency_eur'); ?></option>
                        <option value="USD"><?php echo Language::trans('currency_usd'); ?></option>
                        <option value="GBP"><?php echo Language::trans('currency_gbp'); ?></option>
                        <option value="CHF"><?php echo Language::trans('currency_chf'); ?></option>
                    </select>
                </div>

                <!-- Account Color -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('account_color'); ?></label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input type="color" class="filter-input" id="color" name="color" 
                               value="#007bff" title="<?php echo Language::trans('choose_color'); ?>"
                               style="width: 80px; height: 45px; padding: 0.25rem;">
                        <span style="flex: 1; padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
                            <?php echo Language::trans('display_color'); ?>
                        </span>
                    </div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                        <?php echo Language::trans('account_color_help'); ?>
                    </p>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=accounts" class="btn-secondary-modern">
                        <i class="fas fa-arrow-left"></i>
                        <span><?php echo Language::trans('back_to_accounts'); ?></span>
                    </a>
                    <button type="submit" class="btn-primary-modern">
                        <i class="fas fa-save"></i>
                        <span><?php echo Language::trans('create_account'); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Account Types Help -->
    <div class="panel" style="margin-top: 1.5rem;">
        <div class="panel-header">
            <h3 class="panel-title">
                <i class="fas fa-info-circle text-blue"></i>
                <?php echo Language::trans('account_types'); ?>
            </h3>
        </div>
        <div class="panel-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <div>
                    <h4 style="font-size: 1rem; font-weight: 600; color: var(--primary-blue); margin-bottom: 0.5rem;">
                        <i class="fas fa-money-bill-wave"></i>
                        <?php echo Language::trans('account_type_courant'); ?>
                    </h4>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">
                        <?php echo Language::trans('account_type_courant_desc'); ?>
                    </p>
                </div>
                <div>
                    <h4 style="font-size: 1rem; font-weight: 600; color: var(--success-green); margin-bottom: 0.5rem;">
                        <i class="fas fa-piggy-bank"></i>
                        <?php echo Language::trans('account_type_epargne'); ?>
                    </h4>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">
                        <?php echo Language::trans('account_type_epargne_desc'); ?>
                    </p>
                </div>
                <div>
                    <h4 style="font-size: 1rem; font-weight: 600; color: var(--warning-yellow); margin-bottom: 0.5rem;">
                        <i class="fas fa-chart-line"></i>
                        <?php echo Language::trans('account_type_investissement'); ?>
                    </h4>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;">
                        <?php echo Language::trans('account_type_investissement_desc'); ?>
                    </p>
                </div>
            </div>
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
    const colorInput = document.getElementById('color');
    
    // Set default colors based on account type
    const typeColors = {
        'courant': '#2563eb',
        'epargne': '#10b981', 
        'investissement': '#f59e0b'
    };
    
    typeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        if (typeColors[selectedType]) {
            colorInput.value = typeColors[selectedType];
        }
    });
});
</script>
<?php
$extra_scripts = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>