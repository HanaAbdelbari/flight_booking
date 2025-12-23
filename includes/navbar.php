<?php
// Navigation bar - automatically determines correct paths based on user type
if (!isset($_SESSION)) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$userType = $_SESSION['type'] ?? null;
$userName = $_SESSION['name'] ?? 'User';
?>

<?php if ($isLoggedIn): ?>
<header class="main-header">
    <nav class="nav-container">
        <a href="<?php echo $userType === 'company' ? '/flight_booking/company/home.php' : '/flight_booking/passenger/home.php'; ?>" class="logo">
            ✈️ Flight Booking
        </a>
        <ul class="nav-links">
            <?php if ($userType === 'company'): ?>
                <li><a href="/flight_booking/company/home.php">Home</a></li>
                <li><a href="/flight_booking/company/add_flight.php">Add Flight</a></li>
                <li><a href="/flight_booking/company/profile.php">Profile</a></li>
                <li><a href="/flight_booking/company/messages.php">Messages</a></li>
            <?php else: ?>
                <li><a href="/flight_booking/passenger/home.php">Home</a></li>
                <li><a href="/flight_booking/passenger/search.php">Search Flights</a></li>
                <li><a href="/flight_booking/passenger/profile.php">Profile</a></li>
                <li><a href="/flight_booking/passenger/messages.php">Messages</a></li>
            <?php endif; ?>
            <li><a href="/flight_booking/auth/logout.php">Logout</a></li>
        </ul>
        <div class="user-info">
            <div class="user-avatar">
                <span><?php echo strtoupper(substr($userName, 0, 1)); ?></span>
            </div>
            <span><?php echo htmlspecialchars($userName); ?></span>
        </div>
    </nav>
</header>
<?php endif; ?>

