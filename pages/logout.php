<?php

session_start();

// Clear everything
$_SESSION = array();           // Empty all session data
session_destroy();

// clear session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

header("Location: login.php?msg=logout");
exit();
?>