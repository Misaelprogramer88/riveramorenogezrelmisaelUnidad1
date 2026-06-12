<?php
/**
 * Culers World - Configuration & Security Settings
 */

// 1. Secure Session Settings
if (session_status() === PHP_SESSION_NONE) {
    // Set secure cookie parameters
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    
    // Enable secure cookies if running on HTTPS
    $isSecure = false;
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        $isSecure = true;
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        $isSecure = true;
    }
    
    if ($isSecure) {
        ini_set('session.cookie_secure', 1);
    }
    
    // Set cookie lifetime (e.g., 30 minutes of inactivity)
    session_set_cookie_params([
        'lifetime' => 1800,
        'path' => '/',
        'domain' => $_SERVER['SERVER_NAME'] ?? '',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    
    session_start();
}

// Prevent Session Fixation - regenerate session ID periodically
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} else {
    // Regenerate session ID every 30 minutes
    if (time() - $_SESSION['last_regeneration'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// 2. Database Connection Constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'culers_world');

// 3. Class Autoloader
spl_autoload_register(function ($className) {
    // Standard Class Autoloading from the classes directory
    $file = __DIR__ . '/classes/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// 4. CSRF Protection Utilities
/**
 * Generates a CSRF token and saves it in the user session.
 * @return string The generated CSRF token.
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifies if the submitted CSRF token matches the session token.
 * @param string|null $token The token submitted in the form request.
 * @return bool True if valid, false otherwise.
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// 5. Global helper for clean output escaping
/**
 * Escapes HTML output to prevent XSS attacks.
 * @param string|null $data Raw text to escape.
 * @return string Escaped HTML string.
 */
function esc($data) {
    if ($data === null) {
        return '';
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
