<?php
// Set page variables
$page_title = Language::trans('edit') . ' ' . Language::trans('goal');
$page_heading = Language::trans('edit') . ' ' . Language::trans('goal');

// Page content
ob_start();
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-edit text-yellow"></i>
                <?php echo Language::trans('edit'); ?> <?php echo Language::trans('goal'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <?php if (isset($error) && $error): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger-red); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <p style="margin: 0; color: var(--danger-red);"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST">
                <!-- Goal Title -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('goal_title'); ?> *</label>
                    <input type="text" class="filter-input" id="title" name="title" required 
                           value="<?php echo htmlspecialchars($goal['title']); ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <!-- Target Amount -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('target_amount'); ?> *</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="number" step="0.01" class="filter-input" id="target_amount" 
                                   name="target_amount" required value="<?php echo $goal['target_amount']; ?>" style="flex: 1;">
                            <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">
                                <?php echo Language::trans('currency_symbol'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Current Amount (Read-only) -->
                    <div class="filter-group">
                        <label class="filter-label"><?php echo Language::trans('current_amount'); ?></label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="number" step="0.01" class="filter-input" 
                                   value="<?php echo $goal['current_amount']; ?>" readonly style="flex: 1; background: var(--gray-100);">
                            <span style="padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md); font-weight: 600;">
                                <?php echo Language::trans('currency_symbol'); ?>
                            </span>
                        </div>
                        <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                            Utilisez "Ajouter un progrès" pour modifier ce montant
                        </p>
                    </div>
                </div>

                <!-- Deadline -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('deadline_date'); ?></label>
                    <input type="date" class="filter-input" id="deadline" name="deadline" 
                           value="<?php echo $goal['deadline'] ?? ''; ?>" min="<?php echo date('Y-m-d'); ?>">
                </div>

                <!-- Color -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('goal_color'); ?></label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input type="color" class="filter-input" id="color" name="color" 
                               value="<?php echo $goal['color'] ?? '#10b981'; ?>"
                               style="width: 80px; height: 45px; padding: 0.25rem;">
                        <span style="flex: 1; padding: 0.625rem 1rem; background: var(--gray-100); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
                            <?php echo Language::trans('display_color'); ?>
                        </span>
                    </div>
                </div>

                <!-- Current Progress Display -->
                <div style="background: var(--gray-50); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: var(--gray-700);">
                        <i class="fas fa-chart-line"></i> Progrès actuel
                    </h4>
                    <?php
                    $progress = $goal['target_amount'] > 0 ? ($goal['current_amount'] / $goal['target_amount']) * 100 : 0;
                    ?>
                    <div class="goal-progress">
                        <div class="goal-progress-bar">
                            <div class="goal-progress-fill" style="width: <?php echo min($progress, 100); ?>%;"></div>
                        </div>
                        <div class="goal-progress-text">
                            <span><?php echo Language::formatCurrency($goal['current_amount']); ?></span>
                            <span><?php echo number_format($progress, 1); ?>%</span>
                            <span><?php echo Language::formatCurrency($goal['target_amount']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=goals" class="btn-secondary-modern">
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
