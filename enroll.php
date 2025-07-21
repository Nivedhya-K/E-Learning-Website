<?php
require_once 'config/database.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if course_id is provided
if (!isset($_POST['course_id']) || !is_numeric($_POST['course_id'])) {
    header("Location: courses.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = (int)$_POST['course_id'];

// Get course details for payment
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();

if (!$course) {
    $_SESSION['error_message'] = "Course not found.";
    header("Location: courses.php");
    exit();
}

// Store course details in session for payment
$_SESSION['pending_enrollment'] = [
    'course_id' => $course_id,
    'course_name' => $course['name'],
    'price' => $course['price']
];

// Redirect to payment page
header("Location: payment.php");
exit();
