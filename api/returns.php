<?php
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}


session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Get Input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON input']);
    exit;
}

$order_id = $input['order_id'] ?? null;
$return_type = $input['return_type'] ?? null;
$reason = $input['reason'] ?? null;
$details = $input['details'] ?? '';
$pickup_type = $input['pickup_type'] ?? 'pickup';
$refund_method = $input['refund_method'] ?? null; 
$images = isset($input['images']) ? json_encode($input['images']) : '[]';


if (!$order_id || !$return_type || !$reason) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields (Order ID, Type, Reason)']);
    exit;
}

// Check if order belongs to user
try {
    $stmt = $pdo->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    if (!$stmt->fetch()) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid Order ID or access denied']);
        exit;
    }

    // 4. Insert into Returns table
    $stmt = $pdo->prepare("
        INSERT INTO returns (user_id, order_id, return_type, reason, details, pickup_type, refund_method, images, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");

    $stmt->execute([
        $user_id,
        $order_id,
        $return_type,
        $reason,
        $details,
        $pickup_type,
        $refund_method,
        $images
    ]);

    $return_id = $pdo->lastInsertId();

    // 5. Success
    echo json_encode([
        'message' => 'Return request submitted successfully',
        'return_id' => $return_id,
        'pickup_date' => date('Y-m-d', strtotime('+2 days')) // Mock pickup date
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>