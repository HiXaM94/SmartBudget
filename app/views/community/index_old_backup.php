<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::trans('community'); ?> - <?php echo Language::trans('app_name'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .post-card {
            transition: transform 0.2s;
            border-left: 4px solid;
        }
        .post-card:hover {
            transform: translateY(-2px);
        }
        .goal-post { border-left-color: #28a745; }
        .tip-post { border-left-color: #17a2b8; }
        .achievement-post { border-left-color: #ffc107; }
        .question-post { border-left-color: #6f42c1; }
        .like-btn:hover { color: #e74c3c; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-users me-2"></i><?php echo Language::trans('community_smartbudget'); ?></h1>
            <a href="index.php?page=community&action=create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i><?php echo Language::trans('new_post'); ?>
            </a>
        </div>

        <!-- Community Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('members'); ?></h6>
                        <h3 class="text-primary"><?php echo $total_members ?? '150+'; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('posts'); ?></h6>
                        <h3 class="text-success"><?php echo $total_posts ?? count($posts); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('goals_achieved'); ?></h6>
                        <h3 class="text-warning"><?php echo $completed_goals ?? '42'; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('tips_shared'); ?></h6>
                        <h3 class="text-info"><?php echo $total_tips ?? '67'; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Community Posts -->
        <div class="row">
            <div class="col-lg-8">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                    <div class="card post-card mb-4 <?php echo $post['type']; ?>-post">
                        <div class="card-body">
                            <!-- Post Header -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h6 class="mb-0"><?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?></h6>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y', strtotime($post['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-<?php 
                                        echo $post['type'] === 'goal' ? 'success' : 
                                             ($post['type'] === 'tip' ? 'info' : 
                                             ($post['type'] === 'achievement' ? 'warning' : 'primary')); 
                                    ?>">
                                        <?php echo Language::trans($post['type'] . '_post'); ?>
                                    </span>
                                    
                                    <!-- Edit/Delete for own posts -->
                                    <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="index.php?page=community&action=edit&id=<?php echo $post['id']; ?>">
                                                    <i class="fas fa-edit me-2"></i><?php echo Language::trans('edit'); ?>
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#" 
                                                   onclick="deletePost(<?php echo $post['id']; ?>, '<?php echo htmlspecialchars($post['title'] ?? 'post'); ?>'); return false;">
                                                    <i class="fas fa-trash me-2"></i><?php echo Language::trans('delete'); ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Post Content -->
                            <?php if (!empty($post['title'])): ?>
                                <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <?php endif; ?>
                            
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

                            <!-- Post Actions -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="d-flex gap-3">
                                    <form method="POST" action="index.php?page=community&action=like" style="display: inline;">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm like-btn">
                                            <i class="fas fa-heart me-1"></i>
                                            <?php echo $post['likes_count']; ?> <?php echo Language::trans('like'); ?>
                                        </button>
                                    </form>
                                    <button class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-comment me-1"></i>
                                        <?php echo $post['comments_count']; ?> <?php echo Language::trans('comments'); ?>
                                    </button>
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-share me-1"></i><?php echo Language::trans('share'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-users fa-4x text-muted mb-3"></i>
                            <h4><?php echo Language::trans('welcome_community'); ?></h4>
                            <p class="text-muted"><?php echo Language::trans('first_post_message'); ?></p>
                            <a href="index.php?page=community&action=create" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-1"></i><?php echo Language::trans('create_first_post'); ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Community Guidelines -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-info-circle me-2"></i><?php echo Language::trans('community_guidelines'); ?>
                        </h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled small">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo Language::trans('be_respectful'); ?></li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo Language::trans('share_success'); ?></li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo Language::trans('ask_advice'); ?></li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo Language::trans('encourage_others'); ?></li>
                            <li><i class="fas fa-check text-success me-2"></i><?php echo Language::trans('respect_privacy'); ?></li>
                        </ul>
                    </div>
                </div>

                <!-- Popular Topics -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-fire me-2"></i><?php echo Language::trans('popular_topics'); ?>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-primary"><?php echo Language::trans('savings'); ?></span>
                            <span class="badge bg-success"><?php echo Language::trans('investment'); ?></span>
                            <span class="badge bg-warning"><?php echo Language::trans('budget'); ?></span>
                            <span class="badge bg-info"><?php echo Language::trans('tips'); ?></span>
                            <span class="badge bg-secondary"><?php echo Language::trans('debts'); ?></span>
                            <span class="badge bg-success"><?php echo Language::trans('goals'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Recent Achievements -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-trophy me-2"></i><?php echo Language::trans('recent_achievements'); ?>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="achievement-item mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-medal text-warning me-2"></i>
                                <div>
                                    <strong>Pierre M.</strong>
                                    <div class="small text-muted"><?php echo Language::trans('achieved_travel_goal'); ?></div>
                                </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deletePost(id, title) {
            if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + title + '?')) {
                document.getElementById('deleteId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>