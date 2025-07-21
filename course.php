<?php
session_start();
require_once 'config/database.php';

// Check if course ID is provided
if (!isset($_GET['id'])) {
    header('Location: courses.php');
    exit();
}

$course_id = $_GET['id'];

// Get course details
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) {
    header('Location: courses.php');
    exit();
}

// Check if user is enrolled
$enrolled = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->bind_param("ii", $_SESSION['user_id'], $course_id);
    $stmt->execute();
    $enrolled = $stmt->get_result()->num_rows > 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['name']); ?> - E-Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="main-content">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="mb-4"><?php echo htmlspecialchars($course['name']); ?></h1>
                    
                    <?php if ($enrolled): ?>
                        <div class="alert alert-success">
                            You are enrolled in this course
                        </div>
                        
                        <!-- Course Content -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Course Description</h5>
                                <p class="card-text"><?php echo htmlspecialchars($course['details']); ?></p>
                            </div>
                        </div>
                        
                        <!-- Course Materials -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Course Materials</h5>
                                <div class="list-group">
                                    <a href="#" class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Module 1: Introduction</h6>
                                            <small class="text-muted">2 hours</small>
                                        </div>
                                        <p class="mb-1">Getting started with the basics</p>
                                    </a>
                                    <a href="#" class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Module 2: Core Concepts</h6>
                                            <small class="text-muted">3 hours</small>
                                        </div>
                                        <p class="mb-1">Understanding fundamental principles</p>
                                    </a>
                                    <a href="#" class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Module 3: Advanced Topics</h6>
                                            <small class="text-muted">4 hours</small>
                                        </div>
                                        <p class="mb-1">Exploring advanced concepts and applications</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                    <?php else: ?>
                        <div class="alert alert-info">
                            <h5>Course Preview</h5>
                            <p><?php echo htmlspecialchars($course['details']); ?></p>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="payment.php?course_id=<?php echo $course_id; ?>" class="btn btn-primary">Enroll Now for $<?php echo number_format($course['price'], 2); ?></a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary">Login to Enroll</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Course Information</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>Price:</strong> $<?php echo number_format($course['price'], 2); ?>
                                </li>
                                <?php if (isset($course['reviews'])): ?>
                                <li class="mb-2">
                                    <strong>Reviews:</strong> <?php echo htmlspecialchars($course['reviews']); ?>
                                </li>
                                <?php endif; ?>
                                <li class="mb-2">
                                    <strong>Duration:</strong> 9 hours
                                </li>
                                <li class="mb-2">
                                    <strong>Modules:</strong> 3
                                </li>
                            </ul>
                            
                            <?php if (!$enrolled): ?>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="payment.php?course_id=<?php echo $course_id; ?>" class="btn btn-primary btn-lg w-100">Enroll Now</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-primary btn-lg w-100">Login to Enroll</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
