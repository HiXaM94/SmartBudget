<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::trans('goals'); ?> - <?php echo Language::trans('app_name'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .goal-card { transition: transform 0.2s; border-left: 4px solid; }
        .goal-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-bullseye me-2"></i><?php echo Language::trans('goals'); ?></h1>
            <a href="index.php?page=goals&action=create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i><?php echo Language::trans('new_goal'); ?>
            </a>
        </div>

        <!-- Goals Grid -->
        <div class="row">
            <?php if (!empty($goals)): ?>
                <?php foreach ($goals as $goal): ?>
                    <?php
                        $progress = $goal['target_amount'] > 0 ? ($goal['current_amount'] / $goal['target_amount']) * 100 : 0;
                        $isCompleted = $progress >= 100;
                    ?>
                    <div class="col-md-6 mb-4">
                        <div class="card goal-card h-100" style="border-left-color: <?php echo $goal['color'] ?? '#28a745'; ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title"><?php echo htmlspecialchars($goal['title']); ?></h5>
                                    <?php if ($isCompleted): ?>
                                        <span class="badge bg-success"><i class="fas fa-check"></i> <?php echo Language::trans('completed'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small><?php echo Language::formatCurrency($goal['current_amount']); ?></small>
                                        <small><?php echo Language::formatCurrency($goal['target_amount']); ?></small>
                                    </div>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: <?php echo min($progress, 100); ?>%; background-color: <?php echo $goal['color'] ?? '#28a745'; ?>"
                                             aria-valuenow="<?php echo $progress; ?>" aria-valuemin="0" aria-valuemax="100">
                                            <?php echo number_format($progress, 1); ?>%
                                        </div>
                                    </div>
                                </div>
                                <?php if (!empty($goal['deadline'])): ?>
                                    <p class="text-muted mb-3"><i class="fas fa-calendar me-1"></i><?php echo Language::trans('deadline'); ?>: <?php echo date('d/m/Y', strtotime($goal['deadline'])); ?></p>
                                <?php endif; ?>
                                <div class="btn-group w-100" role="group">
                                    <a href="index.php?page=goals&action=addProgress&id=<?php echo $goal['id']; ?>" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-plus me-1"></i><?php echo Language::trans('add_progress'); ?>
                                    </a>
                                    <a href="index.php?page=goals&action=edit&id=<?php echo $goal['id']; ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-edit me-1"></i><?php echo Language::trans('edit'); ?>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteGoal(<?php echo $goal['id']; ?>, '<?php echo htmlspecialchars($goal['title']); ?>')">
                                        <i class="fas fa-trash me-1"></i><?php echo Language::trans('delete'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-bullseye fa-4x text-muted mb-3"></i>
                            <h4><?php echo Language::trans('no_goals_created'); ?></h4>
                            <p class="text-muted"><?php echo Language::trans('create_first_goal_message'); ?></p>
                            <a href="index.php?page=goals&action=create" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-1"></i><?php echo Language::trans('create_first_goal'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Goals Statistics -->
        <?php if (!empty($goals)): ?>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('total_goals'); ?></h6>
                        <h3 class="text-primary"><?php echo count($goals); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('completed_goals'); ?></h6>
                        <h3 class="text-success"><?php echo count(array_filter($goals, function($g){ return ($g['current_amount'] / $g['target_amount']) * 100 >= 100; })); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted"><?php echo Language::trans('in_progress'); ?></h6>
                        <h3 class="text-warning"><?php echo count(array_filter($goals, function($g){ return ($g['current_amount'] / $g['target_amount']) * 100 < 100; })); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Delete Form (hidden) -->
    <form id="deleteForm" method="POST" action="index.php?page=goals&action=delete" style="display: none;">
        <input type="hidden" name="id" id="deleteId">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteGoal(id, title) {
            if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + title + '?')) {
                document.getElementById('deleteId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>