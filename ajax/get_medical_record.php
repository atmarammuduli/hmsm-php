<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in and has admin role
if (!isLoggedIn() || !hasRole('admin')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Record ID is required']);
    exit();
}

// Validate that id is not an array
if (is_array($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid record ID format']);
    exit();
}

$record_id = sanitizeInput($_GET['id']);

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT mr.*, p.name as patient_name, d.name as doctor_name, d.specialization
        FROM medical_records mr 
        JOIN patients p ON mr.patient_id = p.patient_id 
        JOIN doctors d ON mr.doctor_id = d.doctor_id 
        WHERE mr.record_id = ?
    ");
    $stmt->execute([$record_id]);
    $record = $stmt->fetch();
    
    if ($record) {
        echo json_encode(['success' => true, 'record' => $record]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Medical record not found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
