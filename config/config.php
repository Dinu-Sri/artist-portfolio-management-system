<?php
/**
 * Main Configuration File
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'artistcard');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site Configuration
define('SITE_URL', 'http://localhost/Thanking Card');
define('SITE_NAME', 'Artist Portfolio Manager');
define('ADMIN_EMAIL', 'admin@watercolor.lk');

// Security
define('HASH_ALGO', 'sha256');
define('SESSION_TIMEOUT', 3600); // 1 hour

// File Upload Settings
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// QR Code Settings
define('QR_CODE_SIZE', 300);
define('QR_CODE_DIR', 'qr_codes/');

// Pagination
define('ITEMS_PER_PAGE', 10);

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');
?>
