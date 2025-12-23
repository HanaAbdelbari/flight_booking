<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['type'] ?? '') !== 'company') {
    redirect("login.php");
}

$db = getDB();
$userId = (int)$_SESSION['user_id'];

$q = $db->prepare("SELECT u.name, u.email, u.tel, c.bio, c.address, c.location, c.logo
                   FROM users u
                   JOIN companies c ON c.user_id = u.id
                   WHERE u.id = ?");
$q->execute([$userId]);
$profile = $q->fetch();

$message = '';
$messageClass = '';

function saveUpload(string $fieldName, string $targetDir): ?string {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $tmp = $_FILES[$fieldName]['tmp_name'];
    $orig = $_FILES[$fieldName]['name'] ?? 'upload';
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed, true)) {
        return null;
    }
    $fileName = uniqid('img_', true) . '.' . $ext;
    $dest = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $fileName;
    return move_uploaded_file($tmp, $dest) ? $dest : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bio = clean($_POST['bio'] ?? '');
    $address = clean($_POST['address'] ?? '');
    $location = clean($_POST['location'] ?? '');

    // Save logo if provided
    $logoPath = null;
    $saved = saveUpload('logo', __DIR__ . '/../assets/images/logos');
    if ($saved) {
        // Store web path
        $logoPath = 'assets/images/logos/' . basename($saved);
    }

    $q = $db->prepare("UPDATE companies SET bio = ?, address = ?, location = ?, logo = COALESCE(?, logo) WHERE user_id = ?");
    $q->execute([$bio, $address, $location, $logoPath, $userId]);

    $message = 'Company profile completed successfully!';
    $messageClass = 'alert-success';
    redirect("../company/home.php");
}

$pageTitle = "Complete Company Profile";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Complete Company Profile</h1>
        <p class="page-subtitle">Add your company details to start managing flights</p>
    </div>

    <?php if ($message): ?>
        <div class="<?php echo $messageClass; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label" for="logo">Company Logo</label>
                <input type="file" id="logo" name="logo" accept="image/*" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label" for="bio">Bio</label>
                <textarea id="bio" name="bio" class="form-textarea" rows="4"><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Address</label>
                <input type="text" id="address" name="address" class="form-input" value="<?php echo htmlspecialchars($profile['address'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="location">Location</label>
                <input type="text" id="location" name="location" class="form-input" value="<?php echo htmlspecialchars($profile['location'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Finish</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


