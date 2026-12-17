<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Only logged-in students can access this page
requireRole('student');

// Find the logged-in student's ID
$stmt = $conn->prepare("
    SELECT student_id
    FROM students
    WHERE user_id = :user_id
    LIMIT 1
");

$stmt->execute([
    'user_id' => $_SESSION['user_id']
]);

$studentId = $stmt->fetchColumn();

if (!$studentId) {
    die("Student information not found.");
}

// Get this student's registered courses
$stmt = $conn->prepare("
    SELECT
        r.registration_id,
        r.registration_status,
        r.registration_date,
        c.title,
        c.level,
        c.duration,
        c.image,
        cat.categories_name
    FROM registrations r
    INNER JOIN courses c
        ON r.course_id = c.course_id
    INNER JOIN categories cat
        ON c.category_id = cat.categories_id
    WHERE r.student_id = :student_id
    ORDER BY r.registration_date DESC
");

$stmt->execute([
    'student_id' => $studentId
]);

$myCourses = $stmt->fetchAll();

// Dashboard statistics
$totalCourses = count($myCourses);

$latestRegistration = $totalCourses > 0
    ? date('d M Y', strtotime($myCourses[0]['registration_date']))
    : '--';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Learning | DivCodes Academy</title>

    <meta name="description" content="Manage your registered programming courses and explore your learning journey at DivCodes Academy.">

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
                        <a class="nav-link" href="courses.php">Courses</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="my-courses.php">My Learning</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>

                </ul>

                <a href="courses.php" class="btn btn-primary-custom mt-3 mt-lg-0">

                    Explore Courses

                    <i class="bi bi-arrow-up-right ms-1"></i>

                </a>

            </div>

        </div>

    </nav>


    <!-- ================= DASHBOARD HERO ================= -->

    <section class="dashboard-hero">

        <div class="container">

            <div class="dashboard-welcome">

                <div>

                    <span class="dashboard-label">

                        <span class="label-dot"></span>

                        YOUR PERSONAL LEARNING SPACE

                    </span>

                    <h1 class="dashboard-title mt-3">

                        Welcome to your<br>

                        <span class="serif-text">learning journey.</span>

                    </h1>

                    <p class="dashboard-description mt-3">

                        Keep track of your courses, explore new skills,
                        and continue building your future with DivCodes.

                    </p>

                </div>


                <div class="dashboard-decoration d-none d-lg-flex">

                    <i class="bi bi-mortarboard"></i>

                    <span>LEARN SOMETHING NEW</span>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= DASHBOARD CONTENT ================= -->

    <section class="dashboard-section section-padding">

        <div class="container">


            <!-- STATISTICS -->

            <div class="row g-4 mb-5">

                <div class="col-md-4">

                    <div class="dashboard-stat-card">

                        <div class="dashboard-stat-icon">

                            <i class="bi bi-journal-bookmark"></i>

                        </div>

                        <div>

                            <span>Registered Courses</span>

                            <h3><?= $totalCourses ?></h3>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="dashboard-stat-card">

                        <div class="dashboard-stat-icon">

                            <i class="bi bi-calendar-check"></i>

                        </div>

                        <div>

                            <span>Latest Registration</span>

                            <h3><?= htmlspecialchars($latestRegistration, ENT_QUOTES, 'UTF-8') ?></h3>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="dashboard-stat-card">

                        <div class="dashboard-stat-icon">

                            <i class="bi bi-lightbulb"></i>

                        </div>

                        <div>

                            <span>Learning Platform</span>

                            <h3>DivCodes</h3>

                        </div>

                    </div>

                </div>

            </div>


            <!-- COURSES HEADING -->

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

                <div>

                    <span class="section-label">YOUR LEARNING SPACE</span>

                    <h2 class="section-title mt-2">

                        My Courses

                    </h2>

                    <p class="text-muted mb-0">

                        All your registered courses in one place.

                    </p>

                </div>
            </div>



            <!-- COURSE LIST -->

            <div id="myCoursesContainer" class="row g-4">

                <?php if ($totalCourses > 0): ?>

                    <?php foreach ($myCourses as $course): ?>

                        <div class="col-md-6 col-lg-4">

                            <article class="registered-course-card">

                                <?php if (!empty($course['image'])): ?>
                                    <img
                                        src="../<?= htmlspecialchars($course['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="registered-course-image">
                                <?php endif; ?>

                                <div class="registered-course-content">

                                    <span class="registered-course-category">
                                        <?= htmlspecialchars($course['categories_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>

                                    <h3>
                                        <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <div class="registered-course-meta">

                                        <span>
                                            <i class="bi bi-clock"></i>
                                            <?= htmlspecialchars($course['duration'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>

                                        <span>
                                            <i class="bi bi-bar-chart"></i>
                                            <?= htmlspecialchars($course['level'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>

                                    </div>

                                    <span class="registration-date">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        Registered:
                                        <?= date('d M Y', strtotime($course['registration_date'])) ?>
                                    </span>

                                    <div class="mt-3">
                                        <strong>Registration Status:</strong>

                                        <?php
                                        $statusClass = 'bg-warning text-dark';

                                        if ($course['registration_status'] === 'Approved') {
                                            $statusClass = 'bg-success';
                                        } elseif ($course['registration_status'] === 'Rejected') {
                                            $statusClass = 'bg-danger';
                                        }
                                        ?>

                                        <span class="badge <?= $statusClass ?>">
                                            <?= htmlspecialchars($course['registration_status'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>


            <!-- EMPTY STATE -->

            <?php if ($totalCourses === 0): ?>

                <div id="emptyState" class="empty-state">

                    <div class="empty-icon">
                        <i class="bi bi-journal-plus"></i>
                    </div>

                    <h3>Your learning journey starts here.</h3>

                    <p>
                        You haven't registered for any courses yet.
                        Explore our learning library and find a course
                        that matches your interests.
                    </p>

                    <a href="courses.php" class="btn btn-primary-custom">
                        Explore Courses
                        <i class="bi bi-arrow-up-right ms-2"></i>
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- ================= LEARNING CTA ================= -->

    <section class="dashboard-cta">

        <div class="container">

            <div class="row align-items-center g-4">

                <div class="col-lg-8">

                    <span>KEEP EXPLORING</span>

                    <h2>

                        One new skill can<br>

                        open a new door.

                    </h2>

                    <p>

                        Discover more courses and keep developing
                        your skills with DivCodes Academy.

                    </p>

                </div>


                <div class="col-lg-4 text-lg-end">

                    <a href="courses.php" class="btn btn-light btn-lg">

                        Discover Courses

                        <i class="bi bi-arrow-up-right ms-2"></i>

                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->

    <footer class="footer-section">

        <div class="container">

            <div class="row g-5 py-5">

                <div class="col-lg-4">

                    <a href="index.php" class="footer-brand">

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
                        <li><a href="my-courses.php">My Learning</a></li>
                        <li><a href="register.php">Contact</a></li>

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

                    © <span class="current-year"></span>
                    DivCodes Academy. All rights reserved.

                </p>

            </div>

        </div>

    </footer>

    <!-- Bootstrap JavaScript -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script src="js/app.js"></script>

</body>

</html>