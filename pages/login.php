<?php
require '../includes/header.php';
require '../config/db.php';
require '../includes/functions.php';
?>

<h2>Login</h2>

<?php
if(isset($_GET['msg']) && $_GET['msg'] == 'logout') {
    echo "<p style='color:green;font-weight:bold;'>You have been logged out successfully!</p>";
}

if($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $db = getDB();
    $q = $db->prepare("SELECT u.*, c.name as cname, p.name as pname FROM users u
                       LEFT JOIN companies c ON u.id = c.user_id
                       LEFT JOIN passengers p ON u.id = p.user_id
                       WHERE u.email = ?");
    $q->execute([$email]);
    $user = $q->fetch();

    if($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['type'] = $user['type'];
        $_SESSION['name'] = $user['cname'] ?? $user['pname'];

        if($user['type'] == 'company') {
            redirect("company/home.php");
        } else {
            redirect("passenger/home.php");
        }
    } else {
        showMessage("Wrong email or password!", "red");
    }
}
?>

<form method="POST">
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" class="btn">Login</button>
</form>
<br>
<a href="register.php">Register here</a>

<?php require '../includes/footer.php'; ?>