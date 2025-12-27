<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check auth
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'passenger') {
    redirect("../auth/login.php");
}

$db = getDB();
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

// Build search query
$flights = [];
if (!empty($from) || !empty($to)) {
    $query = "SELECT f.*, u.name as company_name,
              (SELECT COUNT(*) FROM bookings WHERE flight_id = f.id AND status = 'registered') as booked_count
              FROM flights f
              JOIN companies c ON f.company_id = c.user_id
              JOIN users u ON c.user_id = u.id
              WHERE f.status = 'active'";
    
    $params = [];
    
    if (!empty($from)) {
        $query .= " AND (f.itinerary LIKE ? OR f.itinerary LIKE ?)";
        $params[] = $from . "%";
        $params[] = "%" . $from . " →%";
    }
    
    if (!empty($to)) {
        $query .= " AND (f.itinerary LIKE ? OR f.itinerary LIKE ?)";
        $params[] = "%→ " . $to;
        $params[] = "%" . $to;
    }
    
    $query .= " ORDER BY f.start_time ASC";
    
    $q = $db->prepare($query);
    $q->execute($params);
    $flights = $q->fetchAll();
} else {
    // Show all available flights
    $q = $db->prepare("SELECT f.*, u.name as company_name,
                       (SELECT COUNT(*) FROM bookings WHERE flight_id = f.id AND status = 'registered') as booked_count
                       FROM flights f
                       JOIN companies c ON f.company_id = c.user_id
                       JOIN users u ON c.user_id = u.id
                       WHERE f.status = 'active'
                       ORDER BY f.start_time ASC
                       LIMIT 20");
    $q->execute();
    $flights = $q->fetchAll();
}

$pageTitle = "Search Flights";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Search Flights</h1>
        <p class="page-subtitle">Find and book your next flight</p>
    </div>

    <!-- Search Form -->
    <div class="search-section">
        <form method="GET" class="search-form" onsubmit="return validateSearch()">
            <div class="form-group">
                <label class="form-label" for="from">From</label>
                <input type="text" id="from" name="from" class="form-input" 
                       placeholder="e.g., Cairo" value="<?php echo htmlspecialchars($from); ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="to">To</label>
                <input type="text" id="to" name="to" class="form-input" 
                       placeholder="e.g., Dubai" value="<?php echo htmlspecialchars($to); ?>">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary" style="width: 100%;">🔍 Search</button>
            </div>
        </form>
    </div>

    <!-- Results -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Available Flights (<?php echo count($flights); ?>)</h2>
        </div>
        <?php if (count($flights) == 0): ?>
            <div class="empty-state">
                <div class="empty-state-icon">✈️</div>
                <h3>No flights found</h3>
                <p>Try adjusting your search criteria</p>
            </div>
        <?php else: ?>
            <div class="flights-grid">
                <?php foreach ($flights as $flight): ?>
                    <?php
                    $availableSeats = $flight['max_passengers'] - $flight['booked_count'];
                    $isAvailable = $availableSeats > 0;
                    ?>
                    <div class="flight-card <?php echo $isAvailable ? '' : 'opacity-50'; ?>" 
                         style="cursor: pointer;" 
                         onclick="viewFlightInfo(<?php echo $flight['id']; ?>)">
                        <div class="flight-header">
                            <div>
                                <div class="flight-id">Flight ID: <?php echo htmlspecialchars($flight['flight_id']); ?></div>
                                <h3 class="flight-name"><?php echo htmlspecialchars($flight['name']); ?></h3>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                    <?php echo htmlspecialchars($flight['company_name']); ?>
                                </p>
                            </div>
                            <span class="flight-status <?php echo $isAvailable ? 'status-active' : 'status-cancelled'; ?>">
                                <?php echo $isAvailable ? 'Available' : 'Full'; ?>
                            </span>
                        </div>
                        <p class="flight-itinerary">
                            <?php echo htmlspecialchars($flight['itinerary'] ?? 'N/A'); ?>
                        </p>
                        <div class="flight-details">
                            <div>
                                <div class="flight-fees">$<?php echo number_format($flight['fees'], 2); ?></div>
                                <div class="flight-passengers">
                                    <?php echo $availableSeats; ?> / <?php echo $flight['max_passengers']; ?> seats available
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require '../includes/footer.php'; ?>

