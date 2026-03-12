<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site configuration
define('SITE_NAME', 'Phone Store');
define('SITE_URL', 'http://localhost/phone_store');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_TIMEOUT', 3600); // 1 hour

// Pagination
define('ITEMS_PER_PAGE', 12);

// Logging
define('LOG_DIR', __DIR__ . '/../logs/');
define('LOG_LEVEL', 'info'); // debug, info, warning, error

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Error reporting (set to 0 for production, E_ALL for development)
// IMPORTANT: Keep display_errors OFF in production to prevent information disclosure
error_reporting(E_ALL);
ini_set('display_errors', 0); // Changed to 0 for production security
ini_set('log_errors', 1);
ini_set('error_log', LOG_DIR . 'php_errors.log');

// Include database
require_once __DIR__ . '/database.php';

// Include ErrorLogger
require_once __DIR__ . '/../includes/ErrorLogger.php';

// Set custom error and exception handlers
set_error_handler([ErrorLogger::getInstance(), 'handleError']);
set_exception_handler([ErrorLogger::getInstance(), 'handleException']);

// Session timeout check
if (isset($_SESSION['user_id']) && isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        // Session expired - logout
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['flash_message'] = [
            'type' => 'warning',
            'message' => 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'
        ];
    } else {
        // Update last activity
        $_SESSION['last_activity'] = time();
    }
}

// Auto-login from remember token
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $db = getDBConnection();
    
    $stmt = $db->prepare("SELECT rt.user_id, u.id, u.name, u.email, u.role 
                          FROM remember_tokens rt 
                          JOIN users u ON rt.user_id = u.id 
                          WHERE rt.token = ? AND rt.expires_at > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Auto-login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['last_activity'] = time();
        
        // Refresh token expiry
        $newExpiry = date('Y-m-d H:i:s', time() + (86400 * 30));
        $stmt = $db->prepare("UPDATE remember_tokens SET expires_at = ? WHERE token = ?");
        $stmt->execute([$newExpiry, $token]);
        
        logInfo('Auto-login via remember token', ['user_id' => $user['id']]);
    } else {
        // Invalid/expired token - remove cookie
        setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    }
}
?>

