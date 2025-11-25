<?php
class DashboardController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        
        // Initialize
        $totalBalance = 0;
        $monthlyIncome = 0;
        $monthlyExpenses = 0;
        $activeGoals = 0;
        $recentTransactions = [];
        $recentGoals = [];
        
        // Total Balance
        try {
            $stmt = $this->db->prepare("SELECT COALESCE(SUM(balance), 0) as total_balance FROM accounts WHERE user_id = ?");
            $stmt->execute([$userId]);
            $totalBalance = $stmt->fetch(PDO::FETCH_ASSOC)['total_balance'];
        } catch (Exception $e) {}
        
        // Monthly Income (current month)
        try {
            $stmt = $this->db->prepare("
                SELECT COALESCE(SUM(t.amount), 0) as total 
                FROM transactions t
                JOIN accounts a ON t.account_id = a.id
                WHERE a.user_id = ? 
                AND t.type = 'income'
                AND DATE_FORMAT(t.transaction_date, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')
                AND t.description NOT LIKE '[DELETED]%'
            ");
            $stmt->execute([$userId]);
            $monthlyIncome = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        } catch (Exception $e) {}
        
        // Monthly Expenses (current month)
        try {
            $stmt = $this->db->prepare("
                SELECT COALESCE(SUM(t.amount), 0) as total 
                FROM transactions t
                JOIN accounts a ON t.account_id = a.id
                WHERE a.user_id = ? 
                AND t.type = 'expense'
                AND DATE_FORMAT(t.transaction_date, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')
                AND t.description NOT LIKE '[DELETED]%'
            ");
            $stmt->execute([$userId]);
            $monthlyExpenses = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        } catch (Exception $e) {}
        
        // Active Goals
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) as active_goals FROM goals WHERE user_id = ? AND current_amount < target_amount");
            $stmt->execute([$userId]);
            $activeGoals = $stmt->fetch(PDO::FETCH_ASSOC)['active_goals'];
        } catch (Exception $e) {}
        
        // Recent Transactions
        try {
            $stmt = $this->db->prepare("
                SELECT t.*, a.name as account_name, c.name as category_name
                FROM transactions t
                JOIN accounts a ON t.account_id = a.id
                LEFT JOIN categories c ON t.category_id = c.id
                WHERE a.user_id = ?
                AND t.description NOT LIKE '[DELETED]%'
                ORDER BY t.transaction_date DESC, t.id DESC
                LIMIT 5
            ");
            $stmt->execute([$userId]);
            $recentTransactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {}
        
        // Recent Goals
        try {
            $stmt = $this->db->prepare("SELECT * FROM goals WHERE user_id = ? ORDER BY created_at DESC LIMIT 3");
            $stmt->execute([$userId]);
            $recentGoals = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {}
        
        include __DIR__ . '/../views/dashboard/index.php';
    }
}
?>