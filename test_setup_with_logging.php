<?php
/**
 * Test setup with full error logging
 */

// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');

// Start output buffering to catch any output
ob_start();

session_start();

// Set test user
$_SESSION['user_id'] = 2; // Use a user ID that doesn't have a profile yet
$_SESSION['csrf_token'] = 'test-token';

// Simulate POST
$_POST = [
    'csrf_token' => 'test-token',
    'title' => 'Dr.',
    'first_name' => 'New',
    'middle_name' => '',
    'last_name' => 'User',
    'designation' => 'Senior Lecturer',
    'office_location' => '',
    'office_phone' => '',
    'professional_summary' => '',
    'research_interests' => '',
    'expertise_keywords' => '',
    'profile_visibility' => 'public',
    'allow_contact' => '1'
];

$_SERVER['REQUEST_METHOD'] = 'POST';

echo "=== Profile Setup Test with Full Logging ===\n\n";

// Load files
require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Controller.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Profile.php';
require_once __DIR__ . '/app/Helpers/FileUploadHelper.php';
require_once __DIR__ . '/app/Controllers/ProfileController.php';

use App\Core\Database;
use App\Controllers\ProfileController;

// Check user first
$db = Database::getInstance();
$user = $db->fetch("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

if (!$user) {
    echo "ERROR: User ID {$_SESSION['user_id']} not found!\n";
    echo "Please change the user_id in this script to a valid user.\n";
    exit;
}

echo "User found:\n";
echo "  ID: {$user['id']}\n";
echo "  Email: {$user['email']}\n";
echo "  Status: {$user['account_status']}\n";
echo "  Email Verified: " . ($user['email_verified'] ? 'Yes' : 'No') . "\n\n";

// Check if profile exists
$profile = $db->fetch("SELECT * FROM profiles WHERE user_id = ?", [$_SESSION['user_id']]);
if ($profile) {
    echo "WARNING: Profile already exists for this user!\n";
    echo "Profile ID: {$profile['id']}\n\n";
}

echo "Calling ProfileController->setup()...\n\n";

try {
    $controller = new ProfileController();
    
    // Capture output
    ob_start();
    $controller->setup();
    $output = ob_get_clean();
    
    echo "=== OUTPUT ===\n";
    echo $output . "\n";
    
    // Try to parse as JSON
    $json = json_decode($output, true);
    if ($json) {
        echo "\n=== PARSED JSON ===\n";
        print_r($json);
    } else {
        echo "\n=== JSON PARSE ERROR ===\n";
        echo "Error: " . json_last_error_msg() . "\n";
    }
    
} catch (Exception $e) {
    echo "=== EXCEPTION ===\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack Trace:\n" . $e->getTraceAsString() . "\n";
}

// Get any buffered output
$extraOutput = ob_get_clean();
if ($extraOutput) {
    echo "\n=== EXTRA OUTPUT ===\n";
    echo $extraOutput . "\n";
}
