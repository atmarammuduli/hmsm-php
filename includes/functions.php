<?php
// Common utility functions


// Password hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Sanitize input
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Generate unique ID
function generateUniqueId($prefix = '') {
    return $prefix . uniqid() . rand(1000, 9999);
}

// Format date
function formatDate($date, $format = 'Y-m-d H:i:s') {
    return date($format, strtotime($date));
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user role
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Detect AJAX request
function isAjaxRequest() {
    return (
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) || (
        isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false
    );
}

// JSON response helper
function jsonResponse($data = [], $statusCode = 200) {
    if (!headers_sent()) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
    }
    echo json_encode($data);
    exit();
}

// Redirect function
function redirect($url) {
    if (!headers_sent()) {
        header("Location: $url");
        exit();
    } else {
        echo "<script>window.location.href='" . addslashes($url) . "';</script>";
        echo '<noscript><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url) . '"></noscript>';
        exit();
    }
}

// Flash message system
function setFlashMessage($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

function getFlashMessage($type) {
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate phone number
function validatePhone($phone) {
    return preg_match('/^[0-9]{10,15}$/', $phone);
}

// Generate patient ID
function generatePatientId() {
    return 'PAT' . date('Y') . rand(10000, 99999);
}

// Generate doctor ID
function generateDoctorId() {
    return 'DOC' . date('Y') . rand(10000, 99999);
}

// Generate appointment ID
function generateAppointmentId() {
    return 'APT' . date('Ymd') . rand(1000, 9999);
}

// Generate bill ID
function generateBillId() {
    return 'BILL' . date('Ymd') . rand(1000, 9999);
}

// Check appointment availability
function checkAppointmentAvailability($doctor_id, $date, $time) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'");
    $stmt->execute([$doctor_id, $date, $time]);
    return $stmt->fetchColumn() == 0;
}

// Get user by ID
function getUserById($user_id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Get patient by ID
function getPatientById($patient_id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
    $stmt->execute([$patient_id]);
    return $stmt->fetch();
}

// Get doctor by ID
function getDoctorById($doctor_id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
    $stmt->execute([$doctor_id]);
    return $stmt->fetch();
}

// Log activity
function logActivity($user_id, $action, $details = '') {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$user_id, $action, $details]);
}
?>
