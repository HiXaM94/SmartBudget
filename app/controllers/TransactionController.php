<?php
class TransactionController {
    private $transaction;
    private $account;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        require_once __DIR__ . '/../models/Transaction.php';
        require_once __DIR__ . '/../models/Account.php';
        $this->transaction = new Transaction($db);
        $this->account = new Account($db);
    }

    public function index() {
        // Get filter parameters
        $filters = [
            'type' => isset($_GET['type']) ? $_GET['type'] : 'all',
            'month' => isset($_GET['month']) ? $_GET['month'] : 'all',
            'year' => isset($_GET['year']) ? $_GET['year'] : 'all'
        ];

        // Get user's transactions with filters
        $transactions = [];
        try {
            // Pass filters to readByUser
            $stmt = $this->transaction->readByUser($_SESSION['user_id'], $filters, 50);
            $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $transactions = [];
        }

        include __DIR__ . '/../views/transactions/index.php';
    }

    public function create() {
        // Get user's accounts for dropdown
        $accounts = [];
        try {
            $this->account->user_id = $_SESSION['user_id'];
            $stmt = $this->account->readByUser();
            $accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $accounts = [];
        }

        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->transaction->account_id = $_POST['account_id'];
                $this->transaction->category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
                $this->transaction->amount = floatval($_POST['amount']);
                $this->transaction->type = $_POST['type'];
                $this->transaction->description = $_POST['description'];
                $this->transaction->transaction_date = $_POST['transaction_date'];

                if ($this->transaction->create()) {
                    // Update account balance
                    $amount = $this->transaction->type === 'income' ? $this->transaction->amount : -$this->transaction->amount;
                    $this->account->id = $this->transaction->account_id;
                    $this->account->updateBalance($amount);

                    Helpers::setFlashMessage('success', Language::trans('transaction_created'));
                    Helpers::redirect('index.php?page=transactions');
                } else {
                    $error = Language::trans('error');
                }
            } catch (Exception $e) {
                $error = Language::trans('error') . ": " . $e->getMessage();
            }
        }

        // Load categories from database
        $categories = [];
        try {
            $stmt = $this->db->prepare("SELECT * FROM categories ORDER BY type, name");
            $stmt->execute();
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $categories = [];
        }

        include __DIR__ . '/../views/transactions/create.php';
    }

    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        // Get transaction details
        $transaction = $this->transaction->findById($id);
        
        // Verify ownership
        if (!$transaction || $transaction['user_id'] != $_SESSION['user_id']) {
            Helpers::setFlashMessage('error', Language::trans('error'));
            Helpers::redirect('index.php?page=transactions');
            return;
        }

        // Get user's accounts for dropdown
        $accounts = [];
        $this->account->user_id = $_SESSION['user_id'];
        $stmt = $this->account->readByUser();
        $accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Calculate balance adjustment
                $old_amount = $transaction['type'] === 'income' ? $transaction['amount'] : -$transaction['amount'];
                $new_amount = $_POST['type'] === 'income' ? floatval($_POST['amount']) : -floatval($_POST['amount']);
                
                // Reverse old transaction
                $this->account->id = $transaction['account_id'];
                $this->account->updateBalance(-$old_amount);
                
                // Update transaction
                $this->transaction->id = $id;
                $this->transaction->account_id = $_POST['account_id'];
                $this->transaction->category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
                $this->transaction->amount = floatval($_POST['amount']);
                $this->transaction->type = $_POST['type'];
                $this->transaction->description = $_POST['description'];
                $this->transaction->transaction_date = $_POST['transaction_date'];

                if ($this->transaction->update()) {
                    // Apply new transaction
                    $this->account->id = $_POST['account_id'];
                    $this->account->updateBalance($new_amount);

                    Helpers::setFlashMessage('success', Language::trans('success'));
                    Helpers::redirect('index.php?page=transactions');
                } else {
                    $error = Language::trans('error');
                }
            } catch (Exception $e) {
                $error = Language::trans('error') . ": " . $e->getMessage();
            }
        }

        include __DIR__ . '/../views/transactions/edit.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            
            // Get transaction details to verify ownership and reverse balance
            $transaction = $this->transaction->findById($id);
            
            if ($transaction && $transaction['user_id'] == $_SESSION['user_id']) {
                // Reverse the transaction from account balance
                $amount = $transaction['type'] === 'income' ? -$transaction['amount'] : $transaction['amount'];
                $this->account->id = $transaction['account_id'];
                $this->account->updateBalance($amount);
                
                // Delete transaction
                $this->transaction->id = $id;
                if ($this->transaction->delete()) {
                    Helpers::setFlashMessage('success', Language::trans('success'));
                } else {
                    Helpers::setFlashMessage('error', Language::trans('error'));
                }
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }
        
        Helpers::redirect('index.php?page=transactions');
    }
}
?>