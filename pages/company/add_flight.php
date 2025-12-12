<?php require '../../includes/header.php'; ?>
<?php require '../../config/db.php'; ?>
<?php
if(!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') {
    redirect("../login.php");
}

$message = "";
if($_POST) {
    $name       = clean($_POST['name']);
    $itinerary  = clean($_POST['itinerary']);      // e.g. Cairo,Dubai,London
    $fees       = $_POST['fees'];
    $max_pass   = $_POST['max_passengers'];
    $start      = $_POST['start_time'];
    $end        = $_POST['end_time'] ?? null;

    $db = getDB();
    $q = $db->prepare("INSERT INTO flights
        (company_id, name, itinerary, fees, max_passengers, start_time, end_time)
        VALUES (?, ?, ?, ?, ?, ?, ?)");

           $q->execute([$_SESSION['user_id'], $name, $itinerary, $fees, $max_pass, $start, $end]);
           showMessage("Flight added successfully!", "green");

    showMessage("Flight added successfully!", "green");
}
?>

<h2>Add New Flight</h2>
<?php if($message) echo $message; ?>

<form method="POST">
    Flight Name: <input type="text" name="name" required><br><br>
    Itinerary (cities separated by comma):<br>
    <textarea name="itinerary" required></textarea><br><br>

    Fees ($): <input type="number" step="0.01" name="fees" required><br><br>
    Max Passengers: <input type="number" name="max_passengers" required><br><br>

    Start Date & Time: <input type="datetime-local" name="start_time" required><br><br>
    End Date & Time (optional): <input type="datetime-local" name="end_time"><br><br>

    <button type="submit" class="btn">Add Flight</button>
    <a href="home.php">Back to Home</a>
</form>

<?php require '../../includes/footer.php'; ?>