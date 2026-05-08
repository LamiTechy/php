<?php
require_once 'auth_check.php';

$deliveries = db_fetch_all(db_query(
    'SELECT d.*, c.name as customer_name, c.email as customer_email
     FROM deliveries d
     LEFT JOIN customers c ON d.customer_id = c.id
     ORDER BY d.created_at DESC'
));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Deliveries | Admin Panel</title>
    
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
    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2>Manage Deliveries</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="add_delivery.php" class="btn btn-primary-custom">+ Add New Delivery</a>
            </div>
        </div>
        
        <!-- Search and Filter -->
        <div class="row mb-3">
            <div class="col-md-6">
                <input 
                    type="text" 
                    class="form-control form-control-custom" 
                    id="searchInput" 
                    placeholder="Search by tracking number, customer, or recipient..."
                >
            </div>
            <div class="col-md-3">
                <select class="form-select form-control-custom" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="in_transit">In Transit</option>
                    <option value="out_for_delivery">Out for Delivery</option>
                    <option value="delivered">Delivered</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
        </div>
        
        <!-- Deliveries Table -->
        <div class="info-card">
            <div class="table-responsive">
                <table class="table table-custom" id="deliveriesTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tracking #</th>
                            <th>Customer</th>
                            <th>Recipient</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Est. Delivery</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deliveries as $delivery): ?>
                        <tr>
                            <td><?php echo $delivery['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($delivery['tracking_number']); ?></strong></td>
                            <td><?php echo htmlspecialchars($delivery['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($delivery['recipient_name']); ?></td>
                            <td><?php echo htmlspecialchars(substr($delivery['package_description'], 0, 30)) . '...'; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $delivery['status']; ?>">
                                    <?php echo str_replace('_', ' ', $delivery['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($delivery['current_location']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($delivery['estimated_delivery'])); ?></td>
                            <td>
                                <a href="view_delivery.php?id=<?php echo $delivery['id']; ?>" class="btn btn-sm btn-info" title="View">👁️</a>
                                <a href="edit_delivery.php?id=<?php echo $delivery['id']; ?>" class="btn btn-sm btn-primary" title="Edit">✏️</a>
                                <button onclick="deleteDelivery(<?php echo $delivery['id']; ?>)" class="btn btn-sm btn-danger" title="Delete">🗑️</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/script.js"></script>
    <script>
        // Initialize search
        searchTable('searchInput', 'deliveriesTable');
        
        // Status filter
        document.getElementById('statusFilter').addEventListener('change', function() {
            const filter = this.value.toLowerCase();
            const table = document.getElementById('deliveriesTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                const statusCell = rows[i].getElementsByTagName('td')[5];
                if (statusCell) {
                    const statusText = statusCell.textContent.toLowerCase().replace(/\s/g, '_');
                    if (filter === '' || statusText.includes(filter)) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            }
        });
    </script>
</body>
</html>
