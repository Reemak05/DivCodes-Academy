<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

// If the user is already logged in, redirect them
if (isLoggedIn()) {
    if ($_SESSION['role'] === 'admin') {
        redirect('/DivCodes/admin/index.php');
    } else {
        redirect('/DivCodes/student/welcome.php');
    }
}

$error = '';
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate fields
    if (empty($identifier) || empty($password)) {

        $error = 'Please enter your username/email and password.';

    } else {

        // Find the account and its student information
        $sql = "
            SELECT
                users.user_id,
                users.username,
                users.email,
                users.password,
                users.role,
                students.full_name
            FROM users
            LEFT JOIN students
                ON users.user_id = students.user_id
            WHERE users.username = :username
               OR users.email = :email
            LIMIT 1
        ";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':username' => $identifier,
            ':email' => $identifier
        ]);

        $user = $stmt->fetch();

        // Verify the password
        if ($user && password_verify($password, $user['password'])) {

            // Regenerate session ID for security
            session_regenerate_id(true);

            // Store user information in the session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'student') {

                $_SESSION['name'] = $user['full_name'] ?? 'Student';

                redirect('/DivCodes/student/welcome.php');

            } elseif ($user['role'] === 'admin') {

                $_SESSION['name'] = 'Admin';

                redirect('/DivCodes/admin/index.php');
            }

        } else {

            $error = 'Invalid username/email or password.';

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | DivCodes Academy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #F7F5EF;
            font-family: 'DM Sans', sans-serif;
            color: #173C35;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* Left branding section */

        .brand-section {
            width: 48%;
            min-height: 100vh;
            background: #173C35;
            color: white;
            padding: 55px 8%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-section::before,
        .brand-section::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-section::before {
            width: 430px;
            height: 430px;
            right: -170px;
            top: 12%;
            animation: rotateShape 25s linear infinite;
        }

        .brand-section::after {
            width: 300px;
            height: 300px;
            right: -100px;
            top: 23%;
            animation: rotateShape 18s linear infinite reverse;
        }

        .brand-logo {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -1px;
            z-index: 1;
        }

        .brand-logo span {
            color: #D98B59;
        }

        .brand-content {
            max-width: 480px;
            z-index: 1;
            animation: fadeUp 1s ease;
        }

        .brand-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 4.5vw, 62px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .brand-content h1 span {
            color: #D98B59;
        }

        .brand-content p {
            color: rgba(255,255,255,0.75);
            line-height: 1.8;
            font-size: 15px;
            max-width: 400px;
        }

        .brand-footer {
            color: rgba(255,255,255,0.55);
            font-size: 13px;
            z-index: 1;
        }

        /* Right login section */

        .form-section {
            width: 52%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 25px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            animation: fadeUp 0.9s ease;
        }

        .mobile-logo {
            display: none;
        }

        .login-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-group {
            margin-bottom: 23px;
            border: 1px solid #deded6;
            border-radius: 10px;
            overflow: hidden;
            background: white;
            transition: 0.3s;
        }

        .input-group:focus-within {
            border-color: #D98B59;
            box-shadow: 0 0 0 3px rgba(217,139,89,0.12);
        }

        .input-group-text {
            background: white;
            border: none;
            color: #8b938e;
            padding-left: 15px;
        }

        .form-control {
            border: none;
            padding: 14px 12px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .form-control:focus {
            border: none;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #173C35;
            color: white;
            font-weight: 600;
            font-size: 15px;
            margin-top: 8px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #24564C;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(23,60,53,0.15);
        }

        .signup-link {
            margin-top: 28px;
            text-align: center;
            font-size: 14px;
            color: #777;
        }

        .signup-link a {
            color: #D98B59;
            text-decoration: none;
            font-weight: 700;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            background: #fff0ed;
            color: #a33b2e;
            border: 1px solid #f3d0ca;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-bottom {
            text-align: center;
            margin-top: 45px;
            color: #aaa;
            font-size: 12px;
        }

        /* Animations */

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

        @keyframes rotateShape {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive design */

        @media (max-width: 900px) {
            .brand-section {
                width: 42%;
                padding: 40px 5%;
            }

            .form-section {
                width: 58%;
            }
        }

        @media (max-width: 700px) {
            .login-wrapper {
                display: block;
            }

            .brand-section {
                display: none;
            }

            .form-section {
                width: 100%;
                padding: 45px 25px;
            }

            .mobile-logo {
                display: block;
                margin-bottom: 45px;
                font-size: 25px;
                font-weight: 700;
            }

            .mobile-logo span {
                color: #D98B59;
            }

            .login-card h2 {
                font-size: 32px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- Left Branding Section -->

    <section class="brand-section">

        <div class="brand-logo">
            Div<span>Codes</span>
        </div>

        <div class="brand-content">

            <h1>
                Welcome<br>
                <span>Back.</span>
            </h1>

            <p>
                Continue your learning journey with DivCodes Academy.
                Sign in and take the next step toward your goals.
            </p>

        </div>

        <div class="brand-footer">
            © 2026 DivCodes Academy. All rights reserved.
        </div>

    </section>


    <!-- Right Login Form -->

    <section class="form-section">

        <div class="login-card">

            <div class="mobile-logo">
                Div<span>Codes</span>
            </div>

            <h2>Sign In</h2>

            <p class="login-subtitle">
                Enter your account details to continue.
            </p>

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Username or Email
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="text"
                            name="identifier"
                            class="form-control"
                            placeholder="Enter your username or email"
                            value="<?= htmlspecialchars($identifier) ?>"
                            required
                        >

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >

                    </div>

                </div>


                <button type="submit" class="login-btn">
                    Sign In
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>


            <div class="signup-link">
                Don't have an account?
                <a href="signup.php">Create Account</a>
            </div>

            <div class="form-bottom">
                Learning today. Building tomorrow.
            </div>

        </div>

    </section>

</div>

</body>
</html>
