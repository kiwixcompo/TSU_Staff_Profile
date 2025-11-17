<?php
// Simple test file to check if PHP is working
echo "<h1>PHP Test</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Directory: " . __DIR__ . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Request URI: " . $_SERVER['REQUEST_URI'] . "</p>";

// Test autoloader
spl_autoload_register(function ($class) {
    echo "<p>Trying to load class: $class</p>";
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    echo "<p>Looking for file: $file</p>";
    
    if (file_exists($file)) {
        echo "<p>File found, requiring...</p>";
        require $file;
    } else {
        echo "<p>File not found!</p>";
    }
});

// Test if we can load a class
try {
    echo "<h2>Testing Router Class</h2>";
    $router = new App\Core\Router();
    echo "<p>Router class loaded successfully!</p>";
} catch (Exception $e) {
    echo "<p>Error loading Router: " . $e->getMessage() . "</p>";
}

// Test if we can load HomeController
try {
    echo "<h2>Testing HomeController Class</h2>";
    $controller = new App\Controllers\HomeController();
    echo "<p>HomeController class loaded successfully!</p>";
} catch (Exception $e) {
    echo "<p>Error loading HomeController: " . $e->getMessage() . "</p>";
}
?>