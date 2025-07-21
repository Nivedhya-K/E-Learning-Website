<?php
session_start();
$currentPage = 'about';
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - E-Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="main-content">
        <div class="container py-5">
            <h1 class="section-heading">About Us</h1>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-5">
                            <h2 class="h4 mb-4">Welcome to E-Learning Platform</h2>
                            <p class="lead mb-4">
                                We are dedicated to providing high-quality online education to learners worldwide.
                            </p>
                            
                            <h3 class="h5 mb-3">Our Mission</h3>
                            <p class="mb-4">
                                To make education accessible to everyone by providing comprehensive online courses
                                taught by industry experts. We believe in the power of continuous learning and
                                professional development.
                            </p>

                            <h3 class="h5 mb-3">What We Offer</h3>
                            <ul class="list-unstyled mb-4">
                                <li class="mb-2">✓ High-quality video courses</li>
                                <li class="mb-2">✓ Expert instructors</li>
                                <li class="mb-2">✓ Interactive learning experience</li>
                                <li class="mb-2">✓ Flexible learning schedule</li>
                                <li class="mb-2">✓ Certificate of completion</li>
                            </ul>

                            <h3 class="h5 mb-3">Why Choose Us</h3>
                            <p class="mb-4">
                                Our platform offers a unique blend of theoretical knowledge and practical skills.
                                With our carefully curated courses, you'll gain the expertise needed to succeed
                                in today's competitive world.
                            </p>

                            <div class="text-center mt-5">
                                <a href="courses.php" class="btn btn-primary btn-lg">Browse Our Courses</a>
                            </div>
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
