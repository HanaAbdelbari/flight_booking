<?php
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>Flight Booking System</title>
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="/flight_booking/assets/css/main.css">
    <link rel="stylesheet" href="/flight_booking/assets/css/auth.css">
    
    <!-- Role-specific CSS -->
    <?php if (isset($_SESSION['type'])): ?>
        <?php if ($_SESSION['type'] === 'company'): ?>
            <link rel="stylesheet" href="/flight_booking/assets/css/company.css">
        <?php else: ?>
            <link rel="stylesheet" href="/flight_booking/assets/css/passenger.css">
        <?php endif; ?>
        <link rel="stylesheet" href="/flight_booking/assets/css/flight.css">
    <?php endif; ?>
    
    <!-- Additional CSS if needed -->
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <?php require_once __DIR__ . '/navbar.php'; ?>
    
    <main class="main-content">
