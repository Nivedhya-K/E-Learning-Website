
<?php
require_once 'config/database.php';

// Create courses table if it doesn't exist
$create_table_sql = "CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    details TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    reviews VARCHAR(255)
)";

if ($conn->query($create_table_sql) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// Array of new courses
$new_courses = [
    [
        'name' => 'Mobile App Development',
        'details' => 'Learn to build iOS and Android apps using React Native and Flutter. Master mobile UI/UX design principles and app deployment.',
        'price' => 65.00,
        'reviews' => '4.8/5 - Great course for mobile development enthusiasts.'
    ],
    [
        'name' => 'Artificial Intelligence Fundamentals',
        'details' => 'Explore AI concepts, machine learning algorithms, neural networks, and practical applications in real-world scenarios.',
        'price' => 80.00,
        'reviews' => '4.9/5 - Comprehensive introduction to AI.'
    ],
    [
        'name' => 'Graphic Design Masterclass',
        'details' => 'Master Adobe Creative Suite, learn design principles, typography, branding, and create professional-quality designs.',
        'price' => 55.00,
        'reviews' => '4.7/5 - Perfect for aspiring designers.'
    ],
    [
        'name' => 'Cybersecurity Essentials',
        'details' => 'Learn network security, ethical hacking, penetration testing, and security best practices for organizations.',
        'price' => 75.00,
        'reviews' => '4.8/5 - Excellent content and practical exercises.'
    ],
    [
        'name' => 'Business Analytics',
        'details' => 'Master data analysis tools, statistical methods, and business intelligence techniques for making data-driven decisions.',
        'price' => 60.00,
        'reviews' => '4.6/5 - Very informative and practical approach.'
    ]
];

// Insert new courses
foreach ($new_courses as $course) {
    // Check if course already exists
    $check_stmt = $conn->prepare("SELECT id FROM courses WHERE name = ?");
    $check_stmt->bind_param("s", $course['name']);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO courses (name, details, price, reviews) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $course['name'], $course['details'], $course['price'], $course['reviews']);
        
        if ($stmt->execute()) {
            echo "Added course: " . htmlspecialchars($course['name']) . "<br>";
        } else {
            echo "Error adding course: " . htmlspecialchars($course['name']) . " - " . $conn->error . "<br>";
        }
    } else {
        echo "Course already exists: " . htmlspecialchars($course['name']) . "<br>";
    }
}

echo "<br>Process completed. <a href='courses.php'>View all courses</a>";
?>
