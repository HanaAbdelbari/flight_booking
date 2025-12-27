<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    $db = getDB();
    
    switch ($action) {
        case 'update_company_profile':
            if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'company') {
                throw new Exception('Unauthorized');
            }
            
            $userId = $_SESSION['user_id'];
            $name = clean($_POST['name'] ?? '');
            $bio = clean($_POST['bio'] ?? '');
            $address = clean($_POST['address'] ?? '');
            $location = clean($_POST['location'] ?? '');
            
            if (empty($name)) {
                throw new Exception('Company name is required!');
            }
            
            // Handle logo upload
            $logoPath = null;
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
                $uploadDir = '../assets/images/logos/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $logoPath = 'assets/images/logos/' . uniqid() . '_' . basename($_FILES['logo']['name']);
                move_uploaded_file($_FILES['logo']['tmp_name'], '../' . $logoPath);
            }
            
            $db->beginTransaction();
            
            // Update users table
            $q = $db->prepare("UPDATE users SET name = ? WHERE id = ?");
            $q->execute([$name, $userId]);
            
            // Update companies table
            if ($logoPath) {
                $q = $db->prepare("UPDATE companies SET bio = ?, address = ?, location = ?, logo = ? WHERE user_id = ?");
                $q->execute([$bio, $address, $location, $logoPath, $userId]);
            } else {
                $q = $db->prepare("UPDATE companies SET bio = ?, address = ?, location = ? WHERE user_id = ?");
                $q->execute([$bio, $address, $location, $userId]);
            }
            
            $db->commit();
            
            $_SESSION['name'] = $name;
            
            echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
            break;
            
        case 'update_passenger_profile':
            if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'passenger') {
                throw new Exception('Unauthorized');
            }
            
            $userId = $_SESSION['user_id'];
            $name = clean($_POST['name'] ?? '');
            
            if (empty($name)) {
                throw new Exception('Name is required!');
            }
            
            // Handle photo upload
            $photoPath = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
                $uploadDir = '../assets/images/users/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $photoPath = 'assets/images/users/' . uniqid() . '_' . basename($_FILES['photo']['name']);
                move_uploaded_file($_FILES['photo']['tmp_name'], '../' . $photoPath);
            }
            
            // Handle passport upload
            $passportPath = null;
            if (isset($_FILES['passport_img']) && $_FILES['passport_img']['error'] == UPLOAD_ERR_OK) {
                $uploadDir = '../assets/images/users/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $passportPath = 'assets/images/users/' . uniqid() . '_passport_' . basename($_FILES['passport_img']['name']);
                move_uploaded_file($_FILES['passport_img']['tmp_name'], '../' . $passportPath);
            }
            
            $db->beginTransaction();
            
            // Update users table
            $q = $db->prepare("UPDATE users SET name = ? WHERE id = ?");
            $q->execute([$name, $userId]);
            
            // Update passengers table
            $updates = [];
            $params = [];
            if ($photoPath) {
                $updates[] = "photo = ?";
                $params[] = $photoPath;
            }
            if ($passportPath) {
                $updates[] = "passport_img = ?";
                $params[] = $passportPath;
            }
            
            if (!empty($updates)) {
                $params[] = $userId;
                $q = $db->prepare("UPDATE passengers SET " . implode(', ', $updates) . " WHERE user_id = ?");
                $q->execute($params);
            }
            
            $db->commit();
            
            $_SESSION['name'] = $name;
            
            echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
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

