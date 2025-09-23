<?php
session_start();
require_once '../../includes/functions.php';
require_once '../../config/database.php';

if (!isLoggedIn() || !hasRole('admin')) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$id = $_GET['id'] ?? '';
if (empty($id)) {
    jsonResponse(['success' => false, 'message' => 'Missing patient id'], 400);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
    $stmt->execute([$id]);
    $patient = $stmt->fetch();
    if (!$patient) {
        jsonResponse(['success' => false, 'message' => 'Patient not found'], 404);
    }
    jsonResponse(['success' => true, 'patient' => $patient]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}


