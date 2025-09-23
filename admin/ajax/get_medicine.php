<?php
session_start();
require_once '../../includes/functions.php';
require_once '../../config/database.php';

if (!isLoggedIn() || !hasRole('admin')) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$id = $_GET['id'] ?? '';
if (empty($id)) {
    jsonResponse(['success' => false, 'message' => 'Missing medicine id'], 400);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE medicine_id = ?");
    $stmt->execute([$id]);
    $medicine = $stmt->fetch();
    if (!$medicine) {
        jsonResponse(['success' => false, 'message' => 'Medicine not found'], 404);
    }
    jsonResponse(['success' => true, 'medicine' => $medicine]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}


