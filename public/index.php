<?php
/**
 * TSU Staff Profile Portal
 * Entry Point
 */

// Error reporting for development
error_reporting(E_ALL);
// Don't display errors directly - log them instead to avoid breaking JSON responses
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start session with secure settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

// Load environment variables
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

// Simple autoloader for our classes
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load URL helper
require_once __DIR__ . '/../app/Helpers/UrlHelper.php';

// Get the current path
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);

// Debug information (only in debug mode)
if ($_ENV['APP_DEBUG'] ?? true) {
    error_log("TSU Debug - Request URI: " . $requestUri);
    error_log("TSU Debug - Parsed path: " . $path);
    error_log("TSU Debug - Script name: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A'));
}

// Remove project folder from path if present
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptName !== '/' && strpos($path, $scriptName) === 0) {
    $path = substr($path, strlen($scriptName));
}

// Clean up path
if (empty($path) || $path === '/') {
    $path = '/';
} else {
    $path = '/' . trim($path, '/');
}

if ($_ENV['APP_DEBUG'] ?? true) {
    error_log("TSU Debug - Final path: " . $path);
}

// Handle homepage directly (fast path)
if ($path === '/' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get stats directly for homepage
    $stats = ['total_profiles' => 2, 'total_faculties' => 11, 'total_departments' => 65];
    $featured_profiles = [];

    // Try to get real data if database is available
    try {
        $db = App\Core\Database::getInstance();
        $profileModel = new App\Models\Profile();
        $featured_profiles = $profileModel->getPublicProfiles(4);
        
        $totalProfiles = $db->fetch("SELECT COUNT(*) as count FROM profiles p JOIN users u ON p.user_id = u.id WHERE u.account_status = 'active'")['count'];
        $stats['total_profiles'] = $totalProfiles;
    } catch (Exception $e) {
        // Use default stats if database fails
    }

    // Include the simple homepage temporarily to avoid URL helper issues
    include __DIR__ . '/simple_homepage.php';
    exit;
}

// For all other routes, use the router
try {
    // Load configuration
    $config = require __DIR__ . '/../config/app.php';
    
    // Initialize router
    $router = new App\Core\Router();

    // Define routes
    require_once __DIR__ . '/../routes/web.php';
    require_once __DIR__ . '/../routes/api.php';

    // Handle request
    $router->dispatch();
} catch (Exception $e) {
    // Show detailed error for debugging
    if ($_ENV['APP_DEBUG'] ?? true) {
        echo '<h1>Application Error</h1>';
        echo '<div style="background: #f8f9fa; padding: 20px; border-left: 4px solid #dc3545; margin: 20px;">';
        echo '<h3>Error Message:</h3>';
        echo '<p><strong>' . htmlspecialchars($e->getMessage()) . '</strong></p>';
        echo '<h3>File:</h3>';
        echo '<p>' . htmlspecialchars($e->getFile()) . ' (Line: ' . $e->getLine() . ')</p>';
        echo '<h3>Stack Trace:</h3>';
        echo '<pre style="background: white; padding: 10px; overflow: auto;">' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
        echo '</div>';
        
        echo '<h2>Debug Information</h2>';
        echo '<div style="background: #e9ecef; padding: 15px; margin: 20px;">';
        echo '<p><strong>Request URI:</strong> ' . ($_SERVER['REQUEST_URI'] ?? 'N/A') . '</p>';
        echo '<p><strong>Request Method:</strong> ' . ($_SERVER['REQUEST_METHOD'] ?? 'N/A') . '</p>';
        echo '<p><strong>Parsed Path:</strong> ' . $path . '</p>';
        echo '<p><strong>Script Name:</strong> ' . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . '</p>';
        echo '</div>';
    } else {
        http_response_code(500);
        echo '<h1>Internal Server Error</h1>';
        echo '<p>Something went wrong. Please try again later.</p>';
    }
}