<?php
/**
 * Test profile setup POST
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

// Simulate logged in user
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // Use your test user ID
    echo "<p>Set session user_id to 1</p>";
}

require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Models/Profile.php';
require_once __DIR__ . '/app/Helpers/FileUploadHelper.php';

use App\Core\Database;
use App\Models\Profile;

$db = Database::getInstance();
$profileModel = new Profile();

echo "<h2>Profile Setup POST Test</h2>";

// Simulate POST data
$testData = [
    'user_id' => $_SESSION['user_id'],
    'title' => 'Dr.',
    'first_name' => 'Test',
    'middle_name' => 'Middle',
    'last_name' => 'User',
    'faculty' => 'Faculty of Science',
    'department' => 'Computer Science',
    'designation' => 'Lecturer',
    'office_location' => 'Room 101',
    'office_phone' => '08012345678',
    'professional_summary' => 'Test summary',
    'research_interests' => 'Test interests',
    'expertise_keywords' => 'Test, Keywords',
    'profile_visibility' => 'public',
    'allow_contact' => 1,
    'profile_slug' => 'test-user-' . time(),
];

echo "<h3>Test Data:</h3>";
echo "<pre>" . print_r($testData, true) . "</pre>";

try {
    echo "<h3>Attempting to create profile...</h3>";
    $profileId = $profileModel->create($testData);
    
    if ($profileId) {
        echo "<p style='color: green;'>SUCCESS! Profile created with ID: $profileId</p>";
        
        // Fetch the created profile
        $profile = $db->fetch("SELECT * FROM profiles WHERE id = ?", [$profileId]);
        echo "<h3>Created Profile:</h3>";
        echo "<pre>" . print_r($profile, true) . "</pre>";
        
        // Clean up
        echo "<p>Cleaning up test profile...</p>";
        $db->delete('profiles', 'id = ?', [$profileId]);
        echo "<p style='color: green;'>Test profile deleted</p>";
    } else {
        echo "<p style='color: red;'>FAILED: Profile creation returned false/0</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>ERROR: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
