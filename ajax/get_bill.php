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
    echo json_encode(['success' => false, 'message' => 'Bill ID is required']);
    exit();
}

// Validate that id is not an array
if (is_array($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid bill ID format']);
    exit();
}

$bill_id = sanitizeInput($_GET['id']);

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT b.*, p.name as patient_name
        FROM billing b 
        JOIN patients p ON b.patient_id = p.patient_id 
        WHERE b.bill_id = ?
    ");
    $stmt->execute([$bill_id]);
    $bill = $stmt->fetch();
    
    if ($bill) {
        echo json_encode(['success' => true, 'bill' => $bill]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Bill not found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
