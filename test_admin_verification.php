<?php
/**
 * Test Admin User Verification Features
 */

require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

$db = Database::getInstance();

echo "=== Testing Admin User Verification Features ===\n\n";

// Test 1: Check unverified users
echo "1. Checking for unverified users...\n";
$unverified = $db->fetchAll("
    SELECT u.id, u.email, u.email_verified, u.account_status, 
           p.first_name, p.last_name
    FROM users u
    LEFT JOIN profiles p ON u.id = p.user_id
    WHERE u.email_verified = 0
    LIMIT 5
");

if (empty($unverified)) {
    echo "   ✓ No unverified users found (or all users are verified)\n\n";
} else {
    echo "   Found " . count($unverified) . " unverified user(s):\n";
    foreach ($unverified as $user) {
        $name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
        echo "   - ID: {$user['id']}, Email: {$user['email']}, Name: " . ($name ?: 'No name') . "\n";
    }
    echo "\n";
}

// Test 2: Check users by status and verification
echo "2. User statistics by status and verification:\n";
$stats = [
    'total' => $db->fetch("SELECT COUNT(*) as count FROM users")['count'],
    'verified' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE email_verified = 1")['count'],
    'unverified' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE email_verified = 0")['count'],
    'active_verified' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE account_status = 'active' AND email_verified = 1")['count'],
    'active_unverified' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE account_status = 'active' AND email_verified = 0")['count'],
    'pending_verified' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE account_status = 'pending' AND email_verified = 1")['count'],
    'pending_unverified' => $db->fetch("SELECT COUNT(*) as count FROM users WHERE account_status = 'pending' AND email_verified = 0")['count'],
];

echo "   Total Users: {$stats['total']}\n";
echo "   Verified: {$stats['verified']}\n";
echo "   Unverified: {$stats['unverified']}\n";
echo "   Active + Verified: {$stats['active_verified']}\n";
echo "   Active + Unverified: {$stats['active_unverified']}\n";
echo "   Pending + Verified: {$stats['pending_verified']}\n";
echo "   Pending + Unverified: {$stats['pending_unverified']}\n\n";

// Test 3: Check activity logs for verification actions
echo "3. Recent verification activity logs:\n";
$verificationLogs = $db->fetchAll("
    SELECT al.*, u.email
    FROM activity_logs al
    LEFT JOIN users u ON al.user_id = u.id
    WHERE al.action LIKE '%verified%'
    ORDER BY al.created_at DESC
    LIMIT 5
");

if (empty($verificationLogs)) {
    echo "   No verification activity logs found yet\n\n";
} else {
    foreach ($verificationLogs as $log) {
        $details = json_decode($log['details'], true);
        echo "   - Action: {$log['action']}\n";
        echo "     By: " . ($log['email'] ?? 'System') . "\n";
        echo "     Date: {$log['created_at']}\n";
        if (isset($details['verified_by'])) {
            echo "     Verified by: {$details['verified_by']}\n";
        }
        echo "\n";
    }
}

// Test 4: Simulate verification (dry run)
if (!empty($unverified)) {
    echo "4. Simulation: What would happen if we verify first unverified user?\n";
    $testUser = $unverified[0];
    echo "   User ID: {$testUser['id']}\n";
    echo "   Email: {$testUser['email']}\n";
    echo "   Current status: email_verified = 0\n";
    echo "   After verification: email_verified = 1, verification_code = NULL\n";
    echo "   Activity log would record: 'user_email_verified_manually' by admin\n\n";
} else {
    echo "4. No unverified users to simulate verification\n\n";
}

echo "=== Test Complete ===\n";
echo "\nTo manually verify a user via admin panel:\n";
echo "1. Log in as admin\n";
echo "2. Go to Admin > Users Management\n";
echo "3. Look for users with 'Unverified' badge\n";
echo "4. Click the envelope icon to verify\n";
echo "5. Or use filters and bulk verify multiple users\n";
