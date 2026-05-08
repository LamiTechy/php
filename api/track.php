<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

if (!isset($_GET['tracking']) || empty(trim($_GET['tracking']))) {
    echo json_encode([
        'success' => false,
        'message' => 'Tracking number is required'
    ]);
    exit;
}

$tracking_number = trim($_GET['tracking']);

$query = "SELECT d.*, c.name as customer_name, c.email as customer_email, c.phone as customer_phone
          FROM deliveries d
          LEFT JOIN customers c ON d.customer_id = c.id
          WHERE d.tracking_number = :tracking";
$stmt = db_query($query, ['tracking' => $tracking_number]);
$delivery = db_fetch($stmt);

if ($delivery !== false) {
    $history_query = "SELECT * FROM tracking_history
                      WHERE delivery_id = :delivery_id
                      ORDER BY created_at ASC";
    $history_stmt = db_query($history_query, ['delivery_id' => $delivery['id']]);
    $history = db_fetch_all($history_stmt);

    echo json_encode([
        'success' => true,
        'delivery' => $delivery,
        'history' => $history
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No delivery found with this tracking number. Please check and try again.'
    ]);
}
?>
