<?php
// Set page variables
$page_title = Language::trans('new_goal');
$page_heading = Language::trans('new_goal');

// Page content
ob_start();
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-bullseye text-yellow"></i>
                <?php echo Language::trans('new_goal'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <?php if (isset($error)): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger-red); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <p style="margin: 0; color: var(--danger-red);"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST">
                <!-- Goal Title -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('goal_title'); ?> *</label>
                    <input type="text" class="filter-input" id="title" name="title" required 
                           placeholder="<?php echo Language::trans('goal_title_placeholder'); ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Target Amount -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('target_amount'); ?> *</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="number" step="0.01" class="filter-input" id="target_amount" 
                                   name="target_amount" required placeholder="5000" style="flex: 1;">
                            <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">
                                <?php echo Language::trans('currency_symbol'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Current Amount -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('current_amount'); ?></label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="number" step="0.01" class="filter-input" id="current_amount" 
                                   name="current_amount" value="0" placeholder="0" style="flex: 1;">
                            <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">
                                <?php echo Language::trans('currency_symbol'); ?>
                            </span>
                        </div>
                        <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                            <?php echo Language::trans('current_amount_help'); ?>
                        </p>
                    </div>
                </div>

                <!-- Deadline -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('deadline_date'); ?></label>
                    <input type="date" class="filter-input" id="deadline" name="deadline" min="<?php echo date('Y-m-d'); ?>">
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                        <?php echo Language::trans('deadline_help'); ?>
                    </p>
                </div>

                <!-- Color -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('goal_color'); ?></label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input type="color" class="filter-input" id="color" name="color" 
                               value="#10b981" title="<?php echo Language::trans('choose_goal_color'); ?>"
                               style="width: 80px; height: 45px; padding: 0.25rem;">
                        <span style="flex: 1; padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
                            <?php echo Language::trans('display_color'); ?>
                        </span>
                    </div>
                </div>

                <!-- Preview -->
                <div style="background: var(--gray-50); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: var(--gray-700);">
                        <i class="fas fa-eye"></i> <?php echo Language::trans('goal_preview'); ?>
                    </h4>
                    <div id="goalPreview">
                        <h5 id="previewTitle" style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.75rem;">
                            <?php echo Language::trans('goal_title'); ?>
                        </h5>
                        <div class="goal-progress">
                            <div class="goal-progress-bar">
                                <div class="goal-progress-fill" id="previewProgress" style="width: 0%;"></div>
                            </div>
                            <div class="goal-progress-text">
                                <span id="previewAmount">0 <?php echo Language::trans('currency_symbol'); ?> / 0 <?php echo Language::trans('currency_symbol'); ?></span>
                                <span id="previewPercent">0%</span>
                            </div>
                        </div>
                        <small id="previewDeadline" style="color: var(--gray-600);"><?php echo Language::trans('no_deadline'); ?></small>
                    </div>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=goals" class="btn-secondary-modern">
                        <i class="fas fa-arrow-left"></i>
                        <span><?php echo Language::trans('back_to_goals'); ?></span>
                    </a>
                    <button type="submit" class="btn-primary-modern">
                        <i class="fas fa-save"></i>
                        <span><?php echo Language::trans('create_goal'); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Goal Ideas -->
    <div class="panel" style="margin-top: 1.5rem;">
        <div class="panel-header">
            <h3 class="panel-title">
                <i class="fas fa-lightbulb text-yellow"></i>
                <?php echo Language::trans('goal_ideas'); ?>
            </h3>
        </div>
        <div class="panel-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <div style="text-align: center; padding: 1rem;">
                    <i class="fas fa-plane" style="font-size: 2rem; color: var(--primary-blue); margin-bottom: 0.75rem;"></i>
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;"><?php echo Language::trans('travel'); ?></h4>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;"><?php echo Language::trans('travel_desc'); ?></p>
                </div>
                <div style="text-align: center; padding: 1rem;">
                    <i class="fas fa-home" style="font-size: 2rem; color: var(--success-green); margin-bottom: 0.75rem;"></i>
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;"><?php echo Language::trans('down_payment'); ?></h4>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;"><?php echo Language::trans('down_payment_desc'); ?></p>
                </div>
                <div style="text-align: center; padding: 1rem;">
                    <i class="fas fa-car" style="font-size: 2rem; color: var(--warning-yellow); margin-bottom: 0.75rem;"></i>
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;"><?php echo Language::trans('new_vehicle'); ?></h4>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;"><?php echo Language::trans('new_vehicle_desc'); ?></p>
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
    const titleInput = document.getElementById('title');
    const targetAmountInput = document.getElementById('target_amount');
    const currentAmountInput = document.getElementById('current_amount');
    const deadlineInput = document.getElementById('deadline');
    const colorInput = document.getElementById('color');
    
    const previewTitle = document.getElementById('previewTitle');
    const previewAmount = document.getElementById('previewAmount');
    const previewPercent = document.getElementById('previewPercent');
    const previewProgress = document.getElementById('previewProgress');
    const previewDeadline = document.getElementById('previewDeadline');
    
    const currencySymbol = '<?php echo Language::trans('currency_symbol'); ?>';
    const noDeadlineText = '<?php echo Language::trans('no_deadline'); ?>';
    const deadlineText = '<?php echo Language::trans('deadline'); ?>';
    
    function updatePreview() {
        // Update title
        previewTitle.textContent = titleInput.value || '<?php echo Language::trans('goal_title'); ?>';
        
        // Update amounts and progress
        const target = parseFloat(targetAmountInput.value) || 0;
        const current = parseFloat(currentAmountInput.value) || 0;
        const progress = target > 0 ? (current / target) * 100 : 0;
        
        previewAmount.textContent = `${current.toLocaleString()} ${currencySymbol} / ${target.toLocaleString()} ${currencySymbol}`;
        previewPercent.textContent = `${progress.toFixed(1)}%`;
        previewProgress.style.width = `${Math.min(progress, 100)}%`;
        
        // Update deadline
        if (deadlineInput.value) {
            const deadline = new Date(deadlineInput.value);
            previewDeadline.textContent = `${deadlineText}: ${deadline.toLocaleDateString()}`;
        } else {
            previewDeadline.textContent = noDeadlineText;
        }
        
        // Update color
        previewProgress.style.background = `linear-gradient(90deg, ${colorInput.value}, ${colorInput.value}dd)`;
    }
    
    // Add event listeners
    [titleInput, targetAmountInput, currentAmountInput, deadlineInput, colorInput].forEach(input => {
        input.addEventListener('input', updatePreview);
    });
    
    // Initial preview
    updatePreview();
});
</script>
<?php
$extra_scripts = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
