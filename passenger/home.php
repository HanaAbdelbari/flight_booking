<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check auth
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'passenger') {
    redirect("../auth/login.php");
}

$db = getDB();
$userId = $_SESSION['user_id'];

// Get passenger info
$q = $db->prepare("SELECT p.*, u.name, u.email, u.tel, u.balance FROM passengers p 
                   JOIN users u ON p.user_id = u.id WHERE p.user_id = ?");
$q->execute([$userId]);
$passenger = $q->fetch();

// If no passenger record, redirect to complete profile
if (!$passenger) {
    redirect("../auth/register_passenger.php");
}

$passengerId = $passenger['user_id'] ?? null;

// Get current flights (pending + registered)
$currentFlights = [];
if ($passengerId) {
    $q = $db->prepare("SELECT f.*, u.name as company_name, b.status as booking_status, b.booking_date
                       FROM bookings b
                       JOIN flights f ON b.flight_id = f.id
                       JOIN companies c ON f.company_id = c.user_id
                       JOIN users u ON c.user_id = u.id
                       WHERE b.passenger_id = ? AND b.status IN ('pending', 'registered') AND f.status = 'active'
                       ORDER BY b.booking_date DESC");
    $q->execute([$passengerId]);
    $currentFlights = $q->fetchAll();
}

// Get completed flights
$completedFlights = [];
if ($passengerId) {
    $q = $db->prepare("SELECT f.*, u.name as company_name, b.booking_date
                       FROM bookings b
                       JOIN flights f ON b.flight_id = f.id
                       JOIN companies c ON f.company_id = c.user_id
                       JOIN users u ON c.user_id = u.id
                       WHERE b.passenger_id = ? AND (b.status = 'completed' OR f.status = 'completed')
                       ORDER BY b.booking_date DESC");
    $q->execute([$passengerId]);
    $completedFlights = $q->fetchAll();
}

$pageTitle = "Passenger Dashboard";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Welcome back, <?php echo htmlspecialchars($passenger['name'] ?? $_SESSION['name']); ?>!</h1>
        <p class="page-subtitle">Manage your flights and bookings</p>
    </div>

    <!-- Passenger Info Card -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Your Information</h2>
        </div>
        <div class="profile-header">
            <div class="img-placeholder" style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; flex-shrink: 0;">
                <?php if (!empty($passenger['photo'])): ?>
                    <img src="../<?php echo htmlspecialchars($passenger['photo']); ?>" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <p>Photo</p>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h3 class="profile-name"><?php echo htmlspecialchars($passenger['name'] ?? 'Passenger'); ?></h3>
                <div class="profile-details">
                    <div class="detail-item">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($passenger['email']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($passenger['tel'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Account Balance:</span>
                        <span class="detail-value">$<?php echo number_format($passenger['balance'] ?? 0, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Quick Actions</h2>
        </div>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="search.php" class="btn btn-primary">🔍 Search Flights</a>
            <a href="profile.php" class="btn btn-secondary">View Profile</a>
            <a href="edit_profile.php" class="btn btn-secondary">Edit Profile</a>
            <a href="messages.php" class="btn btn-secondary">Messages</a>
        </div>
    </div>

    <!-- Current Flights -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Current Flights (<?php echo count($currentFlights); ?>)</h2>
        </div>
        <?php if (count($currentFlights) == 0): ?>
            <div class="empty-state">
                <div class="empty-state-icon">✈️</div>
                <h3>No current flights</h3>
                <p>Search and book your next flight</p>
                <a href="search.php" class="btn btn-primary mt-2">Search Flights</a>
            </div>
        <?php else: ?>
            <div class="flights-grid">
                <?php foreach ($currentFlights as $flight): ?>
                    <div class="flight-card" style="cursor: pointer;" onclick="viewFlightInfo(<?php echo $flight['id']; ?>)">
                        <div class="flight-header">
                            <div>
                                <div class="flight-id">Flight ID: <?php echo htmlspecialchars($flight['flight_id']); ?></div>
                                <h3 class="flight-name"><?php echo htmlspecialchars($flight['name']); ?></h3>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                    <?php echo htmlspecialchars($flight['company_name']); ?>
                                </p>
                            </div>
                            <span class="flight-status <?php echo $flight['booking_status'] === 'registered' ? 'status-active' : 'status-pending'; ?>">
                                <?php echo ucfirst($flight['booking_status']); ?>
                            </span>
                        </div>
                        <p class="flight-itinerary">
                            <?php echo htmlspecialchars($flight['itinerary'] ?? 'N/A'); ?>
                        </p>
                        <div class="flight-details">
                            <div>
                                <div class="flight-fees">$<?php echo number_format($flight['fees'], 2); ?></div>
                                <div class="flight-passengers">
                                    Booked: <?php echo date('M d, Y', strtotime($flight['booking_date'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Completed Flights -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Completed Flights (<?php echo count($completedFlights); ?>)</h2>
        </div>
        <?php if (count($completedFlights) == 0): ?>
            <div class="empty-state">
                <p>No completed flights yet</p>
            </div>
        <?php else: ?>
            <div class="flights-grid">
                <?php foreach ($completedFlights as $flight): ?>
                    <div class="flight-card">
                        <div class="flight-header">
                            <div>
                                <div class="flight-id">Flight ID: <?php echo htmlspecialchars($flight['flight_id']); ?></div>
                                <h3 class="flight-name"><?php echo htmlspecialchars($flight['name']); ?></h3>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                    <?php echo htmlspecialchars($flight['company_name']); ?>
                                </p>
                            </div>
                            <span class="flight-status status-completed">Completed</span>
                        </div>
                        <p class="flight-itinerary">
                            <?php echo htmlspecialchars($flight['itinerary'] ?? 'N/A'); ?>
                        </p>
                        <div class="flight-details">
                            <div>
                                <div class="flight-fees">$<?php echo number_format($flight['fees'], 2); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require '../includes/footer.php'; ?>

