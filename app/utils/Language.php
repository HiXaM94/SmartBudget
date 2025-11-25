<?php
class Language {
    private static $translations = [];
    private static $currentLang = 'fr';
    
    public static function init() {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        echo "<!-- Language Debug: Session lang = " . ($_SESSION['lang'] ?? 'NOT SET') . " -->";
        echo "<!-- Language Debug: GET lang = " . ($_GET['lang'] ?? 'NOT SET') . " -->";
        
        // Priority: GET parameter > Session > Default
        if (isset($_GET['lang']) && self::isValidLanguage($_GET['lang'])) {
            self::$currentLang = $_GET['lang'];
            $_SESSION['lang'] = self::$currentLang;
            echo "<!-- Language Debug: Set from GET -->";
        } elseif (isset($_SESSION['lang']) && self::isValidLanguage($_SESSION['lang'])) {
            self::$currentLang = $_SESSION['lang'];
            echo "<!-- Language Debug: Set from SESSION -->";
        } else {
            self::$currentLang = 'fr';
            $_SESSION['lang'] = self::$currentLang;
            echo "<!-- Language Debug: Set to DEFAULT -->";
        }
        
        echo "<!-- Language Debug: Final lang = " . self::$currentLang . " -->";
        
        // Load language file
        self::loadLanguageFile();
    }
    
    private static function isValidLanguage($lang) {
        return in_array($lang, ['en', 'fr', 'ar']);
    }
    
    private static function loadLanguageFile() {
        $langFile = __DIR__ . '/../../lang/' . self::$currentLang . '.php';
        
        if (file_exists($langFile)) {
            self::$translations = require $langFile;
            echo "<!-- Language Debug: File loaded: $langFile -->";
        } else {
            // Fallback to French
            $fallbackFile = __DIR__ . '/../../lang/fr.php';
            self::$translations = require $fallbackFile;
            echo "<!-- Language Debug: Fallback to FR -->";
        }
    }
    
    public static function get($key, $default = null) {
        return self::$translations[$key] ?? $default ?? $key;
    }
    
    public static function trans($key, $default = null) {
        return self::get($key, $default);
    }
    
    public static function getCurrentLanguage() {
        return self::$currentLang;
    }
    
    public static function getLanguageName($code) {
        $names = [
            'en' => 'English',
            'fr' => 'Français',
            'ar' => 'العربية'
        ];
        return $names[$code] ?? $code;
    }
    
    public static function formatCurrency($amount, $currency = 'MAD') {
        $formats = [
            'en' => ['decimal' => '.', 'thousands' => ',', 'symbol' => 'DH'],
            'fr' => ['decimal' => ',', 'thousands' => ' ', 'symbol' => 'DH'],
            'ar' => ['decimal' => '.', 'thousands' => ',', 'symbol' => 'د.م.']
        ];
        
        $format = $formats[self::$currentLang] ?? $formats['fr'];
        $formatted = number_format($amount, 2, $format['decimal'], $format['thousands']);
        
        return $formatted . ' ' . $format['symbol'];
    }
    
    // Generate URL with current language
    public static function url($page = 'dashboard', $action = 'index') {
        $params = [
            'page' => $page,
            'action' => $action,
            'lang' => self::$currentLang
        ];
        
        return 'index.php?' . http_build_query($params);
    }
}
?>