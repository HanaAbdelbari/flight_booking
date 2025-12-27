<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    $db = getDB();
    
    switch ($action) {
        case 'add_flight':
            if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') {
                throw new Exception('Unauthorized');
            }
            
            $userId = $_SESSION['user_id'];
            
            // Get company ID (user_id is the PK)
            $q = $db->prepare("SELECT user_id FROM companies WHERE user_id = ?");
            $q->execute([$userId]);
            $company = $q->fetch();
            $companyId = $company['user_id'] ?? null;
            
            if (!$companyId) {
                throw new Exception('Company profile not found. Please complete your profile first.');
            }
            
            $name = clean($_POST['name'] ?? '');
            $flightId = clean($_POST['flight_id'] ?? '');
            $itinerary = clean($_POST['itinerary'] ?? '');
            $fees = floatval($_POST['fees'] ?? 0);
            $maxPassengers = intval($_POST['max_passengers'] ?? 0);
            $startTime = $_POST['start_time'] ?? '';
            $endTime = $_POST['end_time'] ?? '';
            
            if (empty($name) || empty($flightId) || empty($itinerary) || $fees <= 0 || $maxPassengers <= 0) {
                throw new Exception('Please fill in all required fields!');
            }
            
            // Check if flight_id already exists
            $check = $db->prepare("SELECT id FROM flights WHERE flight_id = ?");
            $check->execute([$flightId]);
            if ($check->rowCount() > 0) {
                throw new Exception('Flight ID already exists!');
            }
            
            $db->beginTransaction();
            
            // Insert flight
            $q = $db->prepare("INSERT INTO flights (company_id, name, flight_id, itinerary, fees, max_passengers, start_time, end_time, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')");
            $q->execute([$companyId, $name, $flightId, $itinerary, $fees, $maxPassengers, $startTime, $endTime]);
            
            $db->commit();
            
            echo json_encode(['success' => true, 'message' => 'Flight added successfully!']);
            break;
            
        case 'cancel_flight':
            if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') {
                throw new Exception('Unauthorized');
            }
            
            $userId = $_SESSION['user_id'];
            $flightId = intval($_POST['flight_id'] ?? 0);
            
            // Get company ID (user_id is the PK)
            $q = $db->prepare("SELECT user_id FROM companies WHERE user_id = ?");
            $q->execute([$userId]);
            $company = $q->fetch();
            $companyId = $company['user_id'];
            
            // Verify flight belongs to company
            $q = $db->prepare("SELECT * FROM flights WHERE id = ? AND company_id = ?");
            $q->execute([$flightId, $companyId]);
            $flight = $q->fetch();
            
            if (!$flight) {
                throw new Exception('Flight not found');
            }
            
            $db->beginTransaction();
            
            // Get registered passengers for refund
            $q = $db->prepare("SELECT b.*, p.user_id FROM bookings b
                               JOIN passengers p ON b.passenger_id = p.id
                               WHERE b.flight_id = ? AND b.status = 'registered' AND b.payment_type = 'account'");
            $q->execute([$flightId]);
            $registeredPassengers = $q->fetchAll();
            
            // Refund money to passengers
            foreach ($registeredPassengers as $passenger) {
                $refundAmount = $flight['fees'];
                $q = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
                $q->execute([$refundAmount, $passenger['user_id']]);
            }
            
            // Deduct from company (only for paid bookings)
            $totalRefund = count($registeredPassengers) * $flight['fees'];
            if ($totalRefund > 0) {
                $q = $db->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
                $q->execute([$totalRefund, $userId]);
            }
            
            // Update flight status
            $q = $db->prepare("UPDATE flights SET status = 'cancelled' WHERE id = ?");
            $q->execute([$flightId]);
            
            // Update bookings status
            $q = $db->prepare("UPDATE bookings SET status = 'cancelled' WHERE flight_id = ?");
            $q->execute([$flightId]);
            
            $db->commit();
            
            echo json_encode(['success' => true, 'message' => 'Flight cancelled successfully. Refunds have been processed.']);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    if ($db && $db->inTransaction()) {
        $db->rollBack();
    }
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>

