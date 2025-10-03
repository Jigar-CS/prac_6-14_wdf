<?php
// Test Practice 12 configuration
echo "<h2>🧪 Practice 12 Configuration Test</h2>";
echo "<p>Testing database connection and setup...</p>";

try {
    require_once 'config.php';
    
    echo "<div style='background: #d1edff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "✅ Config file loaded successfully<br>";
    
    $database = new Database();
    $connection = $database->getConnection();
    
    if ($connection) {
        echo "✅ Database connection established<br>";
        echo "✅ Database: event_management_prac12<br>";
        
        // Test if events table exists
        $stmt = $connection->query("SHOW TABLES LIKE 'events'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Events table exists<br>";
            
            // Count events
            $stmt = $connection->query("SELECT COUNT(*) as count FROM events");
            $result = $stmt->fetch();
            echo "✅ Sample events loaded: " . $result['count'] . " events<br>";
        } else {
            echo "❌ Events table not found<br>";
        }
    } else {
        echo "❌ Database connection failed<br>";
    }
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "❌ Error: " . htmlspecialchars($e->getMessage());
    echo "</div>";
}

echo "<p><a href='index.php'>← Back to Practice 12 Main Page</a></p>";
?>