<?php
/**
 * Test Dashboard Access
 */

// Start session
session_start();

// Load environment
if (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

// Simple autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    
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

echo "<h1>Dashboard Test</h1>";

try {
    // Test getCurrentUser method
    $controller = new App\Core\Controller();
    
    // Simulate logged in admin user
    $_SESSION['user_id'] = 1; // Admin user ID
    
    $user = $controller->getCurrentUser();
    
    if ($user) {
        echo "<h2>✅ getCurrentUser() Works</h2>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($user['email']) . "</p>";
        echo "<p><strong>First Name:</strong> " . htmlspecialchars($user['first_name'] ?? 'Not set') . "</p>";
        echo "<p><strong>Last Name:</strong> " . htmlspecialchars($user['last_name'] ?? 'Not set') . "</p>";
        echo "<p><strong>Profile Slug:</strong> " . htmlspecialchars($user['profile_slug'] ?? 'Not set') . "</p>";
        
        // Test dashboard controller
        echo "<h2>Testing Dashboard Controller...</h2>";
        $dashboardController = new App\Controllers\DashboardController();
        
        echo "<p>✅ Dashboard controller created successfully</p>";
        echo "<p>Now try accessing: <a href='/tsu_spp/public/dashboard'>Dashboard</a></p>";
        
    } else {
        echo "<h2>❌ getCurrentUser() Failed</h2>";
        echo "<p>User not found or not logged in</p>";
    }
    
} catch (Exception $e) {
    echo "<h2>❌ Error</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}

echo "<hr>";
echo "<p><a href='/tsu_spp/public/login'>Login</a> | <a href='/tsu_spp/public/'>Homepage</a></p>";
?>