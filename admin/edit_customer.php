<?php
require_once 'auth_check.php';

if (!isset($_GET['id'])) {
    header('Location: customers.php');
    exit;
}

$customer_id = (int)$_GET['id'];

$customer = db_fetch(db_query('SELECT * FROM customers WHERE id = :id', ['id' => $customer_id]));
if ($customer === false) {
    header('Location: customers.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $stmt = db_query(
        'UPDATE customers SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id',
        [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'id' => $customer_id,
        ]
    );

    if ($stmt->rowCount() > 0) {
        $success = "Customer updated successfully!";
        $customer = db_fetch(db_query('SELECT * FROM customers WHERE id = :id', ['id' => $customer_id]));
    } else {
        $success = "Customer updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer | Admin Panel</title>
    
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
                        <a class="nav-link" href="deliveries.php">Deliveries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="customers.php">Customers</a>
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
                <h2>Edit Customer - <?php echo htmlspecialchars($customer['name']); ?></h2>
            </div>
            <div class="col-md-4 text-end">
                <a href="customers.php" class="btn btn-secondary">← Back to Customers</a>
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
                        <div class="mb-3">
                            <label class="form-label-custom">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Email</label>
                            <input type="email" name="email" class="form-control form-control-custom" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label-custom">Phone</label>
                            <input type="tel" name="phone" class="form-control form-control-custom" value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label-custom">Address</label>
                            <textarea name="address" class="form-control form-control-custom" rows="3" required><?php echo htmlspecialchars($customer['address']); ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-4">
                    <button type="submit" class="btn-primary-custom">Update Customer</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
