<?php
// Application Configuration
define('APP_NAME', 'SmartBudget Community');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG', true);

// Security Configuration
define('BCRYPT_COST', 12);

// File Upload Configuration
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

// Pagination Configuration
define('ITEMS_PER_PAGE', 10);
?>