<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, redirect according to role.
if (isLoggedIn()) {

    if ($_SESSION['role'] === 'admin') {
        redirect('/DivCodes/admin/index.php');
    } else {
        redirect('/DivCodes/student/welcome.php');
    }

}

// Variables
$errors = [];
$success = '';

$fullName = '';
$email = '';
$username = '';
$phone = '';


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get information from the form.
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';


    // 1. Check required fields.
    if (
        $fullName === '' ||
        $email === '' ||
        $username === '' ||
        $phone === '' ||
        $password === '' ||
        $confirmPassword === ''
    ) {
        $errors[] = 'Please complete all fields.';
    }


    // 2. Validate email format.
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }


    // 3. Validate username.
    if ($username !== '' && !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
        $errors[] = 'Username must be between 3 and 50 characters.';
    }


    // 4. Check password length.
    if ($password !== '' && strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }


    // 5. Check password confirmation.
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }


    // 6. Check duplicate email and username.
    if (empty($errors)) {

        $checkUser = $conn->prepare(
            "SELECT user_id FROM users
             WHERE email = :email OR username = :username"
        );

        $checkUser->execute([
            ':email' => $email,
            ':username' => $username
        ]);

        if ($checkUser->fetch()) {
            $errors[] = 'This email or username is already registered.';
        }

    }


    // 7. Create the student account.
    if (empty($errors)) {

        try {

            // Start a database transaction.
            $conn->beginTransaction();


            // Securely hash the password.
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            // Insert login information into users.
            // The role is automatically student.
            $insertUser = $conn->prepare(
                "INSERT INTO users
                (email, username, password, role)
                VALUES
                (:email, :username, :password, 'student')"
            );

            $insertUser->execute([
                ':email' => $email,
                ':username' => $username,
                ':password' => $hashedPassword
            ]);


            // Get the ID of the newly created user.
            $userId = $conn->lastInsertId();


            // Insert student information into students.
            $insertStudent = $conn->prepare(
                "INSERT INTO students
                (user_id, full_name, phone, created_at)
                VALUES
                (:user_id, :full_name, :phone, CURRENT_TIMESTAMP)"
            );

            $insertStudent->execute([
                ':user_id' => $userId,
                ':full_name' => $fullName,
                ':phone' => $phone
            ]);


            // Save both records.
            $conn->commit();

            $success = 'Your account has been created successfully! You can now log in.';


            // Clear the form.
            $fullName = '';
            $email = '';
            $username = '';
            $phone = '';

        } catch (PDOException $e) {

            // Cancel both operations if an error occurs.
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            error_log($e->getMessage());

            $errors[] = 'Something went wrong. Please try again.';

        }

    }

}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Join DivCodes Academy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>

        :root {
            --green: #173C35;
            --green-light: #24564C;
            --cream: #F7F5EF;
            --orange: #D98B59;
            --text: #263A35;
            --muted: #858F8B;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .signup-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            padding: 25px;
            gap: 25px;
        }

        /* LEFT BRAND SECTION */

        .brand-section {
            width: 42%;
            min-height: calc(100vh - 50px);
            background: var(--green);
            border-radius: 24px;
            padding: 45px;
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            animation: slideLeft 0.8s ease;
        }

        .brand-logo {
            color: white;
            font-size: 25px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -1px;
            z-index: 2;
        }

        .brand-logo span {
            color: var(--orange);
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 450px;
        }

        .brand-label {
            color: #E7B28E;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .brand-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 4vw, 58px);
            line-height: 1.15;
            margin: 20px 0;
        }

        .brand-content h1 span {
            color: var(--orange);
        }

        .brand-content p {
            color: #D0DBD6;
            line-height: 1.8;
            font-size: 15px;
            max-width: 390px;
        }

        .brand-decoration {
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            right: -110px;
            bottom: -100px;
            animation: rotateShape 20s linear infinite;
        }

        .brand-decoration::before,
        .brand-decoration::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
        }

        .brand-decoration::before {
            inset: 35px;
        }

        .brand-decoration::after {
            inset: 70px;
        }

        .floating-icon {
            position: absolute;
            color: #E8B38E;
            font-size: 32px;
            opacity: 0.7;
            animation: float 4s ease-in-out infinite;
        }

        .icon-one {
            right: 18%;
            top: 25%;
        }

        .icon-two {
            right: 28%;
            bottom: 23%;
            animation-delay: 1s;
        }

        .brand-footer {
            color: #C0CEC7;
            font-size: 12px;
            position: relative;
            z-index: 2;
        }

        /* RIGHT FORM SECTION */

        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            animation: fadeUp 0.9s ease;
        }

        .form-container {
            width: 100%;
            max-width: 570px;
        }

        .form-heading {
            margin-bottom: 28px;
        }

        .form-heading h2 {
            color: var(--green);
            font-weight: 800;
            font-size: 30px;
            letter-spacing: -1px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .form-label {
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #89958F;
            z-index: 3;
        }

        .form-control {
            height: 49px;
            border: 1px solid #E5E8E4;
            background: #FFFFFF;
            border-radius: 10px !important;
            padding-left: 43px;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 4px rgba(23,60,53,0.08);
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: #AAB2AD;
        }

        .btn-create {
            width: 100%;
            height: 51px;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            margin-top: 12px;
            transition: all 0.3s ease;
        }

        .btn-create:hover {
            background: var(--green-light);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 9px 20px rgba(23,60,53,0.18);
        }

        .login-text {
            color: var(--muted);
            font-size: 13px;
            text-align: center;
            margin-top: 22px;
        }

        .login-text a {
            color: var(--green);
            font-weight: 800;
            text-decoration: none;
        }

        .login-text a:hover {
            color: var(--orange);
        }

        .form-note {
            background: #F0F3EE;
            padding: 12px;
            border-radius: 9px;
            color: var(--green);
            font-size: 12px;
            margin-bottom: 22px;
        }

        /* ANIMATIONS */

        @keyframes slideLeft {
            from {
                opacity: 0;
                transform: translateX(-35px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        @keyframes rotateShape {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {

            .brand-section {
                width: 36%;
                padding: 30px;
            }

            .form-section {
                padding: 15px;
            }

        }

        @media (max-width: 767px) {

            .signup-wrapper {
                padding: 12px;
                flex-direction: column;
            }

            .brand-section {
                width: 100%;
                min-height: 260px;
                padding: 28px;
            }

            .brand-content h1 {
                font-size: 36px;
            }

            .brand-content p {
                font-size: 13px;
            }

            .brand-footer {
                margin-top: 25px;
            }

            .form-section {
                padding: 25px 12px;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

    </style>

</head>

<body>

<div class="signup-wrapper">

    <!-- LEFT BRAND SECTION -->

    <section class="brand-section">

        <a href="index.html" class="brand-logo">
            <i class="bi bi-code-slash"></i>
            Div<span>Codes</span>
        </a>

        <div class="brand-content">

            <span class="brand-label">
                Learn. Build. Grow.
            </span>

            <h1>
                Turn Your Curiosity Into <span>Code.</span>
            </h1>

            <p>
                Start your learning journey with DivCodes Academy.
                Develop your skills, explore technology, and build
                your future one line of code at a time.
            </p>

        </div>

        <div class="brand-decoration"></div>

        <i class="bi bi-code-slash floating-icon icon-one"></i>
        <i class="bi bi-laptop floating-icon icon-two"></i>

        <div class="brand-footer">
            © 2026 DivCodes Academy. All rights reserved.
        </div>

    </section>


    <!-- RIGHT SIGNUP FORM -->

    <section class="form-section">

        <div class="form-container">

            <div class="form-heading">

                <span class="brand-label">
                    Join Our Community
                </span>

                <h2 class="mt-2">
                    Create Your Account
                </h2>

                <p>
                    Fill in your information to become a student at DivCodes Academy.
                </p>

            </div>


            <div class="form-note">
                <i class="bi bi-shield-check me-2"></i>
                Your information is protected and securely stored.
            </div>


            <!-- ERROR MESSAGES -->

            <?php if (!empty($errors)): ?>

                <div class="alert alert-danger">

                    <?php foreach ($errors as $error): ?>

                        <div>
                            <?= htmlspecialchars($error) ?>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <!-- SUCCESS MESSAGE -->

            <?php if ($success !== ''): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>

                    <a href="login.php" class="alert-link">
                        Log in here
                    </a>
                </div>

            <?php endif; ?>


            <!-- FORM -->

            <form method="POST" action="signup.php">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label" for="full_name">
                            Full Name
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-person"></i>

                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                class="form-control"
                                placeholder="Enter your full name"
                                value="<?= htmlspecialchars($fullName) ?>"
                                maxlength="225"
                                autocomplete="name"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label" for="email">
                            Email Address
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-envelope"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                placeholder="example@email.com"
                                value="<?= htmlspecialchars($email) ?>"
                                maxlength="150"
                                autocomplete="email"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label" for="username">
                            Username
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-at"></i>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Choose a username"
                                value="<?= htmlspecialchars($username) ?>"
                                maxlength="50"
                                autocomplete="username"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label" for="phone">
                            Phone Number
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-telephone"></i>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control"
                                placeholder="Enter phone number"
                                value="<?= htmlspecialchars($phone) ?>"
                                maxlength="30"
                                autocomplete="tel"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label" for="password">
                            Password
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Minimum 8 characters"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label" for="confirm_password">
                            Confirm Password
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-shield-lock"></i>

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                class="form-control"
                                placeholder="Confirm your password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                        </div>

                    </div>

                </div>


                <button type="submit" class="btn btn-create">

                    Create Student Account

                    <i class="bi bi-arrow-right ms-2"></i>

                </button>

            </form>


            <div class="login-text">

                Already have an account?

                <a href="login.php">
                    Log In
                </a>

            </div>

        </div>

    </section>

</div>

</body>
</html>
