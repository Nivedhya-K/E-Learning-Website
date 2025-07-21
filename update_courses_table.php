<?php
require_once 'config/database.php';

// Add category and reviews columns if they don't exist
$sql = "DESCRIBE courses";
$result = $conn->query($sql);
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

// Add category column if it doesn't exist
if (!in_array('category', $columns)) {
    $sql = "ALTER TABLE courses ADD COLUMN category VARCHAR(50) AFTER price";
    if ($conn->query($sql)) {
        echo "Added category column successfully.<br>";
    } else {
        echo "Error adding category column: " . $conn->error . "<br>";
    }
}

// Add reviews column if it doesn't exist
if (!in_array('reviews', $columns)) {
    $sql = "ALTER TABLE courses ADD COLUMN reviews VARCHAR(100) AFTER category";
    if ($conn->query($sql)) {
        echo "Added reviews column successfully.<br>";
    } else {
        echo "Error adding reviews column: " . $conn->error . "<br>";
    }
}

// Array of courses to add
$courses = [
    [
        'name' => 'Advanced JavaScript Development',
        'details' => 'Master modern JavaScript including ES6+, async/await, promises, and advanced frameworks. Build real-world applications with React and Node.js.',
        'price' => 129.99,
        'category' => 'Programming',
        'reviews' => '4.9/5 from 1,500 students'
    ],
    [
        'name' => 'Digital Marketing Masterclass',
        'details' => 'Comprehensive digital marketing course covering SEO, social media marketing, email campaigns, Google Ads, and analytics. Learn to create effective marketing strategies.',
        'price' => 89.99,
        'category' => 'Marketing',
        'reviews' => '4.8/5 from 2,200 students'
    ],
    [
        'name' => 'Data Science with Python',
        'details' => 'Learn data analysis, visualization, and machine learning with Python. Includes pandas, NumPy, scikit-learn, and practical projects with real datasets.',
        'price' => 149.99,
        'category' => 'Data Science',
        'reviews' => '4.9/5 from 1,800 students'
    ],
    [
        'name' => 'UI/UX Design Fundamentals',
        'details' => 'Learn user interface and user experience design principles. Master Figma, create wireframes, prototypes, and conduct user research.',
        'price' => 99.99,
        'category' => 'Design',
        'reviews' => '4.7/5 from 1,300 students'
    ],
    [
        'name' => 'Full Stack Web Development',
        'details' => 'Become a full-stack developer with HTML, CSS, JavaScript, PHP, MySQL, and modern frameworks. Build complete web applications from scratch.',
        'price' => 199.99,
        'category' => 'Programming',
        'reviews' => '4.8/5 from 2,500 students'
    ],
    [
        'name' => 'Mobile App Development',
        'details' => 'Learn to build mobile apps for iOS and Android using React Native. Create cross-platform applications with a single codebase.',
        'price' => 159.99,
        'category' => 'Programming',
        'reviews' => '4.8/5 from 1,600 students'
    ]
];

// Check if courses already exist and add new ones
$added_courses = 0;
$stmt = $conn->prepare("SELECT id FROM courses WHERE name = ?");
$insert_stmt = $conn->prepare("INSERT INTO courses (name, details, price, category, reviews) VALUES (?, ?, ?, ?, ?)");

foreach ($courses as $course) {
    // Check if course exists
    $stmt->bind_param("s", $course['name']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Only add if course doesn't exist
    if ($result->num_rows == 0) {
        $insert_stmt->bind_param("ssdss", 
            $course['name'],
            $course['details'],
            $course['price'],
            $course['category'],
            $course['reviews']
        );
        
        if ($insert_stmt->execute()) {
            echo "Added course: " . $course['name'] . "<br>";
            $added_courses++;
        } else {
            echo "Error adding course: " . $course['name'] . "<br>";
        }
    } else {
        echo "Course already exists: " . $course['name'] . "<br>";
    }
}

echo "<br>Successfully added " . $added_courses . " new courses!";
echo "<br><a href='courses.php' class='btn btn-primary'>View All Courses</a>";
?>
