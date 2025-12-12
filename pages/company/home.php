<?php
require '../../includes/header.php';
require '../../config/db.php';
require '../../includes/functions.php';

if(!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') {
    redirect("../login.php");
}
?>

<h2>Company Dashboard</h2>
<p><a href="add_flight.php">Add New Flight</a> | <a href="my_flights.php">My Flights</a> | <a href="profile.php">Profile</a></p>

<h3>Your Flights</h3>
<?php
$db = getDB();
$q = $db->prepare("SELECT * FROM flights WHERE company_id = ? ORDER BY id DESC");
$q->execute([$_SESSION['user_id']]);
$flights = $q->fetchAll();
?>

<?php if(count($flights) == 0): ?>
    <p>No flights yet. <a href="add_flight.php">Add your first flight</a></p>
<?php else: ?>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Itinerary</th>
        <th>Fees</th>
        <th>Start Time</th>
        <th>Action</th>
    </tr>
    <?php foreach($flights as $f): ?>
    <tr>
        <td><?php echo $f['id']; ?></td>
        <td><?php echo $f['name']; ?></td>
        <td><?php echo $f['itinerary']; ?></td>
        <td>$<?php echo $f['fees']; ?></td>
        <td><?php echo $f['start_time']; ?></td>
        <td><a href="flight_details.php?id=<?php echo $f['id']; ?>">View Details</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<?php require '../../includes/footer.php'; ?>