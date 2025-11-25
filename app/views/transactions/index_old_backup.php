<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLanguage(); ?>" dir="<?php echo Language::getCurrentLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::trans('transactions'); ?> - <?php echo Language::trans('app_name'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-exchange-alt me-2"></i><?php echo Language::trans('transactions'); ?></h1>
            <a href="index.php?page=transactions&action=create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i><?php echo Language::trans('new_transaction'); ?>
            </a>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="page" value="transactions">
                    <div class="col-md-3">
                        <label class="form-label"><?php echo Language::trans('type'); ?></label>
                        <select name="type" class="form-select">
                            <option value=""><?php echo Language::trans('all'); ?></option>
                            <option value="income"><?php echo Language::trans('income'); ?></option>
                            <option value="expense"><?php echo Language::trans('expense'); ?></option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><?php echo Language::trans('month'); ?></label>
                        <select name="month" class="form-select">
                            <option value=""><?php echo Language::trans('all_months'); ?></option>
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>"><?php echo date('F', mktime(0, 0, 0, $m, 1)); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><?php echo Language::trans('year'); ?></label>
                        <select name="year" class="form-select">
                            <option value=""><?php echo Language::trans('all_years'); ?></option>
                            <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i><?php echo Language::trans('filter'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions List -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><?php echo Language::trans('transactions_list'); ?></h5>
            </div>
            <div class="card-body">
                <?php if (!empty($transactions)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo Language::trans('date'); ?></th>
                                    <th><?php echo Language::trans('description'); ?></th>
                                    <th><?php echo Language::trans('category'); ?></th>
                                    <th><?php echo Language::trans('account'); ?></th>
                                    <th class="text-end"><?php echo Language::trans('amount'); ?></th>
                                    <th><?php echo Language::trans('actions'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($transaction['transaction_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($transaction['description']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $transaction['type'] === 'income' ? 'success' : 'danger'; ?>">
                                            <?php echo $transaction['category_name'] ?? Language::trans('uncategorized'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($transaction['account_name']); ?></td>
                                    <td class="text-end <?php echo $transaction['type'] === 'income' ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo $transaction['type'] === 'income' ? '+' : '-'; ?>
                                        <?php echo Language::formatCurrency($transaction['amount']); ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="index.php?page=transactions&action=edit&id=<?php echo $transaction['id']; ?>" 
                                               class="btn btn-outline-primary" title="<?php echo Language::trans('edit'); ?>">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteTransaction(<?php echo $transaction['id']; ?>, '<?php echo htmlspecialchars($transaction['description']); ?>')"
                                                    title="<?php echo Language::trans('delete'); ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-exchange-alt fa-4x text-muted mb-3"></i>
                        <h4><?php echo Language::trans('no_transactions'); ?></h4>
                        <p class="text-muted"><?php echo Language::trans('no_transactions_message'); ?></p>
                        <a href="index.php?page=transactions&action=create" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-1"></i><?php echo Language::trans('add_first_transaction'); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Delete Form (hidden) -->
    <form id="deleteForm" method="POST" action="index.php?page=transactions&action=delete" style="display: none;">
        <input type="hidden" name="id" id="deleteId">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteTransaction(id, description) {
            if (confirm('<?php echo Language::trans('confirm'); ?> <?php echo Language::trans('delete'); ?>: ' + description + '?')) {
                document.getElementById('deleteId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>