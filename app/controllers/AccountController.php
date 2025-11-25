<?php
class AccountController {
    private $account;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->account = new Account($db);
    }

    public function index() {
        $this->account->user_id = $_SESSION['user_id'];
        $stmt = $this->account->readByUser();
        $accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate total balance
        $total_balance = $this->account->getTotalBalance($_SESSION['user_id']);

        // Calculate statistics
        $stats = [
            'total' => count($accounts),
            'courant' => count(array_filter($accounts, fn($a) => $a['type'] === 'courant')),
            'epargne' => count(array_filter($accounts, fn($a) => $a['type'] === 'epargne')),
            'investissement' => count(array_filter($accounts, fn($a) => $a['type'] === 'investissement'))
        ];

        $data = [
            'accounts' => $accounts,
            'total_balance' => $total_balance,
            'stats' => $stats
        ];

        // Include view
        include BASE_PATH . '/app/views/accounts/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->account->user_id = $_SESSION['user_id'];
            $this->account->name = Helpers::sanitize($_POST['name']);
            $this->account->type = Helpers::sanitize($_POST['type']);
            $this->account->balance = floatval($_POST['balance']);
            $this->account->currency = isset($_POST['currency']) ? Helpers::sanitize($_POST['currency']) : 'EUR';
            $this->account->color = Helpers::sanitize($_POST['color']);

            if ($this->account->create()) {
                Helpers::setFlashMessage('success', Language::trans('account_created'));
                Helpers::redirect('index.php?page=accounts');
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }

        include BASE_PATH . '/app/views/accounts/create.php';
    }

    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        // Get account details
        $account = $this->account->findById($id);
        
        // Verify ownership
        if (!$account || $account['user_id'] != $_SESSION['user_id']) {
            Helpers::setFlashMessage('error', Language::trans('error'));
            Helpers::redirect('index.php?page=accounts');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->account->id = $id;
            $this->account->name = Helpers::sanitize($_POST['name']);
            $this->account->type = Helpers::sanitize($_POST['type']);
            $this->account->color = Helpers::sanitize($_POST['color']);

            if ($this->account->update()) {
                Helpers::setFlashMessage('success', Language::trans('success'));
                Helpers::redirect('index.php?page=accounts');
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }

        include BASE_PATH . '/app/views/accounts/edit.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            
            // Get account details to verify ownership
            $account = $this->account->findById($id);
            
            if ($account && $account['user_id'] == $_SESSION['user_id']) {
                $this->account->id = $id;
                if ($this->account->delete()) {
                    Helpers::setFlashMessage('success', Language::trans('success'));
                } else {
                    Helpers::setFlashMessage('error', Language::trans('error'));
                }
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }
        
        Helpers::redirect('index.php?page=accounts');
    }
}
?>