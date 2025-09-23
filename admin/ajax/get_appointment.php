<?php
session_start();
require_once '../../includes/functions.php';
require_once '../../config/database.php';

if (!isLoggedIn() || !hasRole('admin')) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$id = $_GET['id'] ?? '';
if (empty($id)) {
    jsonResponse(['success' => false, 'message' => 'Missing appointment id'], 400);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE appointment_id = ?");
    $stmt->execute([$id]);
    $appointment = $stmt->fetch();
    if (!$appointment) {
        jsonResponse(['success' => false, 'message' => 'Appointment not found'], 404);
    }
    jsonResponse(['success' => true, 'appointment' => $appointment]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}


