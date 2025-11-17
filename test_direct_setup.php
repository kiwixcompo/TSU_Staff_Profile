<?php
/**
 * Direct test of profile setup without routing
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

// Set up test user session
$_SESSION['user_id'] = 1; // Change to your test user ID
$_SESSION['csrf_token'] = 'test-token';

// Simulate POST data
$_POST = [
    'csrf_token' => 'test-token',
    'title' => 'Dr.',
    'first_name' => 'Test',
    'middle_name' => '',
    'last_name' => 'User',
    'designation' => 'Lecturer',
    'office_location' => 'Room 101',
    'office_phone' => '08012345678',
    'professional_summary' => 'Test summary',
    'research_interests' => 'Test research',
    'expertise_keywords' => 'Test, Keywords',
    'profile_visibility' => 'public',
    'allow_contact' => '1'
];

$_SERVER['REQUEST_METHOD'] = 'POST';

echo "<h2>Direct Profile Setup Test</h2>";
echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";

// Load required files
require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Controller.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Profile.php';
require_once __DIR__ . '/app/Helpers/FileUploadHelper.php';
require_once __DIR__ . '/app/Controllers/ProfileController.php';

use App\Controllers\ProfileController;

try {
    echo "<h3>Creating ProfileController...</h3>";
    $controller = new ProfileController();
    
    echo "<h3>Calling setup method...</h3>";
    ob_start();
    $controller->setup();
    $output = ob_get_clean();
    
    echo "<h3>Output:</h3>";
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
    
    // Try to decode as JSON
    $json = json_decode($output, true);
    if ($json) {
        echo "<h3>Parsed JSON:</h3>";
        echo "<pre>" . print_r($json, true) . "</pre>";
    } else {
        echo "<p style='color: red;'>Output is not valid JSON!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>ERROR: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
