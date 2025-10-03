<?php
/**
 * XAMPP Connection Test for Practice 10 - Login System
 * Access: http://localhost/wdf_code-main/prac10/test_connection.php
 */

echo "<h2>🔐 XAMPP Practice 10 - Login System Test</h2>";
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
echo "👤 Username: " . DB_USER . "<br>";
echo "🔑 Password: " . (empty(DB_PASS) ? "(empty - XAMPP default)" : "***") . "<br>";
echo "🗄️  Database: " . DB_NAME . "<br><br>";

// Test 3: Database connection
echo "<h3>3. Database Connection Test</h3>";
try {
    if (isset($pdo)) {
        echo "✅ Database connection successful!<br>";
        
        // Check if database exists
        $stmt = $pdo->query("SELECT DATABASE() as current_db");
        $result = $stmt->fetch();
        echo "✅ Current database: " . $result['current_db'] . "<br>";
        
        // Test tables (if they exist)
        echo "<h3>4. Table Structure Check</h3>";
        $tables = ['users', 'login_attempts', 'user_sessions'];
        foreach ($tables as $table) {
            try {
                $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
                if ($stmt->fetchColumn()) {
                    echo "✅ Table '{$table}' exists<br>";
                    
                    $stmt = $pdo->query("SELECT COUNT(*) FROM {$table}");
                    $count = $stmt->fetchColumn();
                    echo "&nbsp;&nbsp;&nbsp;📊 Records: {$count}<br>";
                } else {
                    echo "⚠️  Table '{$table}' does not exist<br>";
                }
            } catch (Exception $e) {
                echo "⚠️  Table '{$table}' check failed: " . $e->getMessage() . "<br>";
            }
        }
        
        echo "<br>🎉 <strong>Practice 10 Login System is ready!</strong><br>";
        
    } else {
        echo "❌ Database connection failed<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Connection error: " . $e->getMessage() . "<br>";
    echo "<h3>🛠️ Troubleshooting Steps:</h3>";
    echo "1. <strong>Start XAMPP:</strong> Open XAMPP Control Panel<br>";
    echo "2. <strong>Start MySQL:</strong> Click 'Start' next to MySQL<br>";
    echo "3. <strong>Create Database:</strong> Access phpMyAdmin and create '{$db_name}' database<br>";
    echo "4. <strong>Run Setup:</strong> The system should auto-create tables<br>";
}

echo "<hr>";
echo "<h3>🔗 Quick Links</h3>";
echo "<a href='http://localhost/phpmyadmin/' target='_blank'>📊 phpMyAdmin</a> | ";
echo "<a href='index.php'>🏠 Login Page</a> | ";
echo "<a href='dashboard.php'>📋 Dashboard</a>";

echo "<br><br>";
echo "<small>Generated: " . date('Y-m-d H:i:s') . "</small>";
?>