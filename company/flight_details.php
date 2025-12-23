<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check auth
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') {
    redirect("../auth/login.php");
}

$db = getDB();
$userId = $_SESSION['user_id'];
$flightId = $_GET['id'] ?? 0;

// Get company ID (user_id is the PK in companies table)
$q = $db->prepare("SELECT user_id FROM companies WHERE user_id = ?");
$q->execute([$userId]);
$company = $q->fetch();
$companyId = $company['user_id'];

// Get flight details
$q = $db->prepare("SELECT * FROM flights WHERE id = ? AND company_id = ?");
$q->execute([$flightId, $companyId]);
$flight = $q->fetch();

if (!$flight) {
    redirect("home.php");
}

// Get pending passengers
$q = $db->prepare("SELECT p.*, u.name, u.email, u.tel, b.booking_date, b.payment_type, b.id as booking_id
                   FROM bookings b
                   JOIN passengers p ON b.passenger_id = p.user_id
                   JOIN users u ON p.user_id = u.id
                   WHERE b.flight_id = ? AND b.status = 'pending'");
$q->execute([$flightId]);
$pendingPassengers = $q->fetchAll();

// Get registered passengers
$q = $db->prepare("SELECT p.*, u.name, u.email, u.tel, b.booking_date, b.payment_type, b.id as booking_id
                   FROM bookings b
                   JOIN passengers p ON b.passenger_id = p.user_id
                   JOIN users u ON p.user_id = u.id
                   WHERE b.flight_id = ? AND b.status = 'registered'");
$q->execute([$flightId]);
$registeredPassengers = $q->fetchAll();

$pageTitle = "Flight Details";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Flight Details</h1>
        <p class="page-subtitle"><?php echo htmlspecialchars($flight['name']); ?></p>
    </div>

    <div id="message-container"></div>

    <!-- Flight Information -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Flight Information</h2>
            <?php if ($flight['status'] != 'completed' && $flight['status'] != 'cancelled'): ?>
                <button onclick="cancelFlight(<?php echo $flight['id']; ?>)" class="btn btn-danger btn-sm">Cancel Flight</button>
            <?php endif; ?>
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
                <span class="detail-label">Itinerary:</span>
                <span class="detail-value"><?php echo htmlspecialchars($flight['itinerary']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Fees:</span>
                <span class="detail-value">$<?php echo number_format($flight['fees'], 2); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Max Passengers:</span>
                <span class="detail-value"><?php echo $flight['max_passengers']; ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Departure:</span>
                <span class="detail-value"><?php echo date('Y-m-d H:i', strtotime($flight['start_time'])); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Arrival:</span>
                <span class="detail-value"><?php echo date('Y-m-d H:i', strtotime($flight['end_time'])); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status:</span>
                <span class="detail-value">
                    <span class="flight-status <?php echo $flight['status'] == 'completed' ? 'status-completed' : 'status-active'; ?>">
                        <?php echo ucfirst($flight['status']); ?>
                    </span>
                </span>
            </div>
        </div>
    </div>

    <!-- Pending Passengers -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Pending Passengers (<?php echo count($pendingPassengers); ?>)</h2>
        </div>
        <?php if (count($pendingPassengers) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Booking Date</th>
                            <th>Payment Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingPassengers as $passenger): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($passenger['name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($passenger['email']); ?></td>
                                <td><?php echo htmlspecialchars($passenger['tel'] ?? 'N/A'); ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($passenger['booking_date'])); ?></td>
                                <td><?php echo ucfirst($passenger['payment_type']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No pending passengers</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Registered Passengers -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Registered Passengers (<?php echo count($registeredPassengers); ?>)</h2>
        </div>
        <?php if (count($registeredPassengers) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Booking Date</th>
                            <th>Payment Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registeredPassengers as $passenger): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($passenger['name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($passenger['email']); ?></td>
                                <td><?php echo htmlspecialchars($passenger['tel'] ?? 'N/A'); ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($passenger['booking_date'])); ?></td>
                                <td><?php echo ucfirst($passenger['payment_type']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No registered passengers</p>
            </div>
        <?php endif; ?>
    </div>

    <div style="margin-top: 2rem;">
        <a href="home.php" class="btn btn-secondary">Back to Home</a>
    </div>
</div>

<script>
function cancelFlight(flightId) {
    if (!confirm('Are you sure you want to cancel this flight? All registered passengers will be refunded.')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'cancel_flight');
    formData.append('flight_id', flightId);
    
    fetch('../api/flight_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error);
    });
}
</script>

<?php require '../includes/footer.php'; ?>

