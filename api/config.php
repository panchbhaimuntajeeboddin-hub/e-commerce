<?php
// Set JSON Headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle OPTIONS request for CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Database Connection
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Helper to send JSON response
function jsonResponse($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data);
    exit();
}

// Helper to get JSON input
function getJsonInput()
{
    return json_decode(file_get_contents('php://input'), true);
}

// Helper for error response
function jsonError($message, $status = 400)
{
    jsonResponse(['error' => $message], $status);
}
?>