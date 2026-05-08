<?php
require_once 'auth_check.php';

if (!isset($_GET['id'])) {
    header('Location: deliveries.php');
    exit;
}

$delivery_id = (int)$_GET['id'];

$delivery = db_fetch(db_query('SELECT * FROM deliveries WHERE id = :id', ['id' => $delivery_id]));
if ($delivery === false) {
    header('Location: deliveries.php');
    exit;
}

$customers = db_fetch_all(db_query('SELECT * FROM customers ORDER BY name ASC'));

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_POST['customer_id'];
    $sender_name = trim($_POST['sender_name']);
    $sender_address = trim($_POST['sender_address']);
    $recipient_name = trim($_POST['recipient_name']);
    $recipient_address = trim($_POST['recipient_address']);
    $recipient_phone = trim($_POST['recipient_phone']);
    $package_description = trim($_POST['package_description']);
    $weight = trim($_POST['weight']);
    $status = trim($_POST['status']);
    $current_location = trim($_POST['current_location']);
    $delivery_fee = trim($_POST['delivery_fee']);
    $estimated_delivery = trim($_POST['estimated_delivery']);
    $notes = trim($_POST['notes']);

    $stmt = db_query(
        'UPDATE deliveries SET customer_id = :customer_id, sender_name = :sender_name, sender_address = :sender_address,
         recipient_name = :recipient_name, recipient_address = :recipient_address, recipient_phone = :recipient_phone,
         package_description = :package_description, weight = :weight, status = :status, current_location = :current_location,
         delivery_fee = :delivery_fee, estimated_delivery = :estimated_delivery, notes = :notes
         WHERE id = :id',
        [
            'customer_id' => $customer_id,
            'sender_name' => $sender_name,
            'sender_address' => $sender_address,
            'recipient_name' => $recipient_name,
            'recipient_address' => $recipient_address,
            'recipient_phone' => $recipient_phone,
            'package_description' => $package_description,
            'weight' => $weight,
            'status' => $status,
            'current_location' => $current_location,
            'delivery_fee' => $delivery_fee,
            'estimated_delivery' => $estimated_delivery,
            'notes' => $notes,
            'id' => $delivery_id,
        ]
    );

    if ($stmt->rowCount() > 0) {
        if ($status !== $delivery['status']) {
            $history_description = trim($_POST['history_description'] ?? 'Status updated');
            db_query(
                'INSERT INTO tracking_history (delivery_id, status, location, description)
                 VALUES (:delivery_id, :status, :location, :description)',
                [
                    'delivery_id' => $delivery_id,
                    'status' => $status,
                    'location' => $current_location,
                    'description' => $history_description,
                ]
            );
        }

        $success = "Delivery updated successfully!";
        $delivery = db_fetch(db_query('SELECT * FROM deliveries WHERE id = :id', ['id' => $delivery_id]));
    } else {
        $success = "Delivery updated successfully!";
        $delivery = db_fetch(db_query('SELECT * FROM deliveries WHERE id = :id', ['id' => $delivery_id]));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Delivery | Admin Panel</title>
    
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
            <div class="col-md-8">
                <h2>Edit Delivery - <?php echo htmlspecialchars($delivery['tracking_number']); ?></h2>
            </div>
            <div class="col-md-4 text-end">
                <a href="deliveries.php" class="btn btn-secondary">← Back to Deliveries</a>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="info-card">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Customer Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Customer</label>
                            <select name="customer_id" class="form-select form-control-custom" required>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?php echo $customer['id']; ?>" <?php echo $customer['id'] == $delivery['customer_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($customer['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="mb-3">Delivery Status</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Status</label>
                            <select name="status" class="form-select form-control-custom" required id="statusSelect">
                                <option value="pending" <?php echo $delivery['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="in_transit" <?php echo $delivery['status'] === 'in_transit' ? 'selected' : ''; ?>>In Transit</option>
                                <option value="out_for_delivery" <?php echo $delivery['status'] === 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                <option value="delivered" <?php echo $delivery['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="failed" <?php echo $delivery['status'] === 'failed' ? 'selected' : ''; ?>>Failed</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="historyDescriptionDiv" style="display:none;">
                            <label class="form-label-custom">Status Update Description</label>
                            <input type="text" name="history_description" class="form-control form-control-custom" placeholder="e.g., Package arrived at distribution center">
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Sender Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Sender Name</label>
                            <input type="text" name="sender_name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($delivery['sender_name']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Sender Address</label>
                            <textarea name="sender_address" class="form-control form-control-custom" rows="3" required><?php echo htmlspecialchars($delivery['sender_address']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="mb-3">Recipient Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Recipient Name</label>
                            <input type="text" name="recipient_name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($delivery['recipient_name']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Recipient Address</label>
                            <textarea name="recipient_address" class="form-control form-control-custom" rows="3" required><?php echo htmlspecialchars($delivery['recipient_address']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Recipient Phone</label>
                            <input type="tel" name="recipient_phone" class="form-control form-control-custom" value="<?php echo htmlspecialchars($delivery['recipient_phone']); ?>" required>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Package Details</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Package Description</label>
                            <textarea name="package_description" class="form-control form-control-custom" rows="3" required><?php echo htmlspecialchars($delivery['package_description']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Weight (kg)</label>
                            <input type="number" step="0.01" name="weight" class="form-control form-control-custom" value="<?php echo $delivery['weight']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Delivery Fee ($)</label>
                            <input type="number" step="0.01" name="delivery_fee" class="form-control form-control-custom" value="<?php echo $delivery['delivery_fee']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="mb-3">Delivery Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Current Location</label>
                            <input type="text" name="current_location" class="form-control form-control-custom" value="<?php echo htmlspecialchars($delivery['current_location']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Estimated Delivery Date</label>
                            <input type="date" name="estimated_delivery" class="form-control form-control-custom" value="<?php echo $delivery['estimated_delivery']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Notes</label>
                            <textarea name="notes" class="form-control form-control-custom" rows="3"><?php echo htmlspecialchars($delivery['notes']); ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-4">
                    <button type="submit" class="btn-primary-custom">Update Delivery</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const originalStatus = '<?php echo $delivery['status']; ?>';
        const statusSelect = document.getElementById('statusSelect');
        const historyDiv = document.getElementById('historyDescriptionDiv');
        
        statusSelect.addEventListener('change', function() {
            if (this.value !== originalStatus) {
                historyDiv.style.display = 'block';
            } else {
                historyDiv.style.display = 'none';
            }
        });
    </script>
</body>
</html>
