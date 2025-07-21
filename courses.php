<?php
session_start();
$currentPage = 'courses';
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - E-Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="main-content">
        <div class="container py-5">
            <h1 class="section-heading">Our Courses</h1>
            
            <!-- Search and Filter Section -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <input type="text" id="courseSearch" class="form-control" placeholder="Search courses...">
                </div>
                <div class="col-md-3">
                    <select id="priceFilter" class="form-select">
                        <option value="">Price Range</option>
                        <option value="0-50">Under $50</option>
                        <option value="50-100">$50 - $100</option>
                        <option value="100+">Over $100</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="sortBy" class="form-select">
                        <option value="name">Sort by Name</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="rating">Rating</option>
                    </select>
                </div>
            </div>

            <div class="row g-4" id="courseGrid">
                <?php
                $sql = "SELECT * FROM courses ORDER BY name";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    while ($course = $result->fetch_assoc()) {
                        ?>
                        <div class="col-md-4 course-card" 
                             data-name="<?php echo strtolower(htmlspecialchars($course['name'])); ?>"
                             data-price="<?php echo $course['price']; ?>">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($course['details']); ?></p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="price">$<?php echo number_format($course['price'], 2); ?></span>
                                            <?php if (isset($_SESSION['user_id'])): ?>
                                                <?php 
                                                $stmt = $conn->prepare("SELECT course_id FROM enrollments WHERE user_id = ? AND course_id = ?");
                                                $stmt->bind_param("ii", $_SESSION['user_id'], $course['id']);
                                                $stmt->execute();
                                                $enrolled = $stmt->get_result()->num_rows > 0;
                                                ?>
                                                <?php if ($enrolled): ?>
                                                    <a href="course.php?id=<?php echo $course['id']; ?>" class="btn btn-success">View Course</a>
                                                <?php else: ?>
                                                    <a href="payment.php?course_id=<?php echo $course['id']; ?>&user_id=<?php echo $_SESSION['user_id']; ?>" class="btn btn-primary">Enroll Now</a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <a href="login.php" class="btn btn-primary">Login to Enroll</a>
                                            <?php endif; ?>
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
                } else {
                    echo '<div class="col-12"><p class="text-center">No courses found.</p></div>';
                }
                ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search and filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const courseSearch = document.getElementById('courseSearch');
            const priceFilter = document.getElementById('priceFilter');
            const sortBy = document.getElementById('sortBy');
            const courseGrid = document.getElementById('courseGrid');
            const courseCards = document.querySelectorAll('.course-card');

            function filterAndSortCourses() {
                const searchTerm = courseSearch.value.toLowerCase();
                const priceRange = priceFilter.value;
                const sortOption = sortBy.value;

                // Convert NodeList to Array for sorting
                const cardsArray = Array.from(courseCards);

                cardsArray.forEach(card => {
                    const name = card.dataset.name;
                    const price = parseFloat(card.dataset.price);
                    let visible = name.includes(searchTerm);

                    // Apply price filter
                    if (priceRange) {
                        const [min, max] = priceRange.split('-').map(val => val === '+' ? Infinity : Number(val));
                        visible = visible && (price >= min && (max === Infinity || price <= max));
                    }

                    card.style.display = visible ? '' : 'none';
                });

                // Sort cards
                cardsArray.sort((a, b) => {
                    const nameA = a.dataset.name;
                    const nameB = b.dataset.name;
                    const priceA = parseFloat(a.dataset.price);
                    const priceB = parseFloat(b.dataset.price);

                    switch(sortOption) {
                        case 'price-low':
                            return priceA - priceB;
                        case 'price-high':
                            return priceB - priceA;
                        case 'name':
                        default:
                            return nameA.localeCompare(nameB);
                    }
                });

                // Reorder cards in the DOM
                cardsArray.forEach(card => courseGrid.appendChild(card));
            }

            // Add event listeners
            courseSearch.addEventListener('input', filterAndSortCourses);
            priceFilter.addEventListener('change', filterAndSortCourses);
            sortBy.addEventListener('change', filterAndSortCourses);
        });
    </script>
</body>
</html>
