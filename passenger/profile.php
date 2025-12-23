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

// Get passenger full details
$q = $db->prepare("SELECT p.*, u.name, u.email, u.tel, u.balance FROM passengers p 
                   JOIN users u ON p.user_id = u.id WHERE p.user_id = ?");
$q->execute([$userId]);
$passenger = $q->fetch();

$pageTitle = "Passenger Profile";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Passenger Profile</h1>
        <p class="page-subtitle">View your information</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Profile Information</h2>
            <a href="edit_profile.php" class="btn btn-primary btn-sm">Edit Profile</a>
        </div>
        
        <div class="profile-header">
            <div class="img-placeholder" style="width: 150px; height: 150px;">
                <?php if (!empty($passenger['photo'])): ?>
                    <img src="../<?php echo htmlspecialchars($passenger['photo']); ?>" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <p>No Photo</p>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h3 class="profile-name"><?php echo htmlspecialchars($passenger['name'] ?? 'Passenger'); ?></h3>
                
                <div class="profile-details" style="margin-top: 2rem;">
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
                        <span class="detail-value" style="color: var(--primary-color); font-size: 1.25rem;">
                            $<?php echo number_format($passenger['balance'] ?? 0, 2); ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Passport:</span>
                        <span class="detail-value">
                            <?php if (!empty($passenger['passport_img'])): ?>
                                <a href="../<?php echo htmlspecialchars($passenger['passport_img']); ?>" target="_blank" class="btn btn-secondary btn-sm">View Passport</a>
                            <?php else: ?>
                                Not uploaded
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 2rem;">
        <a href="home.php" class="btn btn-secondary">Back to Home</a>
        <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
    </div>
</div>

<?php require '../includes/footer.php'; ?>

