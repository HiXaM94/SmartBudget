<?php
class TrashController {
    private $db;
    private $account;
    private $transaction;
    private $goal;
    private $post;

    public function __construct($db) {
        $this->db = $db;
        require_once __DIR__ . '/../models/Account.php';
        require_once __DIR__ . '/../models/Transaction.php';
        require_once __DIR__ . '/../models/Goal.php';
        require_once __DIR__ . '/../models/Post.php';
        
        $this->account = new Account($db);
        $this->transaction = new Transaction($db);
        $this->goal = new Goal($db);
        $this->post = new Post($db);
    }

    public function index() {
        // Get all deleted items for the current user
        $deleted_accounts = [];
        $deleted_transactions = [];
        $deleted_goals = [];
        $deleted_posts = [];

        try {
            // Get deleted accounts
            $stmt = $this->account->getDeleted($_SESSION['user_id']);
            $deleted_accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $deleted_accounts = [];
        }

        try {
            // Get deleted transactions
            $stmt = $this->transaction->getDeleted($_SESSION['user_id']);
            $deleted_transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $deleted_transactions = [];
        }

        try {
            // Get deleted goals
            $stmt = $this->goal->getDeleted($_SESSION['user_id']);
            $deleted_goals = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $deleted_goals = [];
        }

        try {
            // Get deleted posts
            $stmt = $this->post->getDeleted($_SESSION['user_id']);
            $deleted_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $deleted_posts = [];
        }

        include __DIR__ . '/../views/trash/index.php';
    }

    public function restore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = isset($_POST['type']) ? $_POST['type'] : '';
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

            $success = false;

            switch ($type) {
                case 'account':
                    $account = $this->account->findById($id);
                    if ($account && $account['user_id'] == $_SESSION['user_id']) {
                        $this->account->id = $id;
                        $success = $this->account->restore();
                    }
                    break;

                case 'transaction':
                    $transaction = $this->transaction->findById($id);
                    if ($transaction && $transaction['user_id'] == $_SESSION['user_id']) {
                        $this->transaction->id = $id;
                        $success = $this->transaction->restore();
                    }
                    break;

                case 'goal':
                    $goal = $this->goal->findById($id);
                    if ($goal && $goal['user_id'] == $_SESSION['user_id']) {
                        $this->goal->id = $id;
                        $success = $this->goal->restore();
                    }
                    break;

                case 'post':
                    $post = $this->post->findById($id);
                    if ($post && $post['user_id'] == $_SESSION['user_id']) {
                        $this->post->id = $id;
                        $success = $this->post->restore();
                    }
                    break;
            }

            if ($success) {
                Helpers::setFlashMessage('success', Language::trans('restore') . ' ' . Language::trans('success'));
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }

        Helpers::redirect('index.php?page=trash');
    }
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = isset($_POST['type']) ? $_POST['type'] : '';
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

            $success = false;

            switch ($type) {
                case 'account':
                    $account = $this->account->findById($id);
                    if ($account && $account['user_id'] == $_SESSION['user_id']) {
                        $this->account->id = $id;
                        $success = $this->account->permanentDelete();
                    }
                    break;

                case 'transaction':
                    $transaction = $this->transaction->findById($id);
                    if ($transaction && $transaction['user_id'] == $_SESSION['user_id']) { // Note: Transaction model findById joins accounts to get user_id
                        $this->transaction->id = $id;
                        $success = $this->transaction->permanentDelete();
                    }
                    break;

                case 'goal':
                    $goal = $this->goal->findById($id);
                    if ($goal && $goal['user_id'] == $_SESSION['user_id']) {
                        $this->goal->id = $id;
                        $success = $this->goal->permanentDelete();
                    }
                    break;

                case 'post':
                    $post = $this->post->findById($id);
                    if ($post && $post['user_id'] == $_SESSION['user_id']) {
                        $this->post->id = $id;
                        $success = $this->post->permanentDelete();
                    }
                    break;
            }

            if ($success) {
                Helpers::setFlashMessage('success', Language::trans('deleted_permanently'));
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }

        Helpers::redirect('index.php?page=trash');
    }
}
?>
