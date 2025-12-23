<?php
session_start();

// If logged in, go to correct dashboard
if (isset($_SESSION['user_id'], $_SESSION['type'])) {
    if ($_SESSION['type'] === 'company') {
        header('Location: company/home.php');
        exit();
    }
    if ($_SESSION['type'] === 'passenger') {
        header('Location: passenger/home.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Booking</title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
<div class="container" style="padding-top: 4rem;">
    <div class="card" style="max-width: 680px; margin: 0 auto;">
        <div class="page-header" style="margin-bottom: 1rem;">
            <h1 class="page-title">Flight Booking</h1>
            <p class="page-subtitle">Login or create an account to continue</p>
        </div>

        <div style="display:flex; gap: 1rem; flex-wrap: wrap;">
            <a class="btn btn-primary" href="auth/login.php">Login</a>
            <a class="btn btn-secondary" href="auth/register.php">Register</a>
        </div>
    </div>
</div>
</body>
</html>


