<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    $db = getDB();
    
    switch ($action) {
        case 'book_flight':
            if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'passenger') {
                throw new Exception('Unauthorized');
            }
            
            $userId = $_SESSION['user_id'];
            $flightId = intval($_POST['flight_id'] ?? 0);
            $paymentType = $_POST['payment_type'] ?? '';
            
            if (empty($paymentType) || !in_array($paymentType, ['account', 'cash'])) {
                throw new Exception('Please select a valid payment method!');
            }
            
            // Get passenger ID (user_id is the PK)
            $q = $db->prepare("SELECT user_id FROM passengers WHERE user_id = ?");
            $q->execute([$userId]);
            $passenger = $q->fetch();
            $passengerId = $passenger['user_id'] ?? null;
            
            if (!$passengerId) {
                throw new Exception('Passenger profile not found');
            }
            
            // Get flight details
            $q = $db->prepare("SELECT f.*, c.user_id as company_user_id,
                               (SELECT COUNT(*) FROM bookings WHERE flight_id = f.id AND status = 'registered') as booked_count
                               FROM flights f
                               JOIN companies c ON f.company_id = c.id
                               WHERE f.id = ? AND f.status = 'active'");
            $q->execute([$flightId]);
            $flight = $q->fetch();
            
            if (!$flight) {
                throw new Exception('Flight not found or not available');
            }
            
            $availableSeats = $flight['max_passengers'] - $flight['booked_count'];
            if ($availableSeats <= 0) {
                throw new Exception('Flight is fully booked!');
            }
            
            // Check if already booked
            $q = $db->prepare("SELECT id FROM bookings WHERE flight_id = ? AND passenger_id = ?");
            $q->execute([$flightId, $passengerId]);
            if ($q->rowCount() > 0) {
                throw new Exception('You have already booked this flight!');
            }
            
            $db->beginTransaction();
            
            if ($paymentType === 'account') {
                // Check account balance
                $q = $db->prepare("SELECT balance FROM users WHERE id = ?");
                $q->execute([$userId]);
                $user = $q->fetch();
                
                if ($user['balance'] < $flight['fees']) {
                    throw new Exception('Insufficient account balance!');
                }
                
                // Deduct from passenger account
                $q = $db->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
                $q->execute([$flight['fees'], $userId]);
                
                // Add to company account
                $q = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
                $q->execute([$flight['fees'], $flight['company_user_id']]);
                
                // Create booking with registered status
                $q = $db->prepare("INSERT INTO bookings (flight_id, passenger_id, status, payment_type) 
                                   VALUES (?, ?, 'registered', ?)");
                $q->execute([$flightId, $passengerId, $paymentType]);
                
                $message = 'Flight booked successfully!';
            } else {
                // Cash payment - pending status
                $q = $db->prepare("INSERT INTO bookings (flight_id, passenger_id, status, payment_type) 
                                   VALUES (?, ?, 'pending', ?)");
                $q->execute([$flightId, $passengerId, $paymentType]);
                
                $message = 'Booking request submitted! Please contact the company for cash payment.';
            }
            
            $db->commit();
            
            echo json_encode(['success' => true, 'message' => $message]);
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

