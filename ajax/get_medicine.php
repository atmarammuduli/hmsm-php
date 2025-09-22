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
    echo json_encode(['success' => false, 'message' => 'Medicine ID is required']);
    exit();
}

// Validate that id is not an array
if (is_array($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid medicine ID format']);
    exit();
}

$medicine_id = sanitizeInput($_GET['id']);

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE medicine_id = ?");
    $stmt->execute([$medicine_id]);
    $medicine = $stmt->fetch();
    
    if ($medicine) {
        echo json_encode(['success' => true, 'medicine' => $medicine]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Medicine not found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
