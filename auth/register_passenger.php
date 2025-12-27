<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['type'] ?? '') !== 'passenger') {
    redirect("login.php");
}

$db = getDB();
$userId = (int)$_SESSION['user_id'];

$q = $db->prepare("SELECT u.name, u.email, u.tel, p.photo, p.passport_img
                   FROM users u
                   JOIN passengers p ON p.user_id = u.id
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
    $photoPath = null;
    $passportPath = null;

    $savedPhoto = saveUpload('photo', __DIR__ . '/../assets/images/users');
    if ($savedPhoto) {
        $photoPath = 'assets/images/users/' . basename($savedPhoto);
    }

    $savedPassport = saveUpload('passport_img', __DIR__ . '/../assets/images/users');
    if ($savedPassport) {
        $passportPath = 'assets/images/users/' . basename($savedPassport);
    }

    $q = $db->prepare("UPDATE passengers SET photo = COALESCE(?, photo), passport_img = COALESCE(?, passport_img) WHERE user_id = ?");
    $q->execute([$photoPath, $passportPath, $userId]);

    $message = 'Passenger profile completed successfully!';
    $messageClass = 'alert-success';
    redirect("../passenger/home.php");
}

$pageTitle = "Complete Passenger Profile";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Complete Passenger Profile</h1>
        <p class="page-subtitle">Add your details to start booking flights</p>
    </div>

    <?php if ($message): ?>
        <div class="<?php echo $messageClass; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label" for="photo">Profile Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label" for="passport_img">Passport Image</label>
                <input type="file" id="passport_img" name="passport_img" accept="image/*" class="form-input">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Finish</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


