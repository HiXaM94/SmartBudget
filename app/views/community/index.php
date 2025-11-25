<?php
// Set page variables
$page_title = Language::trans('community');
$page_heading = Language::trans('community_smartbudget');

// Top bar actions
ob_start();
?>
<a href="index.php?page=community&action=create" class="btn-primary-modern">
    <i class="fas fa-plus"></i>
    <span><?php echo Language::trans('new_post'); ?></span>
</a>
<?php
$topbar_actions = ob_get_clean();

// Page content
ob_start();
?>

<!-- Community Stats -->
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('members'); ?></div>
                <div class="stat-card-value"><?php echo $total_members ?? '150+'; ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="stat-card green">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('posts'); ?></div>
                <div class="stat-card-value"><?php echo $total_posts ?? count($posts); ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-comments"></i>
            </div>
        </div>
    </div>

    <div class="stat-card yellow">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('goals_achieved'); ?></div>
                <div class="stat-card-value"><?php echo $completed_goals ?? '42'; ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-trophy"></i>
            </div>
        </div>
    </div>

    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title"><?php echo Language::trans('tips_shared'); ?></div>
                <div class="stat-card-value"><?php echo $total_tips ?? '67'; ?></div>
            </div>
            <div class="stat-card-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
        </div>
    </div>
</div>

<!-- Community Posts -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Posts Feed -->
    <div>
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <div class="post-card-header">
                    <div class="post-avatar">
                        <?php echo strtoupper(substr($post['first_name'], 0, 1)); ?>
                    </div>
                    <div class="post-author-info">
                        <div class="post-author-name">
                            <?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
                        </div>
                        <div class="post-date">
                            <?php echo date('d/m/Y', strtotime($post['created_at'])); ?>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="transaction-badge <?php 
                            echo $post['type'] === 'goal' ? 'income' : 
                                 ($post['type'] === 'tip' ? 'income' : 
                                 ($post['type'] === 'achievement' ? 'income' : 'expense')); 
                        ?>">
                            <?php echo Language::trans($post['type'] . '_post'); ?>
                        </span>
                        
                        <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                        <div style="position: relative;">
                            <button class="account-card-btn" 
                                    style="padding: 0.5rem; flex: none;"
                                    onclick="togglePostMenu(<?php echo $post['id']; ?>)">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <div id="post-menu-<?php echo $post['id']; ?>" 
                                 style="display: none; position: absolute; right: 0; top: 100%; margin-top: 0.5rem; background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); min-width: 150px; z-index: 10;">
                                <a href="index.php?page=community&action=edit&id=<?php echo $post['id']; ?>" 
                                   style="display: block; padding: 0.75rem 1rem; color: var(--gray-700); text-decoration: none; border-bottom: 1px solid var(--gray-200);">
                                    <i class="fas fa-edit"></i> <?php echo Language::trans('edit'); ?>
                                </a>
                                <a href="#" 
                                   onclick="deletePost(<?php echo $post['id']; ?>, '<?php echo htmlspecialchars($post['title'] ?? 'post'); ?>'); return false;"
                                   style="display: block; padding: 0.75rem 1rem; color: var(--danger-red); text-decoration: none;">
                                    <i class="fas fa-trash"></i> <?php echo Language::trans('delete'); ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($post['title'])): ?>
                    <h4 style="font-size: 1.25rem; font-weight: 600; color: var(--gray-900); margin-bottom: 0.75rem;">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </h4>
                <?php endif; ?>

                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>

                <div class="post-actions">
                    <!-- Like -->
                    <form method="POST" action="index.php?page=community&action=like" style="display: inline;">
                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                        <button type="submit" class="post-action-btn">
                            <i class="fas fa-heart"></i>
                            <span><?php echo $post['likes_count']; ?> <?php echo Language::trans('likes'); ?></span>
                        </button>
                    </form>
                    
                    <!-- Comment Toggle -->
                    <button class="post-action-btn" onclick="toggleComments(<?php echo $post['id']; ?>)">
                        <i class="fas fa-comment"></i>
                        <span><?php echo $post['comments_count']; ?> <?php echo Language::trans('comments'); ?></span>
                    </button>
                    
                    <!-- Share -->
                    <form method="POST" action="index.php?page=community&action=sharePost" style="display: inline;" onsubmit="return confirm('<?php echo Language::trans('confirm'); ?>?');">
                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                        <button type="submit" class="post-action-btn">
                            <i class="fas fa-share"></i>
                            <span><?php echo Language::trans('share'); ?></span>
                        </button>
                    </form>
                </div>

                <!-- Comments Section -->
                <div id="comments-<?php echo $post['id']; ?>" style="display: none; margin-top: 1rem; border-top: 1px solid var(--gray-200); padding-top: 1rem;">
                    
                    <!-- Existing Comments -->
                    <?php if (!empty($post['comments'])): ?>
                        <div class="comments-list" style="margin-bottom: 1rem;">
                            <?php foreach ($post['comments'] as $comment): ?>
                                <div class="comment" style="margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--gray-100);">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                                        <strong style="font-size: 0.875rem; color: var(--gray-900);">
                                            <?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?>
                                        </strong>
                                        <span style="font-size: 0.75rem; color: var(--gray-500);">
                                            <?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?>
                                        </span>
                                    </div>
                                    <div style="font-size: 0.875rem; color: var(--gray-700);">
                                        <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Comment Form -->
                    <form method="POST" action="index.php?page=community&action=addComment" style="margin-bottom: 1rem;">
                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" name="content" class="filter-input" placeholder="<?php echo Language::trans('write_comment'); ?>" required style="flex: 1;">
                            <button type="submit" class="btn-primary-modern" style="padding: 0.5rem 1rem;">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state" style="padding: 4rem 2rem;">
                <div class="empty-state-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="empty-state-title" style="font-size: 1.5rem; margin-bottom: 0.5rem;">
                    <?php echo Language::trans('welcome_community'); ?>
                </div>
                <p style="color: var(--gray-600); margin-bottom: 2rem;">
                    <?php echo Language::trans('first_post_message'); ?>
                </p>
                <a href="index.php?page=community&action=create" class="empty-state-btn" style="font-size: 1.125rem; padding: 1rem 2rem;">
                    <i class="fas fa-plus"></i>
                    <span><?php echo Language::trans('create_first_post'); ?></span>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div>
        <!-- Community Guidelines -->
        <div class="panel" style="margin-bottom: 1.5rem;">
            <div class="panel-header">
                <h3 class="panel-title">
                    <i class="fas fa-info-circle text-blue"></i>
                    <?php echo Language::trans('community_guidelines'); ?>
                </h3>
            </div>
            <div class="panel-body">
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-check" style="color: var(--success-green);"></i>
                        <span style="font-size: 0.875rem;"><?php echo Language::trans('be_respectful'); ?></span>
                    </li>
                    <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-check" style="color: var(--success-green);"></i>
                        <span style="font-size: 0.875rem;"><?php echo Language::trans('share_success'); ?></span>
                    </li>
                    <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-check" style="color: var(--success-green);"></i>
                        <span style="font-size: 0.875rem;"><?php echo Language::trans('ask_advice'); ?></span>
                    </li>
                    <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-check" style="color: var(--success-green);"></i>
                        <span style="font-size: 0.875rem;"><?php echo Language::trans('encourage_others'); ?></span>
                    </li>
                    <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-check" style="color: var(--success-green);"></i>
                        <span style="font-size: 0.875rem;"><?php echo Language::trans('respect_privacy'); ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Popular Topics -->
        <div class="panel" style="margin-bottom: 1.5rem;">
            <div class="panel-header">
                <h3 class="panel-title">
                    <i class="fas fa-fire text-yellow"></i>
                    <?php echo Language::trans('popular_topics'); ?>
                </h3>
            </div>
            <div class="panel-body">
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    <span class="transaction-badge income"><?php echo Language::trans('savings'); ?></span>
                    <span class="transaction-badge income"><?php echo Language::trans('investment'); ?></span>
                    <span class="transaction-badge expense"><?php echo Language::trans('budget'); ?></span>
                    <span class="transaction-badge income"><?php echo Language::trans('tips'); ?></span>
                    <span class="transaction-badge expense"><?php echo Language::trans('debts'); ?></span>
                    <span class="transaction-badge income"><?php echo Language::trans('goals'); ?></span>
                </div>
            </div>
        </div>

        <!-- Recent Achievements -->
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">
                    <i class="fas fa-trophy text-yellow"></i>
                    <?php echo Language::trans('recent_achievements'); ?>
                </h3>
            </div>
            <div class="panel-body">
                <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 0;">
                    <i class="fas fa-medal" style="font-size: 1.5rem; color: var(--warning-yellow);"></i>
                    <div>
                        <strong style="color: var(--gray-900);">Pierre M.</strong>
                        <div style="font-size: 0.875rem; color: var(--gray-600);">
                            <?php echo Language::trans('achieved_travel_goal'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form (hidden) -->
<form id="deleteForm" method="POST" action="index.php?page=community&action=delete" style="display: none;">
    <input type="hidden" name="id" id="deleteId">
</form>

<?php
$page_content = ob_get_clean();

// Extra scripts
ob_start();
?>
<script>
function togglePostMenu(id) {
    const menu = document.getElementById('post-menu-' + id);
    // Close all other menus
    document.querySelectorAll('[id^="post-menu-"]').forEach(m => {
        if (m.id !== 'post-menu-' + id) {
            m.style.display = 'none';
        }
    });
    // Toggle current menu
    if (menu) {
        menu.style.display = menu.style.display === 'none' || menu.style.display === '' ? 'block' : 'none';
    }
}

function deletePost(id, title) {
    if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + title + '?')) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}

function toggleComments(id) {
    const comments = document.getElementById('comments-' + id);
    if (comments) {
        comments.style.display = comments.style.display === 'none' ? 'block' : 'none';
    }
}

// Close menus when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('[onclick^="togglePostMenu"]') && !event.target.closest('[id^="post-menu-"]')) {
        document.querySelectorAll('[id^="post-menu-"]').forEach(menu => {
            menu.style.display = 'none';
        });
    }
});
</script>
<?php
$extra_scripts = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
