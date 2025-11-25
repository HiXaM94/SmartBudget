<?php
class GoalController {
    private $goal;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        require_once __DIR__ . '/../models/Goal.php';
        $this->goal = new Goal($db);
    }

    public function index() {
        // Get user's goals
        $this->goal->user_id = $_SESSION['user_id'];
        $goals = [];
        try {
            $stmt = $this->goal->readByUser();
            $goals = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Calculate progress for each goal
            foreach ($goals as &$g) {
                $this->goal->target_amount = $g['target_amount'];
                $this->goal->current_amount = $g['current_amount'];
                $g['progress_percentage'] = $this->goal->getProgressPercentage();
                $g['remaining_amount'] = $g['target_amount'] - $g['current_amount'];
                $g['days_remaining'] = $this->calculateDaysRemaining($g['deadline']);
            }
        } catch (Exception $e) {
            $goals = [];
        }
        include __DIR__ . '/../views/goals/index.php';
    }

    public function create() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->goal->user_id = $_SESSION['user_id'];
                $this->goal->title = htmlspecialchars($_POST['title']);
                $this->goal->target_amount = floatval($_POST['target_amount']);
                $this->goal->current_amount = floatval($_POST['current_amount']);
                $this->goal->deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
                $this->goal->color = $_POST['color'];
                $this->goal->status = 'active';
                if ($this->goal->create()) {
                    Helpers::setFlashMessage('success', Language::trans('goal_created'));
                    Helpers::redirect('index.php?page=goals');
                } else {
                    $error = Language::trans('error');
                }
            } catch (Exception $e) {
                $error = Language::trans('error') . ": " . $e->getMessage();
            }
        }
        include __DIR__ . '/../views/goals/create.php';
    }

    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $goal = $this->goal->findById($id);
        if (!$goal || $goal['user_id'] != $_SESSION['user_id']) {
            Helpers::setFlashMessage('error', Language::trans('error'));
            Helpers::redirect('index.php?page=goals');
            return;
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->goal->id = $id;
                $this->goal->title = htmlspecialchars($_POST['title']);
                $this->goal->target_amount = floatval($_POST['target_amount']);
                $this->goal->deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
                $this->goal->color = $_POST['color'];
                if ($this->goal->update()) {
                    Helpers::setFlashMessage('success', Language::trans('success'));
                    Helpers::redirect('index.php?page=goals');
                } else {
                    $error = Language::trans('error');
                }
            } catch (Exception $e) {
                $error = Language::trans('error') . ": " . $e->getMessage();
            }
        }
        include __DIR__ . '/../views/goals/edit.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            $goal = $this->goal->findById($id);
            if ($goal && $goal['user_id'] == $_SESSION['user_id']) {
                $this->goal->id = $id;
                if ($this->goal->delete()) {
                    Helpers::setFlashMessage('success', Language::trans('success'));
                } else {
                    Helpers::setFlashMessage('error', Language::trans('error'));
                }
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }
        Helpers::redirect('index.php?page=goals');
    }

    public function addProgress() {
        // GET request – show form
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $goal_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($goal_id) {
                $goal = $this->goal->findById($goal_id);
                if ($goal && $goal['user_id'] == $_SESSION['user_id']) {
                    // make $goal available to view
                    include __DIR__ . '/../views/goals/add_progress.php';
                    return;
                }
            }
            Helpers::setFlashMessage('error', Language::trans('error'));
            Helpers::redirect('index.php?page=goals');
            return;
        }
        // POST request – process addition
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $goal_id = $_POST['goal_id'];
            $amount = floatval($_POST['amount']);
            $goal_data = $this->goal->findById($goal_id);
            if ($goal_data && $goal_data['user_id'] == $_SESSION['user_id']) {
                $this->goal->id = $goal_id;
                $this->goal->current_amount = $goal_data['current_amount'];
                $this->goal->target_amount = $goal_data['target_amount'];
                if ($this->goal->updateProgress($amount)) {
                    $this->goal->updateStatus();
                    Helpers::setFlashMessage('success', Language::trans('add_progress'));
                } else {
                    Helpers::setFlashMessage('error', Language::trans('error'));
                }
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }
        Helpers::redirect('index.php?page=goals');
    }

    private function calculateDaysRemaining($deadline) {
        if (empty($deadline)) return null;
        $deadline_date = new DateTime($deadline);
        $today = new DateTime();
        if ($deadline_date < $today) {
            return 0;
        }
        return $today->diff($deadline_date)->days;
    }
}
?>