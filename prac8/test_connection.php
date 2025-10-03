<?php
/**
 * XAMPP Event Management Database Connection Test
 * Run this file to test your prac8 database connection
 * Access: http://localhost/wdf_code-main/prac8/test_connection.php
 */

echo "<h2>🎯 XAMPP Event Management - Database Connection Test</h2>";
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
    $stmt = $pdo->query("SHOW DATABASES LIKE 'event_management'");
    $dbExists = $stmt->fetchColumn();
    
    if ($dbExists) {
        echo "✅ Database 'event_management' exists<br>";
        
        // Test 4: Check tables
        echo "<h3>4. Event Management Table Structure Check</h3>";
        $pdo->exec("USE event_management");
        
        $tables = ['users', 'events', 'event_registrations'];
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
        echo "<h3>5. Application Config Test</h3>";
        require_once 'config.php';
        $database = new Database();
        $conn = $database->getConnection();
        
        if ($conn) {
            echo "✅ Application database class works perfectly!<br>";
            
            // Test sample users
            $stmt = $conn->prepare("SELECT username, email, full_name FROM users LIMIT 3");
            $stmt->execute();
            $users = $stmt->fetchAll();
            
            if ($users) {
                echo "✅ Sample users found:<br>";
                foreach ($users as $user) {
                    echo "&nbsp;&nbsp;&nbsp;👤 {$user['username']} - {$user['full_name']} ({$user['email']})<br>";
                }
                
                // Test events
                $stmt = $conn->prepare("SELECT title, event_date, location FROM events LIMIT 3");
                $stmt->execute();
                $events = $stmt->fetchAll();
                
                if ($events) {
                    echo "<br>✅ Sample events found:<br>";
                    foreach ($events as $event) {
                        echo "&nbsp;&nbsp;&nbsp;📅 {$event['title']} - {$event['event_date']} at {$event['location']}<br>";
                    }
                    echo "<br>🎉 <strong>Everything is working! Event Management System is ready to use.</strong><br>";
                } else {
                    echo "<br>⚠️ No events found. Database may need sample data.<br>";
                }
            } else {
                echo "⚠️ No users found. You may need to run the database_schema.sql file.<br>";
            }
        } else {
            echo "❌ Application database connection failed<br>";
        }
        
        // Test 6: Check if view exists
        echo "<h3>6. Database View Check</h3>";
        $stmt = $pdo->query("SHOW TABLES LIKE 'event_summary'");
        if ($stmt->fetchColumn()) {
            echo "✅ Event summary view exists<br>";
            
            // Test the view
            $stmt = $pdo->query("SELECT COUNT(*) FROM event_summary");
            $viewCount = $stmt->fetchColumn();
            echo "&nbsp;&nbsp;&nbsp;📊 Events in summary view: {$viewCount}<br>";
        } else {
            echo "⚠️ Event summary view does not exist<br>";
        }
        
    } else {
        echo "❌ Database 'event_management' does NOT exist<br>";
        echo "📝 <strong>Action needed:</strong> Run the database_schema.sql file in phpMyAdmin<br>";
        echo "🌐 Access phpMyAdmin: <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "<br>";
    echo "<h3>🛠️ XAMPP Troubleshooting Steps:</h3>";
    echo "1. <strong>Start XAMPP:</strong> Open XAMPP Control Panel<br>";
    echo "2. <strong>Start MySQL:</strong> Click 'Start' next to MySQL<br>";
    echo "3. <strong>Check Status:</strong> MySQL should show as 'Running'<br>";
    echo "4. <strong>Check Port:</strong> Default MySQL port should be 3306<br>";
    echo "5. <strong>Access phpMyAdmin:</strong> <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    echo "6. <strong>Import Database:</strong> Import the database_schema.sql file<br>";
}

echo "<hr>";
echo "<h3>🔗 Quick Links</h3>";
echo "<a href='http://localhost/phpmyadmin/' target='_blank'>📊 phpMyAdmin</a> | ";
echo "<a href='index.php'>🏠 Event Portal</a> | ";
echo "<a href='events.php'>📅 Events List</a> | ";
echo "<a href='login.php'>🔐 Login</a>";

echo "<br><br>";
echo "<h3>📋 Test Credentials</h3>";
echo "<strong>Admin:</strong> admin / password123<br>";
echo "<strong>User 1:</strong> john_doe / password123<br>";
echo "<strong>User 2:</strong> jane_smith / password123<br>";

echo "<br><br>";
echo "<small>Generated: " . date('Y-m-d H:i:s') . "</small>";
?>