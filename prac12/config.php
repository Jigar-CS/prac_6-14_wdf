<?php
// XAMPP Database configuration for Practice 12 - Event Management CRUD System
class Database {
    private $host = "localhost";
    private $port = "3306"; // XAMPP default port
    private $db_name = "event_management_prac12";
    private $username = "root";
    private $password = ""; // XAMPP default password (empty)
    private $conn = null;

    public function getConnection() {
        if ($this->conn === null) {
            try {
                // First try to connect to the specific database
                $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->username, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
                
            } catch (PDOException $exception) {
                try {
                    // If database doesn't exist, create it
                    $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";charset=utf8mb4";
                    $this->conn = new PDO($dsn, $this->username, $this->password);
                    $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    // Create database
                    $this->conn->exec("CREATE DATABASE IF NOT EXISTS `" . $this->db_name . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    
                    // Connect to the created database
                    $this->conn = new PDO(
                        "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                        $this->username,
                        $this->password
                    );
                    $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                    $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
                    
                    // Create tables
                    $this->createTables();
                    
                } catch (PDOException $e) {
                    // Enhanced error handling for XAMPP
                    error_log("Database Connection Error: " . $e->getMessage());
                    echo "<div style='background: #f8d7da; color: #721c24; padding: 20px; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;'>";
                    echo "<h3>🚨 Database Connection Error</h3>";
                    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
                    echo "<h4>XAMPP Troubleshooting for Event Management:</h4>";
                    echo "<ol>";
                    echo "<li>Ensure XAMPP Control Panel shows MySQL as 'Running'</li>";
                    echo "<li>Check if 'event_management_prac12' database exists in phpMyAdmin</li>";
                    echo "<li>Run the events_dump.sql file first</li>";
                    echo "<li>Access phpMyAdmin: <a href='http://localhost/phpmyadmin/' target='_blank'>http://localhost/phpmyadmin/</a></li>";
                    echo "</ol>";
                    echo "</div>";
                    die();
                }
            }
        }
        return $this->conn;
    }
    
    private function createTables() {
        $sql = "
        -- Table structure for table events
        CREATE TABLE IF NOT EXISTS events (
            id int(11) NOT NULL AUTO_INCREMENT,
            title varchar(200) NOT NULL,
            description text,
            event_date date NOT NULL,
            event_time time NOT NULL,
            location varchar(200) NOT NULL,
            capacity int(11) DEFAULT 0,
            status enum('open','closed') DEFAULT 'open',
            organizer varchar(100) NOT NULL,
            created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        
        -- Insert sample events
        INSERT IGNORE INTO events (id, title, description, event_date, event_time, location, capacity, status, organizer) VALUES
        (1, 'Tech Conference 2025', 'Annual technology conference featuring latest innovations', '2025-10-15', '09:00:00', 'Convention Center Hall A', 500, 'open', 'Tech Society'),
        (2, 'Web Development Workshop', 'Hands-on workshop for modern web development techniques', '2025-10-22', '14:00:00', 'Computer Lab 101', 50, 'open', 'Dev Community'),
        (3, 'Database Design Seminar', 'Learn advanced database design principles and best practices', '2025-11-05', '10:30:00', 'Lecture Hall B', 100, 'closed', 'Database Guild'),
        (4, 'Mobile App Development Bootcamp', 'Intensive 3-day bootcamp for mobile app development', '2025-11-20', '09:00:00', 'Training Center', 30, 'open', 'Mobile Dev Academy');
        ";
        
        $this->conn->exec($sql);
    }
}

// Global database connection function
function getDbConnection() {
    $database = new Database();
    return $database->getConnection();
}
?>