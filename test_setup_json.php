<?php
/**
 * Test JSON response for profile setup
 */

// Simulate the setup process
session_start();

// Clean output buffer
while (ob_get_level()) {
    ob_end_clean();
}
ob_start();

echo "Testing JSON response...\n";

// Simulate successful response
ob_end_clean();
header('Content-Type: application/json');
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Test successful',
    'redirect' => 'dashboard'
]);
exit;
