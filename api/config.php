<?php
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration - CHANGE THESE
define('DB_HOST', 'localhost');
define('DB_NAME', 'australia_zones');
define('DB_USER', 'root');
define('DB_PASS', '');

function getPDO() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        return $pdo;
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Database: ' . $e->getMessage()]);
        exit;
    }
}

function sendJSON($data) {
    echo json_encode($data);
    exit;
}
?>