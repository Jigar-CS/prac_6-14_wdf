<?php
/**
 * XAMPP Connection Test for Practice 11 - Student Management System
 * Access: http://localhost/wdf_code-main/prac11/test_connection.php
 */

echo "<h2>🎓 XAMPP Practice 11 - Student Management System Test</h2>";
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
    $stmt = $pdo->query("SHOW DATABASES LIKE 'student_db'");
    $dbExists = $stmt->fetchColumn();
    
    if ($dbExists) {
        echo "✅ Database 'student_db' exists<br>";
        
        // Test 4: Check tables
        echo "<h3>4. Student Management Table Structure Check</h3>";
        $pdo->exec("USE student_db");
        
        $tables = ['departments', 'students'];
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
            if ($stmt->fetchColumn()) {
                echo "✅ Table '{$table}' exists<br>";
                
                // Count records
                $stmt = $pdo->query("SELECT COUNT(*) FROM {$table}");
                $count = $stmt->fetchColumn();
                echo "&nbsp;&nbsp;&nbsp;📊 Records: {$count}<br>";
                
                // Show sample data
                if ($table == 'departments' && $count > 0) {
                    $stmt = $pdo->query("SELECT name, code FROM departments LIMIT 3");
                    $depts = $stmt->fetchAll();
                    echo "&nbsp;&nbsp;&nbsp;📚 Sample departments:<br>";
                    foreach ($depts as $dept) {
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;• {$dept['name']} ({$dept['code']})<br>";
                    }
                }
                
                if ($table == 'students' && $count > 0) {
                    $stmt = $pdo->query("SELECT s.first_name, s.last_name, s.student_id, d.name as dept_name FROM students s JOIN departments d ON s.department_id = d.id LIMIT 3");
                    $students = $stmt->fetchAll();
                    echo "&nbsp;&nbsp;&nbsp;👨‍🎓 Sample students:<br>";
                    foreach ($students as $student) {
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;• {$student['first_name']} {$student['last_name']} ({$student['student_id']}) - {$student['dept_name']}<br>";
                    }
                }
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
            echo "🎉 <strong>Everything is working! Student Management System is ready to use.</strong><br>";
        } else {
            echo "❌ Application database connection failed<br>";
        }
        
    } else {
        echo "❌ Database 'student_db' does NOT exist<br>";
        echo "📝 <strong>Action needed:</strong> Run the students.sql file in phpMyAdmin<br>";
        echo "🌐 Access phpMyAdmin: <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "<br>";
    echo "<h3>🛠️ XAMPP Troubleshooting Steps:</h3>";
    echo "1. <strong>Start XAMPP:</strong> Open XAMPP Control Panel<br>";
    echo "2. <strong>Start MySQL:</strong> Click 'Start' next to MySQL<br>";
    echo "3. <strong>Check Status:</strong> MySQL should show as 'Running'<br>";
    echo "4. <strong>Access phpMyAdmin:</strong> <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a><br>";
    echo "5. <strong>Import Database:</strong> Import the students.sql file<br>";
}

echo "<hr>";
echo "<h3>🔗 Quick Links</h3>";
echo "<a href='http://localhost/phpmyadmin/' target='_blank'>📊 phpMyAdmin</a> | ";
echo "<a href='index.php'>🏠 Student Portal</a> | ";
echo "<a href='students.php'>👨‍🎓 Students List</a> | ";
echo "<a href='add_student.php'>➕ Add Student</a>";

echo "<br><br>";
echo "<h3>📋 Sample Test Data</h3>";
echo "<strong>Departments:</strong> Computer Science (CS), Information Technology (IT), etc.<br>";
echo "<strong>Students:</strong> STU001-STU010 with various departments<br>";

echo "<br><br>";
echo "<small>Generated: " . date('Y-m-d H:i:s') . "</small>";
?>