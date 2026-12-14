<?php

// Connect to the database
require_once __DIR__ . '/../config/database.php';

// Escape output to protect the page
function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

try {

    // Get active categories
    $categoryStmt = $conn->prepare("
        SELECT categories_id, categories_name
        FROM categories
        WHERE categories_status = 'Active'
        ORDER BY categories_name ASC
    ");

    $categoryStmt->execute();

    $categories = $categoryStmt->fetchAll();


    // Get active courses that belong to active categories
    $courseStmt = $conn->prepare("
        SELECT
            courses.course_id,
            courses.title,
            courses.category_id,
            courses.level,
            courses.duration,
            courses.price,
            courses.description,
            courses.image,
            categories.categories_name
        FROM courses
        INNER JOIN categories
            ON courses.category_id = categories.categories_id
        WHERE courses.status = 'Active'
          AND categories.categories_status = 'Active'
        ORDER BY courses.created_at DESC
    ");

    $courseStmt->execute();

    $courses = $courseStmt->fetchAll();
} catch (PDOException $e) {

    error_log($e->getMessage());

    $categories = [];
    $courses = [];

    $databaseError = true;
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Explore Courses | DivCodes Academy</title>

    <meta name="description" content="Explore programming, web development, Python, data analytics and technology courses at DivCodes Academy.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css">


</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <nav class="navbar navbar-expand-lg navbar-light bg-cream py-3 sticky-top">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="index.html">

                <span class="brand-icon">
                    <i class="bi bi-code-slash"></i>
                </span>

                <span class="brand-name">
                    Div<span class="brand-dot">Codes</span>
                </span>

            </a>

            <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mx-auto gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="courses.php">Courses</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="my-courses.php">My Learning</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>

                </ul>

                <div class="d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">

                    <a href="register.php" class="btn btn-primary-custom">
                        Get Started
                        <i class="bi bi-arrow-up-right ms-1"></i>
                    </a>

                </div>

            </div>

        </div>

    </nav>


    <!-- ================= PAGE HERO ================= -->

    <section class="catalog-hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <div class="hero-label mb-3">

                        <span class="label-dot"></span>

                        FIND YOUR NEXT SKILL

                    </div>

                    <h1 class="catalog-title">

                        Explore courses.<br>

                        <span class="serif-text">Discover your potential.</span>

                    </h1>

                    <p class="catalog-description mt-4">

                        From your first line of code to advanced technology
                        skills, find the learning path that moves you forward.

                    </p>

                </div>

                <div class="col-lg-4 d-none d-lg-flex justify-content-end">

                    <div class="catalog-icon">

                        <i class="bi bi-mortarboard"></i>

                        <span>LEARN SOMETHING NEW</span>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= COURSE CATALOG ================= -->

    <section class="catalog-section section-padding">

        <div class="container">

            <!-- Section Heading -->

            <div class="catalog-heading mb-4">

                <div>

                    <span class="section-label">OUR LEARNING LIBRARY</span>

                    <h2 class="section-title mt-2">
                        Find your course.
                    </h2>

                </div>

                <p class="text-muted mb-0">
                    Learn at your pace. Build at your own level.
                </p>

            </div>


            <!-- SEARCH AND FILTERS -->

            <div class="filter-panel mb-5">

                <div class="row g-3 align-items-end">

                    <!-- Search -->
                    <div class="col-lg-5">

                        <label for="courseSearch" class="filter-label">
                            Search courses
                        </label>

                        <div class="search-wrapper">

                            <i class="bi bi-search"></i>

                            <input
                                type="search"
                                id="courseSearch"
                                class="form-control search-input"
                                placeholder="Search programming, Python..."
                                autocomplete="off">

                        </div>

                    </div>


                    <!-- Category -->
                    <div class="col-sm-6 col-lg-3">

                        <select id="categoryFilter" class="form-select filter-select">

                            <option value="all">All Categories</option>

                            <?php foreach ($categories as $category): ?>

                                <option value="<?= (int) $category['categories_id'] ?>">
                                    <?= h($category['categories_name']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- Level -->
                    <div class="col-sm-6 col-lg-3">

                        <label for="levelFilter" class="filter-label">
                            Level
                        </label>

                        <select id="levelFilter" class="form-select filter-select">

                            <option value="all">All Levels</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>

                        </select>

                    </div>

                    <div class="col-sm-6 col-lg-3">

                        <label for="priceFilter" class="filter-label">
                            Price
                        </label>

                        <select id="priceFilter" class="form-select filter-select">

                            <option value="all">All Prices</option>
                            <option value="under50">Under $50</option>
                            <option value="50to100">$50 - $100</option>
                            <option value="over100">Above $100</option>

                        </select>

                    </div>
                    <div class="col-sm-6 col-lg-3">

                        <label for="durationFilter" class="filter-label">
                            Duration
                        </label>

                        <select id="durationFilter" class="form-select filter-select">

                            <option value="all">All Durations</option>
                            <option value="short">Up to 4 weeks</option>
                            <option value="medium">5 - 8 weeks</option>
                            <option value="long">More than 8 weeks</option>

                        </select>

                    </div>

                    <!-- Reset -->
                    <div class="col-lg-1">

                        <button
                            type="button"
                            id="resetFilters"
                            class="btn reset-button w-100"
                            aria-label="Reset filters"
                            title="Reset filters">

                            <i class="bi bi-arrow-counterclockwise"></i>

                        </button>

                    </div>

                </div>

            </div>


            <!-- RESULTS INFORMATION -->

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

                <p class="results-text mb-0">

                    Showing

                    <strong id="courseCount"><?= count($courses) ?></strong>

                    courses

                </p>

                <span class="results-note">

                    <i class="bi bi-bookmark-check me-1"></i>

                    Find your learning path

                </span>

            </div>


            <!-- COURSE CARDS -->

            <div class="row g-4" id="coursesContainer">

                <?php if (empty($courses)): ?>

                    <div class="col-12 text-center py-5">

                        <h3>No courses are currently available.</h3>

                        <p class="text-muted">
                            Please check again later.
                        </p>

                    </div>

                <?php else: ?>

                    <?php foreach ($courses as $course): ?>

                        <div class="col-md-6 col-lg-4 course-item"
                            data-name="<?= h($course['title']) ?>"
                            data-category="<?= (int) $course['category_id'] ?>"
                            data-category-name="<?= h($course['categories_name']) ?>"
                            data-level="<?= strtolower(h($course['level'])) ?>"
                            data-price="<?= (float) $course['price'] ?>"
                            data-duration="<?= h($course['duration']) ?>">

                            <article class="course-card h-100">

                                <div class="course-image-wrapper">

                                    <img
                                        src="<?= !empty($course['image'])
                                                    ? '../' . h($course['image'])
                                                    : 'img/web-development.jpg' ?>"
                                        alt="<?= h($course['title']) ?>"
                                        class="course-image"
                                        loading="lazy">

                                    <span class="course-category">
                                        <?= h($course['categories_name']) ?>
                                    </span>

                                </div>

                                <div class="course-body">

                                    <div class="course-meta">

                                        <span>
                                            <i class="bi bi-clock"></i>
                                            <?= h($course['duration']) ?>
                                        </span>

                                        <span>
                                            <i class="bi bi-bar-chart"></i>
                                            <?= h($course['level']) ?>
                                        </span>

                                    </div>

                                    <h3><?= h($course['title']) ?></h3>

                                    <p>
                                        <?= h($course['description']) ?>
                                    </p>

                                    <div class="course-footer">

                                        <span class="course-type">
                                            <i class="bi bi-tag"></i>
                                            $<?= number_format((float) $course['price'], 2) ?>
                                        </span>

                                        <a
                                            href="course-details.php?id=<?= (int) $course['course_id'] ?>"
                                            class="course-link">

                                            View Details

                                            <i class="bi bi-arrow-right"></i>

                                        </a>

                                    </div>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>




            <!-- EMPTY SEARCH RESULTS -->

            <div id="noCoursesMessage" class="no-results d-none">

                <div class="no-results-icon">

                    <i class="bi bi-search"></i>

                </div>

                <h3>No courses found</h3>

                <p>
                    We couldn't find any courses matching your search.
                    Try changing your filters.
                </p>

                <button class="btn btn-primary-custom" id="emptyResetButton">

                    Clear Filters

                    <i class="bi bi-arrow-counterclockwise ms-2"></i>

                </button>

            </div>


            <!-- BOTTOM CTA -->

            <div class="catalog-bottom mt-5">

                <div>

                    <h3>Not sure where to start?</h3>

                    <p>
                        Explore our learning paths and find the right
                        course for your goals.
                    </p>

                </div>

                <a href="register.php" class="btn btn-primary-custom">

                    Talk to Us

                    <i class="bi bi-arrow-up-right ms-2"></i>

                </a>

            </div>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->

    <footer class="footer-section">

        <div class="container">

            <div class="row g-5 py-5">

                <div class="col-lg-4">

                    <a href="index.html" class="footer-brand">

                        <i class="bi bi-code-slash"></i>

                        Div<span>Codes</span>

                    </a>

                    <p class="footer-description mt-3">

                        A place where curiosity meets technology.
                        Learn programming, develop your skills,
                        and build your future.

                    </p>

                    <div class="social-links mt-4">

                        <a href="#" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>

                        <a href="#" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>

                        <a href="#" aria-label="GitHub">
                            <i class="bi bi-github"></i>
                        </a>

                    </div>

                </div>


                <div class="col-6 col-lg-2">

                    <h5>Explore</h5>

                    <ul class="footer-links">

                        <li><a href="index.php">Home</a></li>
                        <li><a href="courses.php">Courses</a></li>
                        <li><a href="index.php#about">About Us</a></li>
                        <li><a href="my-courses.php">My Learning</a></li>

                    </ul>

                </div>


                <div class="col-6 col-lg-2">

                    <h5>Learning</h5>

                    <ul class="footer-links">

                        <li><a href="courses.php">Development</a></li>
                        <li><a href="courses.php">Programming</a></li>
                        <li><a href="courses.php">Data Analytics</a></li>
                        <li><a href="courses.php">Cybersecurity</a></li>

                    </ul>

                </div>


                <div class="col-lg-4">

                    <h5>Let's Connect</h5>

                    <p class="footer-description">

                        Have a question or want to start learning?
                        We'd love to hear from you.

                    </p>

                    <a href="register.php" class="footer-contact-link">

                        Get in touch

                        <i class="bi bi-arrow-up-right"></i>

                    </a>

                </div>

            </div>


            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">

                <p class="mb-0">
                    © <span class="current-year"></span> DivCodes Academy. All rights reserved.
                </p>

            </div>

        </div>

    </footer>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Shared JavaScript -->
    <script src="js/app.js"></script>


</body>

</html>