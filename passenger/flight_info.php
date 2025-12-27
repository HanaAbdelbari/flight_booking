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
$flightId = $_GET['id'] ?? 0;

// Get flight details
$q = $db->prepare("SELECT f.*, u.name as company_name, c.user_id as company_user_id,
                   (SELECT COUNT(*) FROM bookings WHERE flight_id = f.id AND status = 'registered') as booked_count
                   FROM flights f
                   JOIN companies c ON f.company_id = c.user_id
                   JOIN users u ON c.user_id = u.id
                   WHERE f.id = ?");
$q->execute([$flightId]);
$flight = $q->fetch();

if (!$flight) {
    redirect("search.php");
}

// Get passenger ID (user_id is the PK in passengers table)
$q = $db->prepare("SELECT user_id FROM passengers WHERE user_id = ?");
$q->execute([$userId]);
$passenger = $q->fetch();
$passengerId = $passenger['user_id'] ?? null;

// Check if already booked
$existingBooking = null;
if ($passengerId) {
    $q = $db->prepare("SELECT * FROM bookings WHERE flight_id = ? AND passenger_id = ?");
    $q->execute([$flightId, $passengerId]);
    $existingBooking = $q->fetch();
}

// Get user balance
$q = $db->prepare("SELECT balance FROM users WHERE id = ?");
$q->execute([$userId]);
$userBalance = $q->fetch()['balance'] ?? 0;

$availableSeats = $flight['max_passengers'] - $flight['booked_count'];
$isAvailable = $availableSeats > 0 && !$existingBooking && $flight['status'] == 'active';

$pageTitle = "Flight Information";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Flight Information</h1>
        <p class="page-subtitle"><?php echo htmlspecialchars($flight['name']); ?></p>
    </div>

    <div id="message-container"></div>

    <!-- Flight Information -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Flight Details</h2>
        </div>
        
        <div class="profile-details">
            <div class="detail-item">
                <span class="detail-label">Flight ID:</span>
                <span class="detail-value"><?php echo htmlspecialchars($flight['flight_id']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Flight Name:</span>
                <span class="detail-value"><?php echo htmlspecialchars($flight['name']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Company:</span>
                <span class="detail-value"><?php echo htmlspecialchars($flight['company_name']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Itinerary:</span>
                <span class="detail-value"><?php echo htmlspecialchars($flight['itinerary']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Fees:</span>
                <span class="detail-value" style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);">
                    $<?php echo number_format($flight['fees'], 2); ?>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Available Seats:</span>
                <span class="detail-value">
                    <?php echo $availableSeats; ?> / <?php echo $flight['max_passengers']; ?>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Departure:</span>
                <span class="detail-value"><?php echo date('Y-m-d H:i', strtotime($flight['start_time'])); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Arrival:</span>
                <span class="detail-value"><?php echo date('Y-m-d H:i', strtotime($flight['end_time'])); ?></span>
            </div>
        </div>
    </div>

    <!-- Booking Section -->
    <?php if ($isAvailable): ?>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Book This Flight</h2>
            </div>
            
            <div class="booking-summary">
                <h3>Booking Summary</h3>
                <div class="summary-item">
                    <span>Flight Fee:</span>
                    <span>$<?php echo number_format($flight['fees'], 2); ?></span>
                </div>
                <div class="summary-item">
                    <span>Your Balance:</span>
                    <span>$<?php echo number_format($userBalance, 2); ?></span>
                </div>
                <div class="summary-item">
                    <span>Total:</span>
                    <span>$<?php echo number_format($flight['fees'], 2); ?></span>
                </div>
            </div>
            
            <form id="booking-form">
                <input type="hidden" name="flight_id" value="<?php echo $flightId; ?>">
                
                <div class="form-group">
                    <label class="form-label">Payment Method *</label>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_type" value="account" required>
                            <div>
                                <strong>Pay from Account</strong>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin: 0.25rem 0 0 0;">
                                    Pay from your account balance
                                    <?php if ($userBalance < $flight['fees']): ?>
                                        <span style="color: #dc2626; font-weight: 600;">(Insufficient balance)</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_type" value="cash" required>
                            <div>
                                <strong>Cash Payment</strong>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin: 0.25rem 0 0 0;">
                                    Pay directly to the company (Pending approval)
                                </p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-group" style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Book Flight</button>
                    <a href="search.php" class="btn btn-secondary">Back to Search</a>
                </div>
            </form>
        </div>

        <!-- Message Company -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Contact Company</h2>
            </div>
            <p>Have questions about this flight? Send a message to <?php echo htmlspecialchars($flight['company_name']); ?>.</p>
            <a href="messages.php?receiver_id=<?php echo $flight['company_user_id']; ?>" class="btn btn-secondary">Send Message</a>
        </div>
    <?php elseif ($existingBooking): ?>
        <div class="card">
            <div class="alert alert-info">
                <strong>You have already booked this flight!</strong>
                <p>Status: <?php echo ucfirst($existingBooking['status']); ?></p>
                <a href="home.php" class="btn btn-primary mt-2">View My Flights</a>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="alert alert-error">
                <strong>Flight is not available!</strong>
                <p><?php echo $availableSeats <= 0 ? 'This flight is fully booked.' : 'This flight is no longer active.'; ?></p>
                <a href="search.php" class="btn btn-primary mt-2">Search Other Flights</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('booking-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!confirmBooking()) {
        return;
    }
    
    const formData = new FormData(this);
    formData.append('action', 'book_flight');
    
    fetch('../api/booking_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const messageContainer = document.getElementById('message-container');
        if (data.success) {
            messageContainer.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            setTimeout(() => {
                window.location.href = 'home.php';
            }, 2000);
        } else {
            messageContainer.innerHTML = '<div class="alert alert-error">' + data.error + '</div>';
        }
    })
    .catch(error => {
        document.getElementById('message-container').innerHTML = '<div class="alert alert-error">Error: ' + error + '</div>';
    });
});
</script>

<?php require '../includes/footer.php'; ?>

