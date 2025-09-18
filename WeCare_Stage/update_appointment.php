<?php
session_start();
include('Db_connection.php');

header('Content-Type: application/json');

// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SESSION['role'] !== 'doctor') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Get input data
$data = json_decode(file_get_contents('php://input'), true);
$appointmentId = $data['appointment_id'] ?? null;
$newStatus = $data['status'] ?? null;

if (!$appointmentId || !$newStatus) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

try {
    // First get current status and verify doctor ownership
    $query = "SELECT status, doctor_id FROM wecare.appointments WHERE appointment_id = :appointment_id";
    $stmt = $dbh->prepare($query);
    $stmt->bindParam(':appointment_id', $appointmentId);
    $stmt->execute();
    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$appointment) {
        echo json_encode(['success' => false, 'message' => 'Appointment not found']);
        exit;
    }
    
    // Check if the logged-in doctor owns this appointment
    if ($appointment['doctor_id'] !== $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'Not your appointment']);
        exit;
    }
    
    $currentStatus = $appointment['status'];
    
    // Define valid status transitions
    $validTransitions = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['completed', 'cancelled'],
        'cancelled' => [],
        'completed' => []
    ];
    
    if (!in_array($newStatus, $validTransitions[$currentStatus])) {
        echo json_encode(['success' => false, 'message' => 'Invalid status transition']);
        exit;
    }
    
    // Update the status
    $updateQuery = "UPDATE wecare.appointments SET status = :status WHERE appointment_id = :appointment_id";
    $updateStmt = $dbh->prepare($updateQuery);
    $updateStmt->bindParam(':status', $newStatus);
    $updateStmt->bindParam(':appointment_id', $appointmentId);
    $success = $updateStmt->execute();
    
    if ($success) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>