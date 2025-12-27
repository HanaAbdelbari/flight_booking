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

// Get company info
$q = $db->prepare("SELECT c.*, u.name, u.email, u.tel, u.balance FROM companies c 
                   JOIN users u ON c.user_id = u.id WHERE c.user_id = ?");
$q->execute([$userId]);
$company = $q->fetch();

// If no company record, redirect to complete profile
if (!$company) {
    redirect("../auth/register_company.php");
}

// Get company ID for flights (user_id is the PK in companies table)
$companyId = $company['user_id'] ?? null;

// Get flights
$flights = [];
if ($companyId) {
    $q = $db->prepare("SELECT f.*, 
                       (SELECT COUNT(*) FROM bookings WHERE flight_id = f.id AND status = 'registered') as registered_count,
                       (SELECT COUNT(*) FROM bookings WHERE flight_id = f.id AND status = 'pending') as pending_count
                       FROM flights f 
                       WHERE f.company_id = ? 
                       ORDER BY f.created_at DESC");
    $q->execute([$companyId]);
    $flights = $q->fetchAll();
}

$pageTitle = "Company Dashboard";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Welcome back, <?php echo htmlspecialchars($company['name'] ?? $_SESSION['name']); ?>!</h1>
        <p class="page-subtitle">Manage your flights and bookings</p>
    </div>

    <!-- Company Info Card -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Company Information</h2>
        </div>
        <div class="profile-header">
            <div class="img-placeholder" style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; flex-shrink: 0;">
                <?php if ($company['logo']): ?>
                    <img src="../<?php echo htmlspecialchars($company['logo']); ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <p>Logo</p>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h3 class="profile-name"><?php echo htmlspecialchars($company['name'] ?? 'Company'); ?></h3>
                <?php if ($company['bio']): ?>
                    <p class="profile-bio"><?php echo htmlspecialchars($company['bio']); ?></p>
                <?php endif; ?>
                <div class="profile-details">
                    <div class="detail-item">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($company['email']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($company['tel'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Address:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($company['address'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Account Balance:</span>
                        <span class="detail-value">$<?php echo number_format($company['balance'] ?? 0, 2); ?></span>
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
            <a href="add_flight.php" class="btn btn-primary">+ Add New Flight</a>
            <a href="profile.php" class="btn btn-secondary">View Profile</a>
            <a href="edit_profile.php" class="btn btn-secondary">Edit Profile</a>
            <a href="messages.php" class="btn btn-secondary">Messages</a>
        </div>
    </div>

    <!-- Flights List -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Your Flights</h2>
            <a href="add_flight.php" class="btn btn-primary btn-sm">+ Add Flight</a>
        </div>

        <?php if (count($flights) == 0): ?>
            <div class="empty-state">
                <div class="empty-state-icon">✈️</div>
                <h3>No flights yet</h3>
                <p>Start by adding your first flight</p>
                <a href="add_flight.php" class="btn btn-primary mt-2">Add Your First Flight</a>
            </div>
        <?php else: ?>
            <div class="flights-grid">
                <?php foreach ($flights as $flight): ?>
                    <div class="flight-card" style="cursor: pointer;" onclick="viewFlightDetails(<?php echo $flight['id']; ?>)">
                        <div class="flight-header">
                            <div>
                                <div class="flight-id">Flight ID: <?php echo htmlspecialchars($flight['flight_id']); ?></div>
                                <h3 class="flight-name"><?php echo htmlspecialchars($flight['name']); ?></h3>
                            </div>
                            <span class="flight-status <?php echo $flight['status'] == 'completed' ? 'status-completed' : 'status-active'; ?>">
                                <?php echo ucfirst($flight['status']); ?>
                            </span>
                        </div>
                        <p class="flight-itinerary">
                            <?php echo htmlspecialchars($flight['itinerary'] ?? 'N/A'); ?>
                        </p>
                        <div class="flight-details">
                            <div>
                                <div class="flight-fees">$<?php echo number_format($flight['fees'], 2); ?></div>
                                <div class="flight-passengers">
                                    Registered: <?php echo $flight['registered_count']; ?> / 
                                    Pending: <?php echo $flight['pending_count']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require '../includes/footer.php'; ?>

