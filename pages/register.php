<?php require '../includes/header.php'; ?>
<?php require '../config/db.php'; ?>
<?php require '../includes/functions.php'; ?>

<h2>Register</h2>

<?php
if($_POST) {
    $email = clean($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tel = clean($_POST['tel']);
    $type = $_POST['type'];
    $name = clean($_POST['name']);

    $db = getDB();
    $check = $db->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);

    if($check->rowCount() > 0) {
        showMessage("Email already exists!", "red");
    } else {
        $db->beginTransaction();
        $q = $db->prepare("INSERT INTO users (type, email, password, tel) VALUES (?, ?, ?, ?)");
        $q->execute([$type, $email, $pass, $tel]);
        $id = $db->lastInsertId();

        if($type == 'company') {
            $q = $db->prepare("INSERT INTO companies (user_id, name) VALUES (?, ?)");
            $q->execute([$id, $name]);
        } else {
            $q = $db->prepare("INSERT INTO passengers (user_id, name) VALUES (?, ?)");
            $q->execute([$id, $name]);
        }
        $db->commit();
        showMessage("Registered successfully! <a href='login.php'>Login now</a>");
    }
}
?>

<form method="POST">
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Phone: <input type="tel" name="tel"><br><br>
    Name: <input type="text" name="name" required><br><br>

    <input type="radio" name="type" value="company" required> Company
    <input type="radio" name="type" value="passenger"> Passenger<br><br>

    <button type="submit" class="btn">Register</button>
</form>

<?php require '../includes/footer.php'; ?>