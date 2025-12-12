<?php require '../../includes/header.php'; ?>
<?php require '../../config/db.php'; ?>
<?php
if(!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') redirect("../login.php");
?>

<h2>My Flights</h2>
<a href="add_flight.php">+ Add New Flight</a> | <a href="home.php">Home</a><br><br>

<?php
$db = getDB();
$q = $db->prepare("SELECT * FROM flights WHERE company_id = ? ORDER BY id DESC");
$q->execute([$_SESSION['user_id']]);
$flights = $q->fetchAll();

if(empty($flights)) {
    echo "<p>No flights yet. <a href='add_flight.php'>Add one</a></p>";
} else {
    echo "<table>
        <tr><th>ID</th><th>Name</th><th>Itinerary</th><th>Fees</th><th>Passengers</th><th>Start</th><th>Action</th></tr>";
    foreach($flights as $f) {
        echo "<tr>
            <td>{$f['id']}</td>
            <td>{$f['name']}</td>
            <td>{$f['itinerary']}</td>
            <td>\${$f['fees']}</td>
            <td>{$f['max_passengers']}</td>
            <td>{$f['start_time']}</td>
            <td><a href='flight_details.php?id={$f['id']}'>View Details</a></td>
        </tr>";
    }
    echo "</table>";
}
?>

<?php require '../../includes/footer.php'; ?>