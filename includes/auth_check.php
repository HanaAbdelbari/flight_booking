<?php
// Authentication check helper
// Include this file at the top of protected pages

if (!isset($_SESSION)) {
    session_start();
}

function requireAuth($allowedType = null) {
    if (!isset($_SESSION['user_id'])) {
        // Not logged in
        $currentPath = $_SERVER['PHP_SELF'];
        if (strpos($currentPath, '/auth/') === false) {
            header('Location: /flight_booking/auth/login.php');
            exit();
        }
    }
    
    // Check user type if specified
    if ($allowedType !== null && $_SESSION['type'] !== $allowedType) {
        // Wrong user type - redirect to their home
        if ($_SESSION['type'] === 'company') {
            header('Location: /flight_booking/company/home.php');
        } else {
            header('Location: /flight_booking/passenger/home.php');
        }
        exit();
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserType() {
    return $_SESSION['type'] ?? null;
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUserName() {
    return $_SESSION['name'] ?? 'User';
}
?>

