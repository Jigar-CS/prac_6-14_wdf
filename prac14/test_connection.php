<?php
/**
 * XAMPP Connection Test for Practice 14 - Admin Dashboard
 * Access: http://localhost/wdf_code-main/prac14/test_connection.php
 */

echo "<h2>⚡ XAMPP Practice 14 - Admin Dashboard Test</h2>";
echo "<hr>";

// Test 1: Check if MySQL extension is loaded
echo "<h3>1. PHP MySQL Extension Check</h3>";
if (extension_loaded('pdo_mysql')) {
    echo "✅ PDO MySQL extension is loaded<br>";
} else {
    echo "❌ PDO MySQL extension is NOT loaded<br>";
}

// Test 2: Configuration check
echo "<h3>2. Configuration Check</h3>";
require_once 'config.php';

echo "📍 Database Host: " . DB_HOST . "<br>";
echo "🔌 Database Port: " . DB_PORT . "<br>";
echo "👤 Username: " . DB_USER . "<br>";
echo "🔑 Password: " . (empty(DB_PASS) ? "(empty - XAMPP default)" : "***") . "<br>";
echo "🗄️  Database: " . DB_NAME . "<br><br>";

// Test 3: Database connection
echo "<h3>3. Database Connection Test</h3>";
try {
    $db = Database::getInstance()->getConnection();
    if ($db) {
        echo "✅ Database connection successful!<br>";
        
        // Check database
        $stmt = $db->query("SELECT DATABASE() as current_db");
        $result = $stmt->fetch();
        echo "✅ Current database: " . $result['current_db'] . "<br>";
        
        // Test admin tables
        echo "<h3>4. Admin Dashboard Tables Check</h3>";
        $tables = ['users', 'user_roles', 'permissions', 'user_permissions', 'activity_logs', 'system_settings'];
        foreach ($tables as $table) {
            try {
                $stmt = $db->query("SHOW TABLES LIKE '{$table}'");
                if ($stmt->fetchColumn()) {
                    echo "✅ Table '{$table}' exists<br>";
                    
                    $stmt = $db->query("SELECT COUNT(*) FROM {$table}");
                    $count = $stmt->fetchColumn();
                    echo "&nbsp;&nbsp;&nbsp;📊 Records: {$count}<br>";
                } else {
                    echo "⚠️  Table '{$table}' does not exist<br>";
                }
            } catch (Exception $e) {
                echo "⚠️  Table '{$table}' check failed<br>";
            }
        }
        
        // Test admin users
        try {
            $stmt = $db->prepare("SELECT u.username, u.email, r.role_name FROM users u LEFT JOIN user_roles r ON u.role_id = r.id LIMIT 3");
            $stmt->execute();
            $users = $stmt->fetchAll();
            
            if ($users) {
                echo "<br>✅ Admin users found:<br>";
                foreach ($users as $user) {
                    $role = $user['role_name'] ?? 'No Role';
                    echo "&nbsp;&nbsp;&nbsp;👑 {$user['username']} ({$role}) - {$user['email']}<br>";
                }
                echo "<br>🎉 <strong>Practice 14 Admin Dashboard is ready!</strong><br>";
            } else {
                echo "<br>⚠️  No admin users found. System may need initialization.<br>";
            }
        } catch (Exception $e) {
            echo "<br>⚠️  Admin users check failed<br>";
        }
        
    } else {
        echo "❌ Database connection failed<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Connection error: " . $e->getMessage() . "<br>";
    echo "<h3>🛠️ Troubleshooting Steps:</h3>";
    echo "1. <strong>Start XAMPP:</strong> Open XAMPP Control Panel<br>";
    echo "2. <strong>Start MySQL:</strong> Click 'Start' next to MySQL<br>";
    echo "3. <strong>Check Database:</strong> Access phpMyAdmin<br>";
    echo "4. <strong>Initialize System:</strong> The system should auto-create admin tables<br>";
}

echo "<hr>";
echo "<h3>🔗 Quick Links</h3>";
echo "<a href='http://localhost/phpmyadmin/' target='_blank'>📊 phpMyAdmin</a> | ";
echo "<a href='index.php'>🏠 Admin Login</a> | ";
echo "<a href='dashboard.php'>📋 Admin Dashboard</a> | ";
echo "<a href='users.php'>👥 User Management</a>";

echo "<br><br>";
echo "<h3>📋 Default Admin Credentials (if available)</h3>";
echo "<strong>Super Admin:</strong> admin / admin123<br>";
echo "<strong>Manager:</strong> manager / manager123<br>";
echo "<strong>User:</strong> user / user123<br>";

echo "<br><br>";
echo "<small>Generated: " . date('Y-m-d H:i:s') . "</small>";
?>