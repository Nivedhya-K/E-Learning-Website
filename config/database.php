<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "Nivedhya@123";
    private $database = "elearning";
    private $conn;

    public function __construct() {
        try {
            // Create connection without database first
            $this->conn = new mysqli($this->host, $this->username, $this->password);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }

            // Create database if it doesn't exist
            $sql = "CREATE DATABASE IF NOT EXISTS " . $this->database;
            if ($this->conn->query($sql) === TRUE) {
                // Select the database
                $this->conn->select_db($this->database);
                
                // Create tables if they don't exist
                $this->createTables();
                $this->insertSampleData();
            } else {
                throw new Exception("Error creating database: " . $this->conn->error);
            }
        } catch (Exception $e) {
            die("Database Error: " . $e->getMessage());
        }
    }

    private function createTables() {
        // Create courses table
        $sql = "CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            details TEXT NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            reviews TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!$this->conn->query($sql)) {
            throw new Exception("Error creating courses table: " . $this->conn->error);
        }

        // Create users table
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!$this->conn->query($sql)) {
            throw new Exception("Error creating users table: " . $this->conn->error);
        }
    }

    private function insertSampleData() {
        // Check if courses table is empty
        $result = $this->conn->query("SELECT COUNT(*) as count FROM courses");
        $row = $result->fetch_assoc();
        
        if ($row['count'] == 0) {
            // Insert sample courses
            $sql = "INSERT INTO courses (name, details, price, reviews) VALUES
                ('Web Development', 'Learn HTML, CSS, JS, and PHP in-depth.', 50.00, 'Excellent course with detailed insights.'),
                ('Data Science', 'Learn Python, Machine Learning, and Data Visualization.', 70.00, 'Informative with good hands-on exercises.'),
                ('Digital Marketing', 'Master SEO, social media, and marketing strategies.', 40.00, 'Very helpful for beginners.')";
            
            if (!$this->conn->query($sql)) {
                throw new Exception("Error inserting sample data: " . $this->conn->error);
            }
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }

    public function escapeString($string) {
        return $this->conn->real_escape_string($string);
    }
}

// Create a global database instance
$database = new Database();
$conn = $database->getConnection();
?>
