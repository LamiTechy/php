<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || empty($input['id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Delivery ID is required'
    ]);
    exit;
}

$delivery_id = (int)$input['id'];

$query = "DELETE FROM deliveries WHERE id = :id";
$stmt = db_query($query, ['id' => $delivery_id]);

if ($stmt->rowCount() > 0) {
    echo json_encode([
        'success' => true,
        'message' => 'Delivery deleted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Delivery not found or already deleted.'
    ]);
}
?>
