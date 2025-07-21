<?php
require_once __DIR__ . '/../config/database.php';

// Sample course data
$courses = [
    [
        'name' => 'Introduction to Web Development',
        'description' => 'Learn the basics of web development including HTML, CSS, and JavaScript. This comprehensive course will take you from beginner to proficient in web development.',
        'price' => 49.99,
        'image' => 'assets/images/courses/web-dev.jpg',
        'rating' => 4.0,
        'category' => 'Web Development'
    ],
    [
        'name' => 'Python Programming Masterclass',
        'description' => 'Master Python programming from scratch. Learn data structures, algorithms, and best practices in Python development.',
        'price' => 59.99,
        'image' => 'assets/images/courses/python.jpg',
        'rating' => 5.0,
        'category' => 'Programming'
    ],
    [
        'name' => 'Digital Marketing Fundamentals',
        'description' => 'Learn digital marketing strategies, SEO, social media marketing, and content marketing to grow your online presence.',
        'price' => 39.99,
        'image' => 'assets/images/courses/marketing.jpg',
        'rating' => 4.0,
        'category' => 'Marketing'
    ]
];

try {
    // Clear existing tables
    $database->query("TRUNCATE TABLE courses");
    $database->query("TRUNCATE TABLE users");

    // Insert sample courses
    foreach ($courses as $course) {
        $sql = "INSERT INTO courses (name, description, price, image, rating, category) 
                VALUES (
                    '" . $database->escape_string($course['name']) . "',
                    '" . $database->escape_string($course['description']) . "',
                    " . $course['price'] . ",
                    '" . $database->escape_string($course['image']) . "',
                    " . $course['rating'] . ",
                    '" . $database->escape_string($course['category']) . "'
                )";
        
        if (!$database->query($sql)) {
            throw new Exception("Error inserting course: " . $database->getConnection()->error);
        }
    }

    // Create admin user
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password, role) 
            VALUES ('Admin User', 'admin@example.com', '$adminPassword', 'admin')";

    if (!$database->query($sql)) {
        throw new Exception("Error creating admin user: " . $database->getConnection()->error);
    }

    echo "Database initialized successfully!\n";
} catch (Exception $e) {
    echo "An error occurred: " . $e->getMessage() . "\n";
}
?>
