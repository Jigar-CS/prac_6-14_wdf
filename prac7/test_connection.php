<?php
/**
 * XAMPP Database Connection Test
 * Run this file to test your database connection
 * Access: http://localhost/wdf_code-main/prac7/test_connection.php
 */

echo "<h2>🔧 XAMPP Database Connection Test</h2>";
echo "<hr>";

// Test 1: Check if MySQL extension is loaded
echo "<h3>1. PHP MySQL Extension Check</h3>";
if (extension_loaded('pdo_mysql')) {
    echo "✅ PDO MySQL extension is loaded<br>";
} else {
    echo "❌ PDO MySQL extension is NOT loaded<br>";
    echo "⚠️ Please enable php_pdo_mysql in php.ini<br>";
}

// Test 2: Basic connection test
echo "<h3>2. Basic MySQL Connection Test</h3>";
try {
    $host = "localhost";
    $port = "3306";
    $username = "root";
    $password = "";
    
    echo "📍 Trying to connect to: {$host}:{$port}<br>";
    echo "👤 Username: {$username}<br>";
    echo "🔑 Password: " . (empty($password) ? "(empty - XAMPP default)" : "***") . "<br><br>";
    
    $dsn = "mysql:host={$host};port={$port}";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Successfully connected to MySQL server!<br>";
    
    // Test 3: Check if database exists
    echo "<h3>3. Database Existence Check</h3>";
    $stmt = $pdo->query("SHOW DATABASES LIKE 'login_system'");
    $dbExists = $stmt->fetchColumn();
    
    if ($dbExists) {
        echo "✅ Database 'login_system' exists<br>";
        
        // Test 4: Check tables
        echo "<h3>4. Table Structure Check</h3>";
        $pdo->exec("USE login_system");
        
        $tables = ['users', 'user_sessions', 'login_attempts'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
            if ($stmt->fetchColumn()) {
                echo "✅ Table '{$table}' exists<br>";
                
                // Count records
                $stmt = $pdo->query("SELECT COUNT(*) FROM {$table}");
                $count = $stmt->fetchColumn();
                echo "&nbsp;&nbsp;&nbsp;📊 Records: {$count}<br>";
            } else {
                echo "❌ Table '{$table}' does NOT exist<br>";
            }
        }
        
        // Test 5: Test application connection
        echo "<h3>5. Application Connection Test</h3>";
        require_once 'config/database.php';
        $database = new Database();
        $conn = $database->getConnection();
        
        if ($conn) {
            echo "✅ Application database class works perfectly!<br>";
            
            // Test sample user
            $stmt = $conn->prepare("SELECT username, email FROM users LIMIT 1");
            $stmt->execute();
            $user = $stmt->fetch();
            
            if ($user) {
                echo "✅ Sample user found: {$user['username']} ({$user['email']})<br>";
                echo "🎉 <strong>Everything is working! You can now use the login system.</strong><br>";
            } else {
                echo "⚠️ No users found. You may need to run the setup.sql file.<br>";
            }
        } else {
            echo "❌ Application database connection failed<br>";
        }
        
    } else {
        echo "❌ Database 'login_system' does NOT exist<br>";
        echo "📝 <strong>Action needed:</strong> Run the setup.sql file in phpMyAdmin<br>";
        echo "🌐 Access phpMyAdmin: <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "<br>";
    echo "<h3>🛠️ Troubleshooting Steps:</h3>";
    echo "1. <strong>Start XAMPP:</strong> Open XAMPP Control Panel<br>";
    echo "2. <strong>Start MySQL:</strong> Click 'Start' next to MySQL<br>";
    echo "3. <strong>Check Status:</strong> MySQL should show as 'Running'<br>";
    echo "4. <strong>Check Port:</strong> Default MySQL port should be 3306<br>";
    echo "5. <strong>Access phpMyAdmin:</strong> <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    echo "6. <strong>Import Database:</strong> Run the setup.sql file<br>";
}

echo "<hr>";
echo "<h3>🔗 Quick Links</h3>";
echo "<a href='http://localhost/phpmyadmin/' target='_blank'>📊 phpMyAdmin</a> | ";
echo "<a href='index.php'>🏠 Login Page</a> | ";
echo "<a href='dashboard.php'>📋 Dashboard</a>";

echo "<br><br>";
echo "<small>Generated: " . date('Y-m-d H:i:s') . "</small>";
?>