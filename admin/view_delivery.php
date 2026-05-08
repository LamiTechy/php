<?php
require_once 'auth_check.php';

if (!isset($_GET['id'])) {
    header('Location: deliveries.php');
    exit;
}

$delivery_id = (int)$_GET['id'];

$delivery = db_fetch(db_query(
    'SELECT d.*, c.name as customer_name, c.email as customer_email, c.phone as customer_phone
     FROM deliveries d
     LEFT JOIN customers c ON d.customer_id = c.id
     WHERE d.id = :id',
    ['id' => $delivery_id]
));

if ($delivery === false) {
    header('Location: deliveries.php');
    exit;
}

$history = db_fetch_all(db_query('SELECT * FROM tracking_history WHERE delivery_id = :delivery_id ORDER BY created_at DESC', ['delivery_id' => $delivery_id]));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Delivery | Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">DeliverTrack Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="deliveries.php">Deliveries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="customers.php">Customers</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="nav-link">Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2>Delivery Details</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="edit_delivery.php?id=<?php echo $delivery['id']; ?>" class="btn btn-primary">Edit Delivery</a>
                <a href="deliveries.php" class="btn btn-secondary">← Back</a>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="info-card">
                    <h5>Package Status</h5>
                    <div class="mb-3">
                        <span class="status-badge status-<?php echo $delivery['status']; ?>">
                            <?php echo strtoupper(str_replace('_', ' ', $delivery['status'])); ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="label">Tracking Number:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['tracking_number']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Current Location:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['current_location']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Estimated Delivery:</span>
                        <span class="value"><?php echo date('F d, Y', strtotime($delivery['estimated_delivery'])); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Created:</span>
                        <span class="value"><?php echo date('F d, Y g:i A', strtotime($delivery['created_at'])); ?></span>
                    </div>
                </div>
                
                <div class="info-card">
                    <h5>Package Details</h5>
                    <div class="info-row">
                        <span class="label">Description:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['package_description']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Weight:</span>
                        <span class="value"><?php echo $delivery['weight']; ?> kg</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Delivery Fee:</span>
                        <span class="value">$<?php echo number_format($delivery['delivery_fee'], 2); ?></span>
                    </div>
                    <?php if ($delivery['notes']): ?>
                    <div class="info-row">
                        <span class="label">Notes:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['notes']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="info-card">
                    <h5>Tracking History</h5>
                    <div class="timeline">
                        <?php foreach ($history as $item): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h5><?php echo strtoupper(str_replace('_', ' ', $item['status'])); ?></h5>
                                <p class="location"><strong>Location:</strong> <?php echo htmlspecialchars($item['location']); ?></p>
                                <p class="mb-2"><?php echo htmlspecialchars($item['description']); ?></p>
                                <small class="time"><?php echo date('F d, Y g:i A', strtotime($item['created_at'])); ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="info-card">
                    <h5>Customer Information</h5>
                    <div class="info-row">
                        <span class="label">Name:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['customer_name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Email:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['customer_email']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Phone:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['customer_phone']); ?></span>
                    </div>
                </div>
                
                <div class="info-card">
                    <h5>Sender Information</h5>
                    <div class="info-row">
                        <span class="label">Name:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['sender_name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Address:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['sender_address']); ?></span>
                    </div>
                </div>
                
                <div class="info-card">
                    <h5>Recipient Information</h5>
                    <div class="info-row">
                        <span class="label">Name:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['recipient_name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Address:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['recipient_address']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Phone:</span>
                        <span class="value"><?php echo htmlspecialchars($delivery['recipient_phone']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
