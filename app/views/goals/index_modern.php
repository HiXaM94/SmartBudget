<?php
// Set page variables
$page_title = Language::trans('goals');
$page_heading = Language::trans('goals');

// Top bar actions
ob_start();
?>
<a href="index.php?page=goals&action=create" class="btn-primary-modern">
    <i class="fas fa-plus"></i>
    <span><?php echo Language::trans('new_goal'); ?></span>
</a>
<?php
$topbar_actions = ob_get_clean();

// Page content
ob_start();
?>

<!-- Goals Statistics -->
<?php if (!empty($goals)): ?>
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('total_goals'); ?></div>
                <div class="stat-card-value"><?php echo count($goals); ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-bullseye"></i>
            </div>
        </div>
    </div>

    <div class="stat-card green">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('completed_goals'); ?></div>
                <div class="stat-card-value">
                    <?php echo count(array_filter($goals, function($g){ 
                        return $g['target_amount'] > 0 && ($g['current_amount'] / $g['target_amount']) * 100 >= 100; 
                    })); ?>
                </div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="stat-card yellow">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('in_progress'); ?></div>
                <div class="stat-card-value">
                    <?php echo count(array_filter($goals, function($g){ 
                        return $g['target_amount'] > 0 && ($g['current_amount'] / $g['target_amount']) * 100 < 100; 
                    })); ?>
                </div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-spinner"></i>
            </div>
        </div>
    </div>

    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Total Économisé</div>
                <div class="stat-card-value" style="font-size: 1.5rem;">
                    <?php 
                    $totalSaved = array_sum(array_column($goals, 'current_amount'));
                    echo Language::formatCurrency($totalSaved); 
                    ?>
                </div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-coins"></i>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Goals Grid -->
<?php if (!empty($goals)): ?>
    <div class="panels-grid">
        <?php foreach ($goals as $goal): ?>
            <?php
                $progress = $goal['target_amount'] > 0 ? ($goal['current_amount'] / $goal['target_amount']) * 100 : 0;
                $isCompleted = $progress >= 100;
            ?>
            <div class="goal-card">
                <div class="goal-card-header">
                    <h3 class="goal-card-title"><?php echo htmlspecialchars($goal['title']); ?></h3>
                    <?php if ($isCompleted): ?>
                        <span class="goal-card-status completed">
                            <i class="fas fa-check"></i> <?php echo Language::trans('completed'); ?>
                        </span>
                    <?php else: ?>
                        <span class="goal-card-status active">
                            <i class="fas fa-clock"></i> <?php echo Language::trans('in_progress'); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="goal-progress">
                    <div class="goal-progress-bar">
                        <div class="goal-progress-fill" style="width: <?php echo min($progress, 100); ?>%;"></div>
                    </div>
                    <div class="goal-progress-text">
                        <span><strong><?php echo Language::formatCurrency($goal['current_amount']); ?></strong></span>
                        <span><?php echo number_format($progress, 1); ?>%</span>
                        <span><strong><?php echo Language::formatCurrency($goal['target_amount']); ?></strong></span>
                    </div>
                </div>

                <?php if (!empty($goal['deadline'])): ?>
                    <p style="color: var(--gray-600); font-size: 0.875rem; margin: 1rem 0;">
                        <i class="fas fa-calendar"></i>
                        <?php echo Language::trans('deadline'); ?>: <?php echo date('d/m/Y', strtotime($goal['deadline'])); ?>
                    </p>
                <?php endif; ?>

                <div class="account-card-footer">
                    <a href="index.php?page=goals&action=addProgress&id=<?php echo $goal['id']; ?>" 
                       class="account-card-btn primary">
                        <i class="fas fa-plus"></i> <?php echo Language::trans('add_progress'); ?>
                    </a>
                    <a href="index.php?page=goals&action=edit&id=<?php echo $goal['id']; ?>" 
                       class="account-card-btn">
                        <i class="fas fa-edit"></i> <?php echo Language::trans('edit'); ?>
                    </a>
                    <button type="button" class="account-card-btn danger" 
                            onclick="deleteGoal(<?php echo $goal['id']; ?>, '<?php echo htmlspecialchars($goal['title']); ?>')">
                        <i class="fas fa-trash"></i> <?php echo Language::trans('delete'); ?>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state" style="padding: 4rem 2rem;">
        <div class="empty-state-icon">
            <i class="fas fa-bullseye"></i>
        </div>
        <div class="empty-state-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">
            <?php echo Language::trans('no_goals_created'); ?>
        </div>
        <p style="color: var(--gray-600); margin-bottom: 2rem;">
            <?php echo Language::trans('create_first_goal_message'); ?>
        </p>
        <a href="index.php?page=goals&action=create" class="empty-state-btn" style="font-size: 1.125rem; padding: 1rem 2rem;">
            <i class="fas fa-plus"></i>
            <span><?php echo Language::trans('create_first_goal'); ?></span>
        </a>
    </div>
<?php endif; ?>

<!-- Delete Form (hidden) -->
<form id="deleteForm" method="POST" action="index.php?page=goals&action=delete" style="display: none;">
    <input type="hidden" name="id" id="deleteId">
</form>

<?php
$page_content = ob_get_clean();

// Extra scripts
ob_start();
?>
<script>
function deleteGoal(id, title) {
    if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + title + '?')) {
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
