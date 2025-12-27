<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $tel = clean($_POST['tel'] ?? '');
    $type = $_POST['type'] ?? '';
    $name = clean($_POST['name'] ?? '');

    if (empty($email) || empty($password) || empty($type) || empty($name)) {
        $message = 'Please fill in all required fields!';
        $messageClass = 'error-message';
    } elseif (!in_array($type, ['company', 'passenger'], true)) {
        $message = 'Invalid account type!';
        $messageClass = 'error-message';
    } else {
        $db = getDB();
        $check = $db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = 'Email already exists!';
            $messageClass = 'error-message';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            try {
                $db->beginTransaction();
                
                $q = $db->prepare("INSERT INTO users (name, email, password, tel, type, balance) VALUES (?, ?, ?, ?, ?, 0.00)");
                $q->execute([$name, $email, $hashedPassword, $tel, $type]);
                $userId = (int)$db->lastInsertId();

                // Create empty role profile row
                if ($type === 'company') {
                    $q = $db->prepare("INSERT INTO companies (user_id) VALUES (?)");
                    $q->execute([$userId]);
                } else {
                    $q = $db->prepare("INSERT INTO passengers (user_id) VALUES (?)");
                    $q->execute([$userId]);
                }

                $db->commit();

                $_SESSION['user_id'] = $userId;
                $_SESSION['type'] = $type;
                $_SESSION['name'] = $name;

                redirect($type === 'company' ? "register_company.php" : "register_passenger.php");
            } catch (Exception $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $message = 'Error creating account: ' . $e->getMessage();
                $messageClass = 'error-message';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up | Flight Booking</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-left">
            <div class="auth-header">
                <h1 class="auth-title">Get Started Now</h1>
                <p class="auth-subtitle">Create your account to start booking flights</p>
            </div>

            <?php if ($message): ?>
                <p class="<?php echo $messageClass; ?>"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="POST" class="auth-form" autocomplete="on">
                <div class="form-group">
                    <label class="label" for="name">Full Name</label>
                    <input class="input" type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label class="label" for="email">Email address</label>
                    <input class="input" type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label class="label" for="tel">Phone Number</label>
                    <input class="input" type="tel" id="tel" name="tel">
                </div>

                <div class="form-group">
                    <label class="label" for="password">Password</label>
                    <input class="input" type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label class="label">Account Type</label>
                    <div class="type-buttons">
                        <label class="type-btn">
                            <input type="radio" name="type" value="company" required style="display: none;">
                            <span>Company</span>
                        </label>
                        <label class="type-btn">
                            <input type="radio" name="type" value="passenger" style="display: none;">
                            <span>Passenger</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Sign Up</button>

                <p class="switch-links">
                    Already have an account?
                    <a href="login.php">Sign In</a>
                </p>
            </form>
        </div>
        <div class="auth-right"></div>
    </div>
</div>
<script>
    document.querySelectorAll('.type-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.type-btn').forEach(b => {
                b.style.backgroundColor = '#f9fafb';
                b.style.borderColor = '#e5e7eb';
                b.style.color = '#111827';
            });
            this.style.backgroundColor = '#ecfdf3';
            this.style.borderColor = '#16a34a';
            this.style.color = '#14532d';
            this.querySelector('input[type="radio"]').checked = true;
        });
    });
</script>
</body>
</html>


