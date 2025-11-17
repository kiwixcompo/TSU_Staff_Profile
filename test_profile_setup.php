<?php
/**
 * Test Profile Setup Endpoint
 */

// Simulate the setup request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['CONTENT_TYPE'] = 'application/x-www-form-urlencoded';

// Start session
session_start();

// Set up a test user session
$_SESSION['user_id'] = 2; // Use an existing user ID
$_SESSION['csrf_token'] = 'test_token';

// Simulate POST data
$_POST = [
    'csrf_token' => 'test_token',
    'title' => 'Dr.',
    'first_name' => 'Test',
    'last_name' => 'User',
    'middle_name' => '',
    'designation' => 'Lecturer',
    'office_location' => 'Block A',
    'office_phone' => '08012345678',
    'professional_summary' => 'Test summary',
    'research_interests' => 'Test interests',
    'expertise_keywords' => 'Test, Keywords',
    'profile_visibility' => 'public',
    'allow_contact' => '1',
];

// Set registration data
$_SESSION['registration_data'] = [
    'faculty' => 'Faculty of Science',
    'department' => 'Computer Science'
];

echo "Testing profile setup endpoint...\n\n";

// Include the router
require_once __DIR__ . '/public/index.php';
