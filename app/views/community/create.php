<?php
// Set page variables
$page_title = Language::trans('new_post');
$page_heading = Language::trans('new_post');

// Page content
ob_start();
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-edit text-blue"></i>
                <?php echo Language::trans('new_post'); ?>
            </h2>
        </div>
        <div class="panel-body">
            <?php if (isset($error)): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger-red); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <p style="margin: 0; color: var(--danger-red);"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" id="postForm">
                <!-- Post Type Selection -->
                <div style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('post_type'); ?> *</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div class="post-type-card" data-type="goal" style="border-left: 4px solid var(--success-green); padding: 1rem; border-radius: var(--radius-md); cursor: pointer; transition: all 0.3s; background: white; border: 2px solid transparent;">
                            <div style="text-align: center;">
                                <i class="fas fa-bullseye" style="font-size: 2rem; color: var(--success-green); margin-bottom: 0.5rem;"></i>
                                <h6 style="margin-bottom: 0.25rem;">🎯 <?php echo Language::trans('goal_post'); ?></h6>
                                <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;"><?php echo Language::trans('share_financial_goal'); ?></p>
                            </div>
                        </div>
                        <div class="post-type-card" data-type="tip" style="border-left: 4px solid var(--primary-blue); padding: 1rem; border-radius: var(--radius-md); cursor: pointer; transition: all 0.3s; background: white; border: 2px solid transparent;">
                            <div style="text-align: center;">
                                <i class="fas fa-lightbulb" style="font-size: 2rem; color: var(--primary-blue); margin-bottom: 0.5rem;"></i>
                                <h6 style="margin-bottom: 0.25rem;">💡 <?php echo Language::trans('tip_post'); ?></h6>
                                <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;"><?php echo Language::trans('share_budget_tip'); ?></p>
                            </div>
                        </div>
                        <div class="post-type-card" data-type="achievement" style="border-left: 4px solid var(--warning-yellow); padding: 1rem; border-radius: var(--radius-md); cursor: pointer; transition: all 0.3s; background: white; border: 2px solid transparent;">
                            <div style="text-align: center;">
                                <i class="fas fa-trophy" style="font-size: 2rem; color: var(--warning-yellow); margin-bottom: 0.5rem;"></i>
                                <h6 style="margin-bottom: 0.25rem;">🎉 <?php echo Language::trans('achievement_post'); ?></h6>
                                <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;"><?php echo Language::trans('celebrate_success'); ?></p>
                            </div>
                        </div>
                        <div class="post-type-card" data-type="question" style="border-left: 4px solid #6f42c1; padding: 1rem; border-radius: var(--radius-md); cursor: pointer; transition: all 0.3s; background: white; border: 2px solid transparent;">
                            <div style="text-align: center;">
                                <i class="fas fa-question" style="font-size: 2rem; color: #6f42c1; margin-bottom: 0.5rem;"></i>
                                <h6 style="margin-bottom: 0.25rem;">❓ <?php echo Language::trans('question_post'); ?></h6>
                                <p style="font-size: 0.875rem; color: var(--gray-600); margin: 0;"><?php echo Language::trans('ask_for_advice'); ?></p>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="type" id="postType" required>
                </div>

                <!-- Title -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('title_optional'); ?></label>
                    <input type="text" class="filter-input" id="title" name="title" 
                           placeholder="<?php echo Language::trans('give_title_post'); ?>">
                </div>

                <!-- Content -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label"><?php echo Language::trans('content'); ?> *</label>
                    <textarea class="filter-input" id="content" name="content" rows="6" required 
                              placeholder="<?php echo Language::trans('share_experience_placeholder'); ?>" style="resize: vertical;"></textarea>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0;">
                        <?php echo Language::trans('post_visible_message'); ?>
                    </p>
                </div>

                <!-- Privacy -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" id="is_public" name="is_public" value="1" checked style="width: 18px; height: 18px;">
                        <span style="font-weight: 500;"><?php echo Language::trans('make_post_public'); ?></span>
                    </label>
                    <p style="font-size: 0.875rem; color: var(--gray-600); margin-top: 0.5rem; margin-bottom: 0; margin-left: 1.625rem;">
                        <?php echo Language::trans('privacy_help'); ?>
                    </p>
                </div>

                <!-- Preview -->
                <div style="background: var(--gray-50); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">
                        <i class="fas fa-eye"></i> <?php echo Language::trans('post_preview'); ?>
                    </h4>
                    <div id="postPreview">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                            <div style="width: 40px; height: 40px; background: var(--primary-blue); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h6 style="margin: 0; font-weight: 600;"><?php echo $_SESSION['user_name'] ?? Language::trans('your_name'); ?></h6>
                                <small style="color: var(--gray-600);"><?php echo Language::trans('now'); ?></small>
                            </div>
                        </div>
                        <h6 id="previewTitle" style="color: var(--gray-500); font-style: italic; margin-bottom: 0.5rem;"><?php echo Language::trans('post_title_placeholder'); ?></h6>
                        <p id="previewContent" style="color: var(--gray-500); font-style: italic; margin-bottom: 0.75rem;"><?php echo Language::trans('post_content_preview'); ?></p>
                        <span id="previewBadge" class="transaction-badge expense"><?php echo Language::trans('type'); ?></span>
                    </div>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=community" class="btn-secondary-modern">
                        <i class="fas fa-arrow-left"></i>
                        <span><?php echo Language::trans('back_to_community'); ?></span>
                    </a>
                    <button type="submit" class="btn-primary-modern">
                        <i class="fas fa-paper-plane"></i>
                        <span><?php echo Language::trans('publish'); ?></span>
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
<style>
.post-type-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
}
.post-type-card.selected {
    border-color: var(--primary-blue) !important;
    background: var(--gray-50) !important;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeCards = document.querySelectorAll('.post-type-card');
    const postTypeInput = document.getElementById('postType');
    const titleInput = document.getElementById('title');
    const contentInput = document.getElementById('content');
    const previewTitle = document.getElementById('previewTitle');
    const previewContent = document.getElementById('previewContent');
    const previewBadge = document.getElementById('previewBadge');

    typeCards.forEach(card => {
        card.addEventListener('click', function() {
            typeCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            const type = this.getAttribute('data-type');
            postTypeInput.value = type;
            updatePreviewBadge(type);
        });
    });

    titleInput.addEventListener('input', updatePreview);
    contentInput.addEventListener('input', updatePreview);

    function updatePreview() {
        if (titleInput.value.trim()) {
            previewTitle.textContent = titleInput.value;
            previewTitle.style.color = 'var(--gray-900)';
            previewTitle.style.fontStyle = 'normal';
        } else {
            previewTitle.textContent = '<?php echo Language::trans('post_title_placeholder'); ?>';
            previewTitle.style.color = 'var(--gray-500)';
            previewTitle.style.fontStyle = 'italic';
        }

        if (contentInput.value.trim()) {
            previewContent.textContent = contentInput.value;
            previewContent.style.color = 'var(--gray-900)';
            previewContent.style.fontStyle = 'normal';
        } else {
            previewContent.textContent = '<?php echo Language::trans('post_content_preview'); ?>';
            previewContent.style.color = 'var(--gray-500)';
            previewContent.style.fontStyle = 'italic';
        }
    }

    function updatePreviewBadge(type) {
        const badgeConfig = {
            'goal': { text: '🎯 <?php echo Language::trans('goal_post'); ?>', class: 'income' },
            'tip': { text: '💡 <?php echo Language::trans('tip_post'); ?>', class: 'income' },
            'achievement': { text: '🎉 <?php echo Language::trans('achievement_post'); ?>', class: 'expense' },
            'question': { text: '❓ <?php echo Language::trans('question_post'); ?>', class: 'income' }
        };

        if (badgeConfig[type]) {
            previewBadge.textContent = badgeConfig[type].text;
            previewBadge.className = 'transaction-badge ' + badgeConfig[type].class;
        }
    }

    document.getElementById('postForm').addEventListener('submit', function(e) {
        if (!postTypeInput.value) {
            e.preventDefault();
            alert('<?php echo Language::trans('select_post_type'); ?>');
            return;
        }
        if (!contentInput.value.trim()) {
            e.preventDefault();
            alert('<?php echo Language::trans('enter_post_content'); ?>');
            contentInput.focus();
            return;
        }
    });

    if (typeCards.length > 0) {
        typeCards[0].click();
    }
});
</script>
<?php
$extra_scripts = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
