<?php
/**
 * Test login without CSRF validation
 */

echo "Testing login without CSRF validation...\n";

$postData = http_build_query([
    'email' => 'williams.o@tsuniversity.edu.ng',
    'password' => 'Test123!'
]);

$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => $postData,
        'timeout' => 10,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents('http://localhost/tsu_spp/public/login', false, $context);

if (isset($http_response_header)) {
    $statusLine = $http_response_header[0];
    echo "Response: $statusLine\n";
    
    if (strpos($statusLine, '200') !== false) {
        echo "✅ 200 OK - Login working without CSRF!\n";
        
        $jsonData = json_decode($response, true);
        if ($jsonData) {
            echo "JSON Response:\n";
            print_r($jsonData);
        }
    } else {
        echo "❌ Still getting error: $statusLine\n";
        if ($response) {
            echo "Response body: " . substr($response, 0, 300) . "\n";
        }
    }
}

echo "\nIf this works, the issue is CSRF token validation.\n";
echo "If this still fails, there's another issue in the login method.\n";
?>