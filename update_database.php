<?php
require_once 'config/database.php';

// Add category column to courses table if it doesn't exist
$sql = "SHOW COLUMNS FROM courses LIKE 'category'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    $sql = "ALTER TABLE courses 
            ADD COLUMN category VARCHAR(50) AFTER price,
            ADD COLUMN reviews VARCHAR(100) AFTER category";
    
    if ($conn->query($sql)) {
        echo "Successfully added category and reviews columns to courses table.<br>";
    } else {
        echo "Error adding columns: " . $conn->error . "<br>";
    }
}

// Update existing courses with default category if needed
$sql = "UPDATE courses SET category = 'Programming' WHERE category IS NULL";
if ($conn->query($sql)) {
    echo "Successfully updated existing courses with default category.<br>";
} else {
    echo "Error updating existing courses: " . $conn->error . "<br>";
}

echo "Database update completed. You can now run add_courses.php to add new courses.";
?>
