<?php
// Simple API Entry Point for Verification
header('Content-Type: application/json');

// Autoload (manual for now, later composer)
require_once __DIR__ . '/config/Database.php';

use Api\Config\Database;

try {
    $database = new Database();
    $db = $database->connect();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'API is running and database connected successfully.',
        'timestamp' => date('c')
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
}
