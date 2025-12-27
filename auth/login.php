<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$message = '';
$messageClass = '';

if (isset($_GET['msg']) && $_GET['msg'] === 'logout') {
    $message = 'You have been logged out successfully!';
    $messageClass = 'success-message';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = 'Please enter both email and password!';
        $messageClass = 'error-message';
    } else {
        $db = getDB();
        $q = $db->prepare("SELECT * FROM users WHERE email = ?");
        $q->execute([$email]);
        $user = $q->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['type'] = $user['type'];
            $_SESSION['name'] = $user['name'];

            redirect($user['type'] === 'company' ? "../company/home.php" : "../passenger/home.php");
        } else {
            $message = 'Wrong email or password!';
            $messageClass = 'error-message';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Flight Booking</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-left">
            <div class="auth-header">
                <h1 class="auth-title">Welcome back!</h1>
                <p class="auth-subtitle">Enter your credentials to access your account</p>
            </div>

            <?php if ($message): ?>
                <p class="<?php echo $messageClass; ?>"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="POST" class="auth-form" autocomplete="on">
                <div class="form-group">
                    <label class="label" for="email">Email address</label>
                    <input class="input" type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label class="label" for="password">Password</label>
                    <input class="input" type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn-primary">Login</button>

                <p class="switch-links">
                    Don't have an account?
                    <a href="register.php">Sign Up</a>
                </p>
            </form>
        </div>
        <div class="auth-right"></div>
    </div>
</div>
</body>
</html>


