<?php
// Set page variables
$page_title = Language::trans('add_progress');
$page_heading = Language::trans('add_progress');

// Page content
ob_start();
?>

<div style="max-width: 700px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-plus-circle text-green"></i>
                <?php echo Language::trans('add_progress'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <!-- Goal Info -->
            <div style="background: linear-gradient(135deg, var(--success-green), var(--success-green-dark)); color: white; border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.75rem;">
                    <?php echo htmlspecialchars($goal['title']); ?>
                </h3>
                <?php
                $progress = $goal['target_amount'] > 0 ? ($goal['current_amount'] / $goal['target_amount']) * 100 : 0;
                ?>
                <div style="background: rgba(255,255,255,0.2); border-radius: var(--radius-md); padding: 0.75rem; margin-bottom: 0.75rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span><?php echo Language::formatCurrency($goal['current_amount']); ?></span>
                        <span><?php echo number_format($progress, 1); ?>%</span>
                        <span><?php echo Language::formatCurrency($goal['target_amount']); ?></span>
                    </div>
                    <div style="background: rgba(255,255,255,0.3); height: 8px; border-radius: 4px; overflow: hidden;">
                        <div style="background: white; height: 100%; width: <?php echo min($progress, 100); ?>%; border-radius: 4px;"></div>
                    </div>
                </div>
                <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;">
                    Reste à économiser: <?php echo Language::formatCurrency($goal['target_amount'] - $goal['current_amount']); ?>
                </p>
            </div>

            <?php if (isset($error)): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger-red); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <p style="margin: 0; color: var(--danger-red);"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST">
                <!-- Amount to Add -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label">Montant à ajouter *</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="number" step="0.01" class="filter-input" id="amount" name="amount" required 
                               placeholder="100.00" min="0.01" style="flex: 1;">
                        <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">
                            <?php echo Language::trans('currency_symbol'); ?>
                        </span>
                    </div>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                        Entrez le montant que vous souhaitez ajouter à votre objectif
                    </p>
                </div>

                <!-- Date -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label">Date *</label>
                    <input type="date" class="filter-input" id="date" name="date" required value="<?php echo date('Y-m-d'); ?>">
                </div>

                <!-- Note (Optional) -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label">Note (optionnel)</label>
                    <textarea class="filter-input" id="note" name="note" rows="3" 
                              placeholder="Ajoutez une note sur ce progrès..." style="resize: vertical;"></textarea>
                </div>

                <!-- Preview -->
                <div style="background: var(--gray-50); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.75rem; color: var(--gray-700);">
                        <i class="fas fa-eye"></i> Aperçu après ajout
                    </h4>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="margin: 0; font-size: 0.875rem; color: var(--gray-600);">Nouveau montant:</p>
                            <p id="newAmount" style="margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--success-green);">
                                <?php echo Language::formatCurrency($goal['current_amount']); ?>
                            </p>
                        </div>
                        <div style="text-align: right;">
                            <p style="margin: 0; font-size: 0.875rem; color: var(--gray-600);">Nouveau progrès:</p>
                            <p id="newProgress" style="margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--success-green);">
                                <?php echo number_format($progress, 1); ?>%
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=goals" class="btn-secondary-modern">
                        <i class="fas fa-arrow-left"></i>
                        <span>Retour</span>
                    </a>
                    <button type="submit" class="btn-primary-modern">
                        <i class="fas fa-check"></i>
                        <span>Ajouter le progrès</span>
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
    const amountInput = document.getElementById('amount');
    const newAmountDisplay = document.getElementById('newAmount');
    const newProgressDisplay = document.getElementById('newProgress');
    
    const currentAmount = <?php echo $goal['current_amount']; ?>;
    const targetAmount = <?php echo $goal['target_amount']; ?>;
    const currencySymbol = '<?php echo Language::trans('currency_symbol'); ?>';
    
    function updatePreview() {
        const addedAmount = parseFloat(amountInput.value) || 0;
        const newTotal = currentAmount + addedAmount;
        const newProgress = targetAmount > 0 ? (newTotal / targetAmount) * 100 : 0;
        
        newAmountDisplay.textContent = newTotal.toLocaleString() + ' ' + currencySymbol;
        newProgressDisplay.textContent = newProgress.toFixed(1) + '%';
        
        // Change color if goal is reached
        if (newProgress >= 100) {
            newAmountDisplay.style.color = 'var(--primary-blue)';
            newProgressDisplay.style.color = 'var(--primary-blue)';
        } else {
            newAmountDisplay.style.color = 'var(--success-green)';
            newProgressDisplay.style.color = 'var(--success-green)';
        }
    }
    
    amountInput.addEventListener('input', updatePreview);
});
</script>
<?php
$extra_scripts = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
