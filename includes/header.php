<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Flight Booking System</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        a { color: blue; text-decoration: none; }
        .btn { padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer; }
        .btn-danger { background: red; }
    </style>
</head>
<body>
<h1>Flight Booking Website</h1>
<?php if(isset($_SESSION['user_id'])): ?>
    Welcome <b><?php echo $_SESSION['name']; ?></b>
    | <a href="../logout.php">Logout</a>
    <hr>
<?php endif; ?>