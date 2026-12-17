<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Only logged-in students can access this page
requireRole('student');

// Get the logged-in student's information
$stmt = $conn->prepare("
    SELECT
        u.email,
        u.username,
        s.full_name,
        s.phone
    FROM users u
    LEFT JOIN students s ON u.user_id = s.user_id
    WHERE u.user_id = :user_id
    LIMIT 1
");

$stmt->execute([
    'user_id' => $_SESSION['user_id']
]);

$student = $stmt->fetch();

if (!$student) {
    die('Student information not found.');
}

// Store student information
$studentName = !empty($student['full_name'])
    ? $student['full_name']
    : $student['username'];

$studentEmail = $student['email'];
$studentPhone = $student['phone'] ?? '';

// Get selected course ID from URL
$courseId = filter_input(INPUT_GET, 'course_id', FILTER_VALIDATE_INT);

$selectedCourse = null;

if ($courseId) {
    $stmt = $conn->prepare("
        SELECT c.course_id, c.title
        FROM courses c
        INNER JOIN categories cat
            ON c.category_id = cat.categories_id
        WHERE c.course_id = :course_id
          AND c.status = 'Active'
          AND cat.categories_status = 'Active'
        LIMIT 1
    ");

    $stmt->execute([
        'course_id' => $courseId
    ]);

    $selectedCourse = $stmt->fetch();
}


// Registration messages
$registrationError = "";
$registrationSuccess = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedCourseId = filter_input(
        INPUT_POST,
        'selectedCourse',
        FILTER_VALIDATE_INT
    );

    $fullName = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $termsAccepted = isset($_POST['terms']);

    // Validate submitted information
    if (
        strlen($fullName) < 3 ||
        strlen($fullName) > 80
    ) {
        $registrationError = "Please enter a valid full name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registrationError = "Please enter a valid email address.";
    } elseif (
        !preg_match('/^[+\d\s().-]+$/', $phone) ||
        strlen(preg_replace('/\D/', '', $phone)) < 7 ||
        strlen(preg_replace('/\D/', '', $phone)) > 15
    ) {
        $registrationError = "Please enter a valid phone number.";
    } elseif (!$termsAccepted) {
        $registrationError = "Please accept the agreement.";
    } elseif (
        !$selectedCourse ||
        !$submittedCourseId ||
        $submittedCourseId != $courseId
    ) {
        $registrationError = "Invalid course selection.";
    } else {

        try {
            // Find the student's database ID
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
                $registrationError = "Student account not found.";
            } else {

                // Check for an existing registration
                $stmt = $conn->prepare("
                    SELECT registration_id
                    FROM registrations
                    WHERE student_id = :student_id
                      AND course_id = :course_id
                    LIMIT 1
                ");

                $stmt->execute([
                    'student_id' => $studentId,
                    'course_id' => $submittedCourseId
                ]);

                if ($stmt->fetch()) {
                    $registrationError =
                        "You have already registered for this course.";
                } else {

                    // Save the new registration
                    $stmt = $conn->prepare("
                        INSERT INTO registrations
                            (student_id, course_id, registration_status)
                        VALUES
                            (:student_id, :course_id, 'Pending')
                    ");

                    $stmt->execute([
                        'student_id' => $studentId,
                        'course_id' => $submittedCourseId
                    ]);

                    $registrationSuccess = true;
                }
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());

            if ($e->getCode() === '23000') {
                $registrationError =
                    "You have already registered for this course.";
            } else {
                $registrationError =
                    "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | DivCodes Academy</title>

    <meta name="description" content="Register for a programming and technology course at DivCodes Academy. Start building your future today.">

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

            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">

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
                        <a class="nav-link" href="my-courses.php">My Learning</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Contact</a>
                    </li>

                </ul>

                <a href="courses.php" class="btn btn-primary-custom mt-3 mt-lg-0">

                    Explore Courses

                    <i class="bi bi-arrow-up-right ms-1"></i>

                </a>

            </div>

        </div>

    </nav>


    <!-- ================= PAGE HERO ================= -->

    <section class="register-hero">

        <div class="container">

            <span class="register-label">

                <span class="label-dot"></span>

                TAKE THE FIRST STEP

            </span>

            <h1>

                Your next chapter<br>

                <span class="serif-text">starts here.</span>

            </h1>

            <p>

                Choose your learning path, tell us a little about yourself,
                and take the first step towards your goals.

            </p>

        </div>

    </section>


    <!-- ================= REGISTRATION SECTION ================= -->

    <section class="registration-section section-padding">

        <div class="container">

            <div class="row g-5 justify-content-center">


                <!-- LEFT INFORMATION -->

                <div class="col-lg-4">

                    <div class="registration-info">

                        <span class="section-label">WELCOME TO DIVCODES</span>

                        <h2 class="section-title mt-3">

                            Let's build<br>

                            <span class="serif-text">your future.</span>

                        </h2>

                        <p class="section-description mt-3">

                            Whether you're starting from zero or
                            developing your existing skills, we're
                            here to help you move forward.

                        </p>


                        <!-- Benefit 1 -->

                        <div class="register-benefit mt-5">

                            <div class="register-benefit-icon">

                                <i class="bi bi-mortarboard"></i>

                            </div>

                            <div>

                                <h5>Choose Your Path</h5>

                                <p>Explore courses designed around practical skills.</p>

                            </div>

                        </div>


                        <!-- Benefit 2 -->

                        <div class="register-benefit">

                            <div class="register-benefit-icon">

                                <i class="bi bi-laptop"></i>

                            </div>

                            <div>

                                <h5>Learn Through Projects</h5>

                                <p>Practice your knowledge by building real projects.</p>

                            </div>

                        </div>


                        <!-- Benefit 3 -->

                        <div class="register-benefit">

                            <div class="register-benefit-icon">

                                <i class="bi bi-rocket-takeoff"></i>

                            </div>

                            <div>

                                <h5>Grow Your Skills</h5>

                                <p>Take steps towards your technology career.</p>

                            </div>

                        </div>


                        <!-- Contact Information -->

                        <div class="register-contact mt-5">

                            <h5>Have a question?</h5>

                            <p class="mb-0">

                                Fill in the form and leave us a message.

                            </p>

                        </div>

                    </div>

                </div>


                <!-- RIGHT REGISTRATION FORM -->

                <div class="col-lg-7">

                    <div class="registration-card">


                        <!-- Form Heading -->

                        <div class="form-heading mb-4">

                            <span class="section-label">STUDENT REGISTRATION</span>

                            <h2>Join the learning community.</h2>

                            <p>

                                Complete the information below to register
                                for your preferred course.

                            </p>

                        </div>


                        <!-- Success Message -->

                        <?php if ($registrationSuccess): ?>

                            <div class="alert alert-success" role="status">
                                <h5 class="alert-heading">
                                    Registration successful!
                                </h5>

                                <p class="mb-0">
                                    Your registration has been submitted successfully.
                                    Your status is Pending until an administrator reviews it.
                                </p>

                                <a href="my-courses.php" class="alert-link">
                                    View My Courses
                                </a>
                            </div>

                        <?php elseif (!empty($registrationError)): ?>

                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($registrationError, ENT_QUOTES, 'UTF-8') ?>
                            </div>

                        <?php endif; ?>

                        <!-- Registration Form -->

                        <form
                            id="registrationForm"
                            action="register.php?course_id=<?= (int) $selectedCourse['course_id'] ?>"
                            method="POST"
                            novalidate>

                            <!-- Full Name -->

                            <div class="mb-4">

                                <label for="fullName" class="form-label">

                                    Full Name <span>*</span>

                                </label>

                                <input
                                    type="text"
                                    id="fullName"
                                    name="fullName"
                                    class="form-control custom-input"
                                    value="<?= htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8') ?>">

                                <div class="invalid-feedback">

                                    Please enter your full name (at least 3 characters).

                                </div>

                            </div>


                            <!-- Email -->

                            <div class="mb-4">

                                <label for="email" class="form-label">

                                    Email Address <span>*</span>

                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control custom-input"
                                    value="<?= htmlspecialchars($studentEmail, ENT_QUOTES, 'UTF-8') ?>">

                                <div class="invalid-feedback">

                                    Please enter a valid email address.

                                </div>

                            </div>


                            <!-- Phone Number -->

                            <div class="mb-4">

                                <label for="phone" class="form-label">

                                    Phone Number <span>*</span>

                                </label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    class="form-control custom-input"
                                    value="<?= htmlspecialchars($studentPhone, ENT_QUOTES, 'UTF-8') ?>">

                                <div class="invalid-feedback">

                                    Please enter a valid phone number.

                                </div>

                            </div>


                            <!-- Course Selection -->

                            <div class="mb-4">

                                <label for="selectedCourse" class="form-label">

                                    Select Your Course <span>*</span>

                                </label>

                                <select
                                    id="selectedCourse"
                                    name="selectedCourse"
                                    class="form-select custom-input"
                                    required>
                                    <?php if ($selectedCourse): ?>

                                        <option
                                            value="<?= (int) $selectedCourse['course_id'] ?>"
                                            selected>
                                            <?= htmlspecialchars($selectedCourse['title'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>

                                    <?php else: ?>

                                        <option value="" selected disabled>
                                            Course unavailable. Please return to Courses.
                                        </option>

                                    <?php endif; ?>
                                </select>


                                <div class="invalid-feedback">

                                    Please select a course.

                                </div>

                            </div>


                            <!-- Message -->

                            <div class="mb-4">

                                <label for="message" class="form-label">

                                    Message

                                    <span class="optional-label">(Optional)</span>

                                </label>

                                <textarea
                                    id="message"
                                    name="message"
                                    class="form-control custom-input"
                                    rows="4"
                                    maxlength="500"
                                    placeholder="Tell us about your learning goals or ask a question..."></textarea>

                                <div class="character-count">

                                    <span id="messageCount">0</span>/500 characters

                                </div>

                            </div>


                            <!-- Terms Agreement -->
                            <div class="form-check mb-4">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="terms"
                                    name="terms"
                                    value="1"
                                    required>

                                <label class="form-check-label" for="terms">
                                    I agree to submit my information
                                    for course registration. <span>*</span>
                                </label>

                                <div class="invalid-feedback">
                                    Please confirm before submitting.
                                </div>

                            </div>

                            <!-- Submit -->
                            <button
                                type="submit"
                                id="submitButton"
                                class="btn btn-primary-custom btn-lg w-100">

                                Submit Registration

                                <i class="bi bi-arrow-up-right ms-2"></i>

                            </button>



                            <p class="form-note text-center mt-3">

                                <i class="bi bi-lock me-1"></i>

                                Your registration details will be sybmitted securely to DivCodes Academy. 
                                We respect your privacy and will not share your information with third parties.

                            </p>

                        </form>

                    </div>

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

    <!-- Registration JavaScript -->

    <script src="js/app.js"></script>

</body>

</html>