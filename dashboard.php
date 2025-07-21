<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// MySQL connection for retrieving user details
$userId = $_SESSION['user_id'];

// Query to get the user's information
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Query to get the user's enrolled courses
$sqlCourses = "SELECT courses.*, enrollments.progress 
               FROM enrollments 
               INNER JOIN courses ON enrollments.course_id = courses.id 
               WHERE enrollments.user_id = ? AND enrollments.payment_status = 'paid'";
$stmtCourses = $pdo->prepare($sqlCourses);
$stmtCourses->execute([$userId]);
$enrolledCourses = $stmtCourses->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <!-- Sidebar -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Dashboard</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action active">My Courses</a>
                    <a href="profile.php" class="list-group-item list-group-item-action">Profile</a>
                    <a href="settings.php" class="list-group-item list-group-item-action">Settings</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <!-- Main Content -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">My Courses</h5>
                    <a href="courses.php" class="btn btn-primary btn-sm">Browse Courses</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($enrolledCourses)): ?>
                        <div class="row">
                            <?php foreach ($enrolledCourses as $course): ?>
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <img 
                                            src="<?php echo htmlspecialchars($course['image'] ?? 'default-course.jpg'); ?>" 
                                            class="card-img-top" 
                                            alt="<?php echo htmlspecialchars($course['name'] ?? 'Course'); ?>">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h5>
                                            <p class="card-text"><?php echo htmlspecialchars(substr($course['description'], 0, 100)); ?>...</p>
                                            <div class="progress mb-3">
                                                <?php $progress = isset($course['progress']) ? (int)$course['progress'] : 0; ?>
                                                <div 
                                                    class="progress-bar" 
                                                    role="progressbar" 
                                                    style="width: <?php echo $progress; ?>%" 
                                                    aria-valuenow="<?php echo $progress; ?>" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                    <?php echo $progress; ?>%
                                                </div>
                                            </div>
                                            <a href="course.php?id=<?php echo urlencode($course['id']); ?>" class="btn btn-primary">Continue Learning</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <h4>You haven't enrolled in any courses yet.</h4>
                            <p>Browse our courses and start learning today!</p>
                            <a href="courses.php" class="btn btn-primary">Browse Courses</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
