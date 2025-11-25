<?php
// Set page variables
$page_title = Language::trans('edit') . ' ' . Language::trans('post');
$page_heading = Language::trans('edit') . ' ' . Language::trans('post');

// Page content
ob_start();
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-edit text-blue"></i>
                <?php echo Language::trans('edit'); ?> <?php echo Language::trans('post'); ?>
            </h2>
        </div>
        <div class="panel-body"><form method="POST" action="index.php?page=community&action=edit&id=<?php echo $post['id']; ?>"><input type="hidden" name="id" value="<?php echo $post['id']; ?>"><input type="hidden" name="type" value="<?php echo htmlspecialchars($post['type']); ?>">
                    <!-- Post Type (Read-only) -->
                    <div style="margin-bottom: 1.5rem;">
                        <label class="filter-label"><?php echo Language::trans('post_type'); ?></label><?php
    $typeConfig = [
        'goal' => ['icon' => 'bullseye', 'color' => 'var(--success-green)', 'emoji' => '🎯', 'label' => Language::trans('goal_post')],
        'tip' => ['icon' => 'lightbulb', 'color' => 'var(--primary-blue)', 'emoji' => '💡', 'label' => Language::trans('tip_post')],
        'achievement' => ['icon' => 'trophy', 'color' => 'var(--warning-yellow)', 'emoji' => '🎉', 'label' => Language::trans('achievement_post')],
        'question' => ['icon' => 'question', 'color' => '#6f42c1', 'emoji' => '❓', 'label' => Language::trans('question_post')]
    ];
    $currentType = $typeConfig[$post['type']] ?? $typeConfig['tip'];
?>>
                    <div style="padding: 1rem; background: var(--gray-50); border-radius: var(--radius-md); border-left: 4px solid <?php echo $currentType['color']; ?>;">
                        <i class="fas fa-<?php echo $currentType['icon']; ?>" style="color: <?php echo $currentType['color']; ?>; margin-right: 0.5rem;"></i>
                        <strong><?php echo $currentType['emoji'] . ' ' . $currentType['label']; ?></strong>
                        <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0.5rem 0 0 0;">
                            <?php echo Language::trans('post_type_locked'); ?>
                        </p>
                </div>

                <!-- Title -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('title_optional'); ?></label>
                    <input type="text" class="filter-input" id="title" name="title" value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>">
                </div>

                <!-- Content -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('content'); ?> *</label>
                    <textarea class="filter-input" id="content" name="content" rows="6" required style="resize: vertical;"><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>

                <!-- Privacy -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" id="is_public" name="is_public" value="1" 
                               <?php echo ($post['is_public'] ?? 1) ? 'checked' : ''; ?> 
                               style="width: 18px; height: 18px;">
                        <span style="font-weight: 500;"><?php echo Language::trans('make_post_public'); ?></span>
                    </label>
                </div>

                <!-- Post Stats -->
                <div style="background: var(--gray-50); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">
                        <i class="fas fa-chart-bar"></i> <?php echo Language::trans('post_statistics'); ?>
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                        <div>
                            <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">
                                <i class="fas fa-heart" style="color: var(--danger-red);"></i> <?php echo Language::trans('likes'); ?>
                            </p>
                            <p style="font-weight: 600; margin: 0;"><?php echo $post['likes'] ?? 0; ?></p>
                        </div>
                        <div>
                            <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">
                                <i class="fas fa-comment" style="color: var(--primary-blue);"></i> <?php echo Language::trans('comments'); ?>
                            </p>
                            <p style="font-weight: 600; margin: 0;"><?php echo $post['comments'] ?? 0; ?></p>
                        </div>
                        <div>
                            <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">
                                <i class="fas fa-share" style="color: var(--success-green);"></i> <?php echo Language::trans('shares'); ?>
                            </p>
                            <p style="font-weight: 600; margin: 0;"><?php echo $post['shares'] ?? 0; ?></p>
                        </div>
                        <div>
                            <p style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.25rem;">
                                <i class="fas fa-calendar"></i> <?php echo Language::trans('published_on'); ?>
                            </p>
                            <p style="font-weight: 600; margin: 0;"><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=community" class="btn-secondary-modern">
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
