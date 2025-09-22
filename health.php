<?php
// Health check endpoint for Docker deployment
header('Content-Type: application/json');

$health = [
    'status' => 'ok',
    'timestamp' => date('Y-m-d H:i:s'),
    'services' => []
];

// Check database connection
try {
    require_once 'config/database.php';
    $pdo = getDB();
    $stmt = $pdo->query("SELECT 1");
    $health['services']['database'] = 'ok';
} catch (Exception $e) {
    $health['status'] = 'error';
    $health['services']['database'] = 'error: ' . $e->getMessage();
}

// Check if required directories exist
$required_dirs = ['uploads', 'logs'];
foreach ($required_dirs as $dir) {
    if (is_dir($dir) && is_writable($dir)) {
        $health['services']['directory_' . $dir] = 'ok';
    } else {
        $health['status'] = 'error';
        $health['services']['directory_' . $dir] = 'error: not writable';
    }
}

// Check PHP version
$health['php_version'] = PHP_VERSION;

// Check if required extensions are loaded
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        $health['services']['extension_' . $ext] = 'ok';
    } else {
        $health['status'] = 'error';
        $health['services']['extension_' . $ext] = 'error: not loaded';
    }
}

// Set HTTP status code
http_response_code($health['status'] === 'ok' ? 200 : 500);

echo json_encode($health, JSON_PRETTY_PRINT);
?>
