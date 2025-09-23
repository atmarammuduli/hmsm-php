<?php
session_start();
require_once '../../includes/functions.php';
require_once '../../config/database.php';

if (!isLoggedIn() || !hasRole('admin')) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$id = $_GET['id'] ?? '';
if (empty($id)) {
    jsonResponse(['success' => false, 'message' => 'Missing doctor id'], 400);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
    $stmt->execute([$id]);
    $doctor = $stmt->fetch();
    if (!$doctor) {
        jsonResponse(['success' => false, 'message' => 'Doctor not found'], 404);
    }
    jsonResponse(['success' => true, 'doctor' => $doctor]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}


