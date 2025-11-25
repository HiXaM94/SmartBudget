<?php
// Set page variables
$page_title = Language::trans('edit_account');
$page_heading = Language::trans('edit_account');

// Page content
ob_start();
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-edit text-blue"></i>
                <?php echo Language::trans('edit_account'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <form method="POST">
                <!-- Account Name -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('account_name'); ?> *</label>
                    <input type="text" class="filter-input" id="name" name="name" required 
                           value="<?php echo htmlspecialchars($account['name']); ?>"
                           placeholder="<?php echo Language::trans('account_name_placeholder'); ?>">
                </div>

                <!-- Account Type -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('account_type'); ?> *</label>
                    <select class="filter-select" id="type" name="type" required>
                        <option value=""><?php echo Language::trans('select_type'); ?></option>
                        <option value="courant" <?php echo $account['type'] === 'courant' ? 'selected' : ''; ?>>
                            <?php echo Language::trans('account_type_courant'); ?>
                        </option>
                        <option value="epargne" <?php echo $account['type'] === 'epargne' ? 'selected' : ''; ?>>
                            <?php echo Language::trans('account_type_epargne'); ?>
                        </option>
                        <option value="investissement" <?php echo $account['type'] === 'investissement' ? 'selected' : ''; ?>>
                            <?php echo Language::trans('account_type_investissement'); ?>
                        </option>
                    </select>
                </div>

                <!-- Balance (Read-only) -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('balance'); ?></label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" class="filter-input" 
                               value="<?php echo Language::formatCurrency($account['balance']); ?>" 
                               disabled style="flex: 1; background: var(--gray-100);">
                        <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">
                            <?php echo Language::trans('currency_symbol'); ?>
                        </span>
                    </div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                        Le solde ne peut pas être modifié directement. Utilisez les transactions pour le modifier.
                    </p>
                </div>

                <!-- Account Color -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('account_color'); ?></label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input type="color" class="filter-input" id="color" name="color" 
                               value="<?php echo $account['color']; ?>" 
                               title="<?php echo Language::trans('choose_color'); ?>"
                               style="width: 80px; height: 45px; padding: 0.25rem;">
                        <span style="flex: 1; padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
                            <?php echo Language::trans('display_color'); ?>
                        </span>
                    </div>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=accounts" class="btn-secondary-modern">
                        <i class="fas fa-arrow-left"></i>
                        <span><?php echo Language::trans('back_to_accounts'); ?></span>
                    </a>
                    <button type="submit" class="btn-primary-modern">
                        <i class="fas fa-save"></i>
                        <span><?php echo Language::trans('save'); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Account Info -->
    <div class="panel" style="margin-top: 1.5rem;">
        <div class="panel-header">
            <h3 class="panel-title">
                <i class="fas fa-info-circle text-blue"></i>
                Informations du compte
            </h3>
        </div>
        <div class="panel-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Date de création</p>
                    <p style="font-weight: 600; margin: 0;">
                        <?php echo date('d/m/Y', strtotime($account['created_at'])); ?>
                    </p>
                </div>
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Solde actuel</p>
                    <p style="font-weight: 600; margin: 0; color: <?php echo $account['balance'] >= 0 ? 'var(--success-green)' : 'var(--danger-red)'; ?>;">
                        <?php echo Language::formatCurrency($account['balance']); ?>
                    </p>
                </div>
                <div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">Type de compte</p>
                    <p style="font-weight: 600; margin: 0;">
                        <?php echo Language::trans('account_type_' . $account['type']); ?>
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
