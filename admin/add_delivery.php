<?php
require_once 'auth_check.php';

$customers_stmt = db_query('SELECT * FROM customers ORDER BY name ASC');
$customers = db_fetch_all($customers_stmt);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_number = 'TRK' . str_pad(rand(1, 9999999), 7, '0', STR_PAD_LEFT);

    $customer_id = (int)$_POST['customer_id'];
    $sender_name = trim($_POST['sender_name']);
    $sender_address = trim($_POST['sender_address']);
    $recipient_name = trim($_POST['recipient_name']);
    $recipient_address = trim($_POST['recipient_address']);
    $recipient_phone = trim($_POST['recipient_phone']);
    $package_description = trim($_POST['package_description']);
    $weight = trim($_POST['weight']);
    $delivery_fee = trim($_POST['delivery_fee']);
    $estimated_delivery = trim($_POST['estimated_delivery']);
    $current_location = trim($_POST['current_location']);
    $notes = trim($_POST['notes']);

    $query = "INSERT INTO deliveries (tracking_number, customer_id, sender_name, sender_address,
              recipient_name, recipient_address, recipient_phone, package_description, weight,
              delivery_fee, estimated_delivery, current_location, notes, status)
              VALUES (:tracking_number, :customer_id, :sender_name, :sender_address,
              :recipient_name, :recipient_address, :recipient_phone, :package_description, :weight,
              :delivery_fee, :estimated_delivery, :current_location, :notes, 'pending')";

    $stmt = db_query($query, [
        'tracking_number' => $tracking_number,
        'customer_id' => $customer_id,
        'sender_name' => $sender_name,
        'sender_address' => $sender_address,
        'recipient_name' => $recipient_name,
        'recipient_address' => $recipient_address,
        'recipient_phone' => $recipient_phone,
        'package_description' => $package_description,
        'weight' => $weight,
        'delivery_fee' => $delivery_fee,
        'estimated_delivery' => $estimated_delivery,
        'current_location' => $current_location,
        'notes' => $notes,
    ]);

    if ($stmt->rowCount() > 0) {
        $delivery_id = db_last_insert_id();

        db_query(
            'INSERT INTO tracking_history (delivery_id, status, location, description)
             VALUES (:delivery_id, :status, :location, :description)',
            [
                'delivery_id' => $delivery_id,
                'status' => 'pending',
                'location' => $current_location,
                'description' => 'Package received and awaiting pickup',
            ]
        );

        $success = "Delivery created successfully! Tracking Number: <strong>$tracking_number</strong>";
    } else {
        $error = "Error creating delivery.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Delivery | Admin Panel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Navigation -->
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

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h2>Add New Delivery</h2>
            </div>
            <div class="col-md-4 text-end">
                <a href="deliveries.php" class="btn btn-secondary">← Back to Deliveries</a>
            </div>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="info-card">
            <form method="POST" action="" id="deliveryForm">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Customer Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Customer</label>
                            <select name="customer_id" class="form-select form-control-custom" required>
                                <option value="">Select Customer</option>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?php echo $customer['id']; ?>">
                                        <?php echo htmlspecialchars($customer['name']); ?> - <?php echo htmlspecialchars($customer['email']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Sender Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Sender Name</label>
                            <input type="text" name="sender_name" class="form-control form-control-custom" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Sender Address</label>
                            <textarea name="sender_address" class="form-control form-control-custom" rows="3" required></textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="mb-3">Recipient Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Recipient Name</label>
                            <input type="text" name="recipient_name" class="form-control form-control-custom" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Recipient Address</label>
                            <textarea name="recipient_address" class="form-control form-control-custom" rows="3" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Recipient Phone</label>
                            <input type="tel" name="recipient_phone" class="form-control form-control-custom" required>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Package Details</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Package Description</label>
                            <textarea name="package_description" class="form-control form-control-custom" rows="3" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Weight (kg)</label>
                            <input type="number" step="0.01" name="weight" class="form-control form-control-custom" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Delivery Fee ($)</label>
                            <input type="number" step="0.01" name="delivery_fee" class="form-control form-control-custom" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="mb-3">Delivery Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Current Location</label>
                            <input type="text" name="current_location" class="form-control form-control-custom" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Estimated Delivery Date</label>
                            <input type="date" name="estimated_delivery" class="form-control form-control-custom" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Notes (Optional)</label>
                            <textarea name="notes" class="form-control form-control-custom" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-4">
                    <button type="submit" class="btn-primary-custom">Create Delivery</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/script.js"></script>
</body>
</html>
