<?php
require_once 'auth_check.php';

// Get statistics
$stats = [];

$stats['total_deliveries'] = db_fetch(db_query('SELECT COUNT(*) as total FROM deliveries'))['total'];
$stats['pending'] = db_fetch(db_query('SELECT COUNT(*) as total FROM deliveries WHERE status = :status', ['status' => 'pending']))['total'];
$stats['in_transit'] = db_fetch(db_query('SELECT COUNT(*) as total FROM deliveries WHERE status = :status', ['status' => 'in_transit']))['total'];
$stats['delivered'] = db_fetch(db_query('SELECT COUNT(*) as total FROM deliveries WHERE status = :status', ['status' => 'delivered']))['total'];

$recent_deliveries = db_fetch_all(db_query(
    'SELECT d.*, c.name as customer_name
     FROM deliveries d
     LEFT JOIN customers c ON d.customer_id = c.id
     ORDER BY d.created_at DESC
     LIMIT 10'
));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin Panel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    
    <style>
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-card p {
            color: var(--grey);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        
        .stat-card.success {
            border-left-color: var(--success);
        }
        
        .stat-card.success h3 {
            color: var(--success);
        }
        
        .stat-card.warning {
            border-left-color: var(--warning);
        }
        
        .stat-card.warning h3 {
            color: var(--warning);
        }
        
        .stat-card.info {
            border-left-color: var(--secondary);
        }
        
        .stat-card.info h3 {
            color: var(--secondary);
        }
    </style>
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
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="deliveries.php">Deliveries</a>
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
    <div class="container-fluid mt-4">
        <h2 class="mb-4">Dashboard Overview</h2>
        
        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card">
                    <h3><?php echo $stats['total_deliveries']; ?></h3>
                    <p>Total Deliveries</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card warning">
                    <h3><?php echo $stats['pending']; ?></h3>
                    <p>Pending</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card info">
                    <h3><?php echo $stats['in_transit']; ?></h3>
                    <p>In Transit</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card success">
                    <h3><?php echo $stats['delivered']; ?></h3>
                    <p>Delivered</p>
                </div>
            </div>
        </div>
        
        <!-- Recent Deliveries -->
        <div class="row">
            <div class="col-12">
                <div class="info-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5>Recent Deliveries</h5>
                        <a href="deliveries.php" class="btn btn-sm btn-primary-custom">View All</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Tracking #</th>
                                    <th>Customer</th>
                                    <th>Recipient</th>
                                    <th>Status</th>
                                    <th>Est. Delivery</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_deliveries as $delivery): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($delivery['tracking_number']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($delivery['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($delivery['recipient_name']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $delivery['status']; ?>">
                                            <?php echo str_replace('_', ' ', $delivery['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($delivery['estimated_delivery'])); ?></td>
                                    <td>
                                        <a href="edit_delivery.php?id=<?php echo $delivery['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="view_delivery.php?id=<?php echo $delivery['id']; ?>" class="btn btn-sm btn-secondary">View</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/script.js"></script>
</body>
</html>
