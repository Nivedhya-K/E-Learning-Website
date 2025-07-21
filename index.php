<?php
session_start();
$currentPage = 'home';
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="main-content">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="container">
                <h1>E-Learning</h1>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <div class="mt-4">
                        <a href="register.php" class="btn btn-primary btn-lg me-3">Get Started</a>
                        <a href="courses.php" class="btn btn-outline-primary btn-lg">Browse Courses</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Featured Courses Section -->
        <div class="featured-courses">
            <div class="container">
                <h2 class="section-heading">Featured Courses</h2>
                <div class="row g-4">
                    <?php
                    $sql = "SELECT * FROM courses LIMIT 6";
                    $result = $conn->query($sql);
                    if ($result && $result->num_rows > 0) {
                        while ($course = $result->fetch_assoc()) {
                            ?>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars($course['details']); ?></p>
                                        <div class="mt-auto">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="price">$<?php echo number_format($course['price'], 2); ?></span>
                                                <a href="course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary">View Details</a>
                                            </div>
                                            <?php if (isset($course['reviews'])): ?>
                                                <p class="card-text mt-2"><small class="text-muted">Reviews: <?php echo htmlspecialchars($course['reviews']); ?></small></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>