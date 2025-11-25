<?php
class SimpleLang {
    public static function trans($key) {
        $lang = $_SESSION['lang'] ?? 'fr';
        $langFile = __DIR__ . '/../../lang/' . $lang . '.php';
        
        if (file_exists($langFile)) {
            $translations = require $langFile;
            return $translations[$key] ?? $key;
        }
        
        return $key;
    }
    
    public static function getCurrentLang() {
        return $_SESSION['lang'] ?? 'fr';
    }
    
    public static function url($page, $action = 'index') {
        $lang = self::getCurrentLang();
        $url = "index.php?page=$page&action=$action";
        
        // Only add lang parameter if it's different from default
        if ($lang !== 'fr') {
            $url .= "&lang=$lang";
        }
        
        return $url;
    }
}
?>