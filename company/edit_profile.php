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

// Get current company data
$q = $db->prepare("SELECT c.*, u.name FROM companies c 
                   JOIN users u ON c.user_id = u.id WHERE c.user_id = ?");
$q->execute([$userId]);
$company = $q->fetch();

$pageTitle = "Edit Profile";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Edit Profile</h1>
        <p class="page-subtitle">Update your company information</p>
    </div>

    <div id="message-container"></div>

    <div class="card">
        <form id="edit-profile-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_company_profile">
            
            <div class="form-group">
                <label class="form-label" for="logo">Company Logo</label>
                <div class="img-placeholder" style="width: 150px; height: 150px; margin-bottom: 1rem;">
                    <?php if (!empty($company['logo'])): ?>
                        <img id="logo-preview" src="../<?php echo htmlspecialchars($company['logo']); ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <p id="logo-placeholder">Upload Logo</p>
                        <img id="logo-preview" src="" alt="Logo Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                    <?php endif; ?>
                </div>
                <input type="file" id="logo" name="logo" accept="image/*" class="form-input" onchange="previewLogo(this)">
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Company Name *</label>
                <input type="text" id="name" name="name" class="form-input" 
                       value="<?php echo htmlspecialchars($company['name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="bio">Bio</label>
                <textarea id="bio" name="bio" class="form-textarea" rows="4"><?php echo htmlspecialchars($company['bio'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Address</label>
                <input type="text" id="address" name="address" class="form-input" 
                       value="<?php echo htmlspecialchars($company['address'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="location">Location</label>
                <input type="text" id="location" name="location" class="form-input" 
                       value="<?php echo htmlspecialchars($company['location'] ?? ''); ?>">
            </div>

            <div class="form-group" style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update Profile</button>
                <a href="profile.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewLogo(input) {
    const preview = document.getElementById('logo-preview');
    const placeholder = document.getElementById('logo-placeholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.getElementById('edit-profile-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('../api/auth_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const messageContainer = document.getElementById('message-container');
        if (data.success) {
            messageContainer.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            setTimeout(() => {
                window.location.href = 'profile.php';
            }, 1500);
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

