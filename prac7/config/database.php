<?php
class Database {
    // XAMPP default settings for Windows
    private $host = "localhost";
    private $db_name = "login_system";
    private $username = "root";
    private $password = "";      // XAMPP default password is empty
    private $port = "3306";      // XAMPP default MySQL port
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // XAMPP connection string with proper charset
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
        } catch(PDOException $exception) {
            // Better error handling for XAMPP debugging
            error_log("Database Connection Error: " . $exception->getMessage());
            echo "Connection error: " . $exception->getMessage();
            echo "<br><strong>Troubleshooting Steps:</strong>";
            echo "<br>1. Make sure XAMPP Control Panel shows MySQL as 'Running'";
            echo "<br>2. Check if 'login_system' database exists in phpMyAdmin";
            echo "<br>3. Verify MySQL is running on port 3306";
            echo "<br>4. Run the setup.sql file in phpMyAdmin first";
            die();
        }
        return $this->conn;
    }
}
?>