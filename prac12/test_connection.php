<?php
/**
 * XAMPP Connection Test for Practice 12 - Event Management System
 * Access: http://localhost/wdf_code-main/prac12/test_connection.php
 */

echo "<h2>📅 XAMPP Practice 12 - Event Management System Test</h2>";
echo "<hr>";

// Test 1: Check if MySQL extension is loaded
echo "<h3>1. PHP MySQL Extension Check</h3>";
if (extension_loaded('pdo_mysql')) {
    echo "✅ PDO MySQL extension is loaded<br>";
} else {
    echo "❌ PDO MySQL extension is NOT loaded<br>";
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
    $stmt = $pdo->query("SHOW DATABASES LIKE 'event_management_prac12'");
    $dbExists = $stmt->fetchColumn();
    
    if ($dbExists) {
        echo "✅ Database 'event_management_prac12' exists<br>";
        
        // Test 4: Check tables and views
        echo "<h3>4. Event Management Table Structure Check</h3>";
        $pdo->exec("USE event_management_prac12");
        
        $tables = ['events'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
            if ($stmt->fetchColumn()) {
                echo "✅ Table '{$table}' exists<br>";
                
                // Count records
                $stmt = $pdo->query("SELECT COUNT(*) FROM {$table}");
                $count = $stmt->fetchColumn();
                echo "&nbsp;&nbsp;&nbsp;📊 Records: {$count}<br>";
                
                // Show sample events
                if ($count > 0) {
                    $stmt = $pdo->query("SELECT title, event_date, location, status FROM events ORDER BY event_date LIMIT 3");
                    $events = $stmt->fetchAll();
                    echo "&nbsp;&nbsp;&nbsp;🎯 Sample events:<br>";
                    foreach ($events as $event) {
                        $statusIcon = $event['status'] == 'open' ? '🟢' : '🔴';
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{$statusIcon} {$event['title']} - {$event['event_date']} at {$event['location']}<br>";
                    }
                }
            } else {
                echo "❌ Table '{$table}' does NOT exist<br>";
            }
        }
        
        // Check views
        echo "<h3>5. Event Management Views Check</h3>";
        $views = ['upcoming_events', 'open_events', 'closed_events', 'event_stats'];
        foreach ($views as $view) {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$view}'");
            if ($stmt->fetchColumn()) {
                echo "✅ View '{$view}' exists<br>";
                
                if ($view == 'event_stats') {
                    $stmt = $pdo->query("SELECT * FROM event_stats");
                    $stats = $stmt->fetch();
                    if ($stats) {
                        echo "&nbsp;&nbsp;&nbsp;📈 Total Events: {$stats['total_events']}, Open: {$stats['open_events']}, Closed: {$stats['closed_events']}<br>";
                    }
                }
            } else {
                echo "⚠️  View '{$view}' does not exist<br>";
            }
        }
        
        // Test 6: Test application connection
        echo "<h3>6. Application Config Test</h3>";
        require_once 'config.php';
        $database = new Database();
        $conn = $database->getConnection();
        
        if ($conn) {
            echo "✅ Application database class works perfectly!<br>";
            echo "🎉 <strong>Everything is working! Event Management System is ready to use.</strong><br>";
        } else {
            echo "❌ Application database connection failed<br>";
        }
        
    } else {
        echo "❌ Database 'event_management_prac12' does NOT exist<br>";
        echo "📝 <strong>Action needed:</strong> Run the events_dump.sql file in phpMyAdmin<br>";
        echo "🌐 Access phpMyAdmin: <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "<br>";
    echo "<h3>🛠️ XAMPP Troubleshooting Steps:</h3>";
    echo "1. <strong>Start XAMPP:</strong> Open XAMPP Control Panel<br>";
    echo "2. <strong>Start MySQL:</strong> Click 'Start' next to MySQL<br>";
    echo "3. <strong>Check Status:</strong> MySQL should show as 'Running'<br>";
    echo "4. <strong>Access phpMyAdmin:</strong> <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    echo "5. <strong>Import Database:</strong> Import the events_dump.sql file<br>";
}

echo "<hr>";
echo "<h3>🔗 Quick Links</h3>";
echo "<a href='http://localhost/phpmyadmin/' target='_blank'>📊 phpMyAdmin</a> | ";
echo "<a href='index.php'>🏠 Event Portal</a> | ";
echo "<a href='events.php'>📅 Events List</a> | ";
echo "<a href='create_event.php'>➕ Create Event</a>";

echo "<br><br>";
echo "<h3>📋 Sample Test Data</h3>";
echo "<strong>Events:</strong> Tech conferences, workshops, seminars<br>";
echo "<strong>Features:</strong> CRUD operations, search, filtering, event status management<br>";

echo "<br><br>";
echo "<small>Generated: " . date('Y-m-d H:i:s') . "</small>";
?>