<?php
require_once 'config/database.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$currentPage = 'my_courses';
$user_id = $_SESSION['user_id'];

// Get enrolled courses with enrollment date
$stmt = $conn->prepare("
    SELECT c.*, e.enrolled_at 
    FROM courses c 
    JOIN enrollments e ON c.id = e.course_id 
    WHERE e.user_id = ?
    ORDER BY e.enrolled_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$enrolled_courses = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - E-Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4">My Enrolled Courses</h1>

        <?php if ($enrolled_courses->num_rows > 0): ?>
            <div class="row">
                <?php while ($course = $enrolled_courses->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($course['details']); ?></p>
                                <p class="card-text">
                                    <small class="text-muted">
                                        Enrolled on: <?php echo date('F j, Y', strtotime($course['enrolled_at'])); ?>
                                    </small>
                                </p>
                                <a href="course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary">View Course</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <p class="mb-0">You haven't enrolled in any courses yet.</p>
            </div>
            <a href="courses.php" class="btn btn-primary">Browse Courses</a>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
