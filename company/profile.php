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

// Get company full details  
$q = $db->prepare("SELECT c.*, u.name, u.email, u.tel, u.balance FROM companies c 
                   JOIN users u ON c.user_id = u.id WHERE c.user_id = ?");
$q->execute([$userId]);
$company = $q->fetch();

$pageTitle = "Company Profile";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Company Profile</h1>
        <p class="page-subtitle">View your company information</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Profile Information</h2>
            <a href="edit_profile.php" class="btn btn-primary btn-sm">Edit Profile</a>
        </div>
        
        <div class="profile-header">
            <div class="img-placeholder" style="width: 150px; height: 150px;">
                <?php if (!empty($company['logo'])): ?>
                    <img src="../<?php echo htmlspecialchars($company['logo']); ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <p>No Logo</p>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h3 class="profile-name"><?php echo htmlspecialchars($company['name'] ?? 'Company'); ?></h3>
                <?php if ($company['bio']): ?>
                    <p class="profile-bio"><?php echo nl2br(htmlspecialchars($company['bio'])); ?></p>
                <?php endif; ?>
                
                <div class="profile-details" style="margin-top: 2rem;">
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
                        <span class="detail-label">Location:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($company['location'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Account Balance:</span>
                        <span class="detail-value" style="color: var(--primary-color); font-size: 1.25rem;">
                            $<?php echo number_format($company['balance'] ?? 0, 2); ?>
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

