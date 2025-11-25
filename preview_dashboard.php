<?php
// Simple preview file for the modern dashboard
session_start();

// Mock session data for preview
if (!isset($_SESSION['user_name'])) {
    $_SESSION['user_name'] = 'John Doe';
}

// Mock Language class for preview
class Language {
    private static $currentLang = 'fr';
    
    private static $translations = [
        'fr' => [
            'app_name' => 'SmartBudget',
            'dashboard' => 'Tableau de Bord',
            'accounts' => 'Comptes',
            'transactions' => 'Transactions',
            'goals' => 'Objectifs',
            'community' => 'Communauté',
            'trash' => 'Corbeille',
            'welcome' => 'Bienvenue',
            'logout' => 'Déconnexion',
            'total_balance' => 'Solde Total',
            'monthly_income' => 'Revenus du Mois',
            'monthly_expenses' => 'Dépenses du Mois',
            'active_goals' => 'Objectifs Actifs',
            'on_all_accounts' => 'Sur tous les comptes',
            'current_month_income' => 'Revenus du mois en cours',
            'current_month_expenses' => 'Dépenses du mois en cours',
            'goals_in_progress' => 'Objectifs en cours',
            'quick_actions' => 'Actions Rapides',
            'create_transaction' => 'Créer Transaction',
            'create_account' => 'Créer Compte',
            'create_goal' => 'Créer Objectif',
            'create_post' => 'Créer Publication',
            'recent_transactions' => 'Transactions Récentes',
            'view_all' => 'Voir Tout',
            'no_recent_transactions' => 'Aucune transaction récente',
            'add_first_transaction' => 'Ajouter Première Transaction',
            'community_activity' => 'Activité Communautaire',
            'explore' => 'Explorer',
            'join_community' => 'Rejoignez la communauté pour partager vos expériences',
            'view_discussions' => 'Voir Discussions',
            'recent_goals' => 'Objectifs Récents',
            'no_goals_defined' => 'Aucun objectif défini',
        ]
    ];
    
    public static function getCurrentLanguage() {
        return self::$currentLang;
    }
    
    public static function trans($key) {
        return self::$translations[self::$currentLang][$key] ?? $key;
    }
    
    public static function url($page, $action = null) {
        $url = "preview_dashboard.php?page=$page";
        if ($action) {
            $url .= "&action=$action";
        }
        return $url;
    }
    
    public static function formatCurrency($amount) {
        return number_format($amount, 2, ',', ' ') . ' DH';
    }
}

// Include the modern dashboard view
include __DIR__ . '/app/views/dashboard/index_modern.php';
?>
