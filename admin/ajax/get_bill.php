<?php
session_start();
require_once '../../includes/functions.php';
require_once '../../config/database.php';

if (!isLoggedIn() || !hasRole('admin')) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$id = $_GET['id'] ?? '';
if (empty($id)) {
    jsonResponse(['success' => false, 'message' => 'Missing bill id'], 400);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM billing WHERE bill_id = ?");
    $stmt->execute([$id]);
    $bill = $stmt->fetch();
    if (!$bill) {
        jsonResponse(['success' => false, 'message' => 'Bill not found'], 404);
    }
    jsonResponse(['success' => true, 'bill' => $bill]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}


