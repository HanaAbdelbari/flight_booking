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

// Get current passenger data
$q = $db->prepare("SELECT p.*, u.name FROM passengers p 
                   JOIN users u ON p.user_id = u.id WHERE p.user_id = ?");
$q->execute([$userId]);
$passenger = $q->fetch();

$pageTitle = "Edit Profile";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Edit Profile</h1>
        <p class="page-subtitle">Update your information</p>
    </div>

    <div id="message-container"></div>

    <div class="card">
        <form id="edit-profile-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_passenger_profile">
            
            <div class="form-group">
                <label class="form-label" for="name">Full Name *</label>
                <input type="text" id="name" name="name" class="form-input" 
                       value="<?php echo htmlspecialchars($passenger['name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="photo">Profile Photo</label>
                <div class="img-placeholder" style="width: 150px; height: 150px; margin-bottom: 1rem;">
                    <?php if (!empty($passenger['photo'])): ?>
                        <img id="photo-preview" src="../<?php echo htmlspecialchars($passenger['photo']); ?>" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <p id="photo-placeholder">Upload Photo</p>
                        <img id="photo-preview" src="" alt="Photo Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                    <?php endif; ?>
                </div>
                <input type="file" id="photo" name="photo" accept="image/*" class="form-input" onchange="previewPhoto(this)">
            </div>

            <div class="form-group">
                <label class="form-label" for="passport">Passport Image</label>
                <div class="img-placeholder" style="width: 200px; height: 150px; margin-bottom: 1rem;">
                    <?php if (!empty($passenger['passport_img'])): ?>
                        <img id="passport-preview" src="../<?php echo htmlspecialchars($passenger['passport_img']); ?>" alt="Passport" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <p id="passport-placeholder">Upload Passport</p>
                        <img id="passport-preview" src="" alt="Passport Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                    <?php endif; ?>
                </div>
                <input type="file" id="passport" name="passport_img" accept="image/*" class="form-input" onchange="previewPassport(this)">
            </div>

            <div class="form-group" style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update Profile</button>
                <a href="profile.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewPhoto(input) {
    const preview = document.getElementById('photo-preview');
    const placeholder = document.getElementById('photo-placeholder');
    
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

function previewPassport(input) {
    const preview = document.getElementById('passport-preview');
    const placeholder = document.getElementById('passport-placeholder');
    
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

