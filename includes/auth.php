<?php

// Start the session if it has not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Check if the user is logged in.
function isLoggedIn() {

    return isset($_SESSION['user_id']);

}


// Redirect the user to another page.
function redirect($page) {

    header("Location: " . $page);
    exit();

}


// Protect pages based on user role.
function requireRole($role) {

    // If the user is not logged in, redirect to login.
    if (!isLoggedIn()) {
        redirect("/DivCodes/login.php");
    }

    // If the user has the wrong role, redirect them.
    if ($_SESSION['role'] !== $role) {

        if ($_SESSION['role'] === 'admin') {
            redirect("/DivCodes/admin/index.php");
        } else {
            redirect("/DivCodes/student/welcome.php");
        }

    }

}

?>
