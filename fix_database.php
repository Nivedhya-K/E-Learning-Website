<?php
require_once 'config/database.php';

// Create courses table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    details TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    reviews VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "Courses table structure updated successfully.<br>";
} else {
    echo "Error updating courses table: " . $conn->error . "<br>";
}

// Add category column if it doesn't exist
$sql = "SHOW COLUMNS FROM courses LIKE 'category'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE courses ADD COLUMN category VARCHAR(50) AFTER price";
    if ($conn->query($sql)) {
        echo "Added category column successfully.<br>";
    } else {
        echo "Error adding category column: " . $conn->error . "<br>";
    }
}

// Add reviews column if it doesn't exist
$sql = "SHOW COLUMNS FROM courses LIKE 'reviews'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE courses ADD COLUMN reviews VARCHAR(100) AFTER category";
    if ($conn->query($sql)) {
        echo "Added reviews column successfully.<br>";
    } else {
        echo "Error adding reviews column: " . $conn->error . "<br>";
    }
}

// Now let's add some sample courses
$courses = [
    [
        'name' => 'Complete Web Development Bootcamp',
        'details' => 'Learn HTML, CSS, JavaScript, PHP, MySQL, and build real-world projects. Perfect for beginners wanting to become full-stack developers.',
        'price' => 99.99,
        'category' => 'Programming',
        'reviews' => '4.8/5 from 1,200 students'
    ],
    [
        'name' => 'Python Programming Masterclass',
        'details' => 'Master Python programming from basics to advanced concepts. Includes data structures, algorithms, and practical projects.',
        'price' => 89.99,
        'category' => 'Programming',
        'reviews' => '4.9/5 from 2,300 students'
    ],
    [
        'name' => 'Digital Marketing Strategy',
        'details' => 'Learn modern digital marketing techniques including SEO, social media marketing, email campaigns, and analytics.',
        'price' => 79.99,
        'category' => 'Business',
        'reviews' => '4.6/5 from 950 students'
    ],
    [
        'name' => 'UI/UX Design Fundamentals',
        'details' => 'Master user interface and user experience design. Learn design principles, wireframing, prototyping, and user research.',
        'price' => 89.99,
        'category' => 'Design',
        'reviews' => '4.9/5 from 1,500 students'
    ],
    [
        'name' => 'Data Science & Machine Learning',
        'details' => 'Comprehensive course on data science, machine learning algorithms, data visualization, and predictive modeling.',
        'price' => 149.99,
        'category' => 'Data Science',
        'reviews' => '4.8/5 from 1,700 students'
    ]
];

// Insert sample courses
$stmt = $conn->prepare("INSERT INTO courses (name, details, price, category, reviews) VALUES (?, ?, ?, ?, ?)");

foreach ($courses as $course) {
    $stmt->bind_param("ssdss", 
        $course['name'],
        $course['details'],
        $course['price'],
        $course['category'],
        $course['reviews']
    );
    
    try {
        $stmt->execute();
        echo "Added course: " . $course['name'] . "<br>";
    } catch (Exception $e) {
        // Skip if course already exists
        continue;
    }
}

echo "<br>Database update completed. You can now view the courses page.";
?>
