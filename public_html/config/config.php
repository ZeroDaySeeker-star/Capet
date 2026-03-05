<?php
/**
 * Configuration générale du site
 * CAPET CMS - General Configuration
 */

// Mode debug (DÉSACTIVER EN PRODUCTION)
define('DEBUG_MODE', false);

// Configuration des erreurs
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
}

// Timezone
date_default_timezone_set('Africa/Lome');

// URLs
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', $protocol . '://' . (strpos($host, 'capet-togo.com') !== false ? $host : $host . '/capet/public_html'));
define('ADMIN_URL', SITE_URL . '/admin');
define('API_URL', SITE_URL . '/api');

// Chemins
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('CONFIG_PATH', ROOT_PATH . '/config');

// Uploads
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/svg+xml']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg']);

// Pagination
define('ITEMS_PER_PAGE', 20);
define('ACTUALITES_PER_PAGE', 10);

// Session
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Sécurité
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// Email (pour notifications futures)
define('SITE_EMAIL', 'cpl.capet@gmail.com');
define('SITE_NAME', 'CAPET');

// Informations de contact
define('SITE_PHONE', '+228 93 21 85 99');
define('SITE_PHONE_2', '+228 98 91 73 43');
define('SITE_ADDRESS', 'KEGUE – AGOE, Lomé, Togo');
define('WHATSAPP_NUMBER', '22893218599');
?>
