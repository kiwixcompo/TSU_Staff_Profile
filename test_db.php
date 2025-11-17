<?php
/**
 * Database Connection Test
 */

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

echo "<h1>Database Connection Test</h1>";

// Test basic PDO connection
try {
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $port = $_ENV['DB_PORT'] ?? '3306';
    $database = $_ENV['DB_DATABASE'] ?? 'tsu_staff_portal';
    $username = $_ENV['DB_USERNAME'] ?? 'root';
    $password = $_ENV['DB_PASSWORD'] ?? '';

    echo "<h2>Connection Details:</h2>";
    echo "<p><strong>Host:</strong> {$host}</p>";
    echo "<p><strong>Port:</strong> {$port}</p>";
    echo "<p><strong>Database:</strong> {$database}</p>";
    echo "<p><strong>Username:</strong> {$username}</p>";
    echo "<p><strong>Password:</strong> " . (empty($password) ? '(empty)' : '(set)') . "</p>";

    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    
    echo "<h2>Testing Connection...</h2>";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>✅ Database Connection Successful!</h3>";
    echo "</div>";

    // Test if tables exist
    echo "<h2>Checking Tables:</h2>";
    $tables = ['users', 'profiles', 'education', 'experience', 'publications', 'skills', 'certifications', 'awards', 'memberships', 'activity_logs'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$table}");
            $result = $stmt->fetch();
            echo "<p>✅ <strong>{$table}</strong>: {$result['count']} records</p>";
        } catch (PDOException $e) {
            echo "<p>❌ <strong>{$table}</strong>: Table not found or error - " . $e->getMessage() . "</p>";
        }
    }

    // Test sample data
    echo "<h2>Sample Data Check:</h2>";
    try {
        $stmt = $pdo->query("SELECT u.email, p.first_name, p.last_name FROM users u LEFT JOIN profiles p ON u.id = p.user_id LIMIT 5");
        $users = $stmt->fetchAll();
        
        if (empty($users)) {
            echo "<p>No users found in database.</p>";
        } else {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>Email</th><th>First Name</th><th>Last Name</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['first_name'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($user['last_name'] ?? 'N/A') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } catch (PDOException $e) {
        echo "<p>Error fetching sample data: " . $e->getMessage() . "</p>";
    }

} catch (PDOException $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>❌ Database Connection Failed!</h3>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
    
    echo "<h2>Troubleshooting Steps:</h2>";
    echo "<ol>";
    echo "<li>Make sure MySQL/MariaDB is running</li>";
    echo "<li>Check if the database '{$database}' exists</li>";
    echo "<li>Verify username and password are correct</li>";
    echo "<li>Run the setup_database.sql script to create tables</li>";
    echo "</ol>";
}

echo "<hr>";
echo "<p><a href='/'>← Back to Homepage</a> | <a href='/debug.php'>Debug Info</a></p>";
?>