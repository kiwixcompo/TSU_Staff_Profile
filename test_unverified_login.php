<?php
/**
 * Test Script: Unverified User Login Flow
 * 
 * This script demonstrates what happens when an unverified user tries to login
 */

require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

$db = Database::getInstance();

echo "<h1>Unverified User Login Flow Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; }
    .step { background: #f0f9ff; padding: 15px; margin: 10px 0; border-left: 4px solid #1e40af; }
    .code { background: #f5f5f5; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
    .success { background: #d1fae5; border-left-color: #10b981; }
    .info { background: #fef3c7; border-left-color: #f59e0b; }
</style>";

try {
    // Find an unverified user
    $unverifiedUser = $db->fetch(
        "SELECT * FROM users WHERE email_verified = 0 LIMIT 1"
    );
    
    if ($unverifiedUser) {
        echo "<div class='step success'>";
        echo "<h3>✅ Found Unverified User</h3>";
        echo "<p><strong>Email:</strong> {$unverifiedUser['email']}</p>";
        echo "<p><strong>Status:</strong> Email Not Verified</p>";
        echo "<p><strong>Current Code:</strong> " . ($unverifiedUser['verification_code'] ?? 'None') . "</p>";
        echo "</div>";
        
        echo "<div class='step info'>";
        echo "<h3>📋 What Happens When This User Tries to Login:</h3>";
        echo "<ol>";
        echo "<li>User enters email and password on login page</li>";
        echo "<li>System validates credentials ✓</li>";
        echo "<li>System detects email is NOT verified</li>";
        echo "<li>System generates NEW 6-digit verification code</li>";
        echo "<li>System updates database with new code (valid 24 hours)</li>";
        echo "<li>System sends email with new code</li>";
        echo "<li><strong>User is immediately redirected to:</strong> <code class='code'>/verify-email?email={$unverifiedUser['email']}&new_code=1</code></li>";
        echo "<li>Verification page shows green alert: <em>'New Code Sent! A fresh verification code has been sent to {$unverifiedUser['email']}'</em></li>";
        echo "<li>User enters the new code and gets verified</li>";
        echo "</ol>";
        echo "</div>";
        
        echo "<div class='step'>";
        echo "<h3>🧪 Test This Flow:</h3>";
        echo "<ol>";
        echo "<li>Go to <a href='/tsu_spp/public/login'>/login</a></li>";
        echo "<li>Enter: <code class='code'>{$unverifiedUser['email']}</code></li>";
        echo "<li>Enter the correct password</li>";
        echo "<li>Click 'Sign In'</li>";
        echo "<li>You should be immediately redirected to the verification page</li>";
        echo "<li>Check your email for the NEW verification code</li>";
        echo "</ol>";
        echo "</div>";
        
    } else {
        echo "<div class='step info'>";
        echo "<h3>ℹ️ No Unverified Users Found</h3>";
        echo "<p>All users in the database have verified emails.</p>";
        echo "<p>To test this feature:</p>";
        echo "<ol>";
        echo "<li>Register a new account at <a href='/tsu_spp/public/register'>/register</a></li>";
        echo "<li>Don't verify the email (close the page)</li>";
        echo "<li>Try to login with that account</li>";
        echo "<li>You'll be redirected to verification page with a new code</li>";
        echo "</ol>";
        echo "</div>";
    }
    
    // Show all users and their verification status
    $allUsers = $db->fetchAll("SELECT email, email_verified, verification_code, verification_expires FROM users ORDER BY created_at DESC LIMIT 10");
    
    echo "<div class='step'>";
    echo "<h3>📊 Recent Users (Verification Status)</h3>";
    echo "<table border='1' cellpadding='10' style='width: 100%; border-collapse: collapse;'>";
    echo "<tr style='background: #f5f5f5;'>";
    echo "<th>Email</th>";
    echo "<th>Verified</th>";
    echo "<th>Has Code</th>";
    echo "<th>Code Expires</th>";
    echo "</tr>";
    
    foreach ($allUsers as $user) {
        $verified = $user['email_verified'] ? '✅ Yes' : '❌ No';
        $hasCode = $user['verification_code'] ? '✓' : '✗';
        $expires = $user['verification_expires'] ?? 'N/A';
        
        echo "<tr>";
        echo "<td>{$user['email']}</td>";
        echo "<td>{$verified}</td>";
        echo "<td>{$hasCode}</td>";
        echo "<td>{$expires}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='step' style='background: #fee; border-left-color: #f00;'>";
    echo "<h3>❌ Error</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='/tsu_spp/public/'>← Back to Homepage</a> | ";
echo "<a href='/tsu_spp/public/login'>Go to Login</a> | ";
echo "<a href='/tsu_spp/public/register'>Register New Account</a></p>";
