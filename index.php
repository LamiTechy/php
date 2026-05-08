<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Delivery | Delivery Tracking System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">DeliverTrack</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Track Package</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 text-center">
                    <h1>Track Your Delivery</h1>
                    <p>Enter your tracking number to get real-time updates on your package</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mt-5">
        <!-- Tracking Card -->
        <div class="tracking-card">
            <h2 class="text-center mb-4">Enter Tracking Number</h2>
            <div class="tracking-input-group">
                <input 
                    type="text" 
                    class="tracking-input" 
                    id="trackingNumber" 
                    placeholder="e.g., TRK1000001"
                    autocomplete="off"
                >
                <button class="btn-primary-custom" onclick="trackPackage()">
                    Track Package
                </button>
            </div>
            <div class="text-center mt-3">
                <small class="text-muted">Sample Tracking Numbers: TRK1000001, TRK1000002, TRK1000003</small>
            </div>
        </div>

        <!-- Tracking Results -->
        <div id="trackingResults" style="display: none;"></div>

        <!-- Features Section -->
        <div class="row mt-5 mb-5">
            <div class="col-md-4">
                <div class="info-card text-center">
                    <h3 style="color: var(--primary); font-size: 2.5rem;">📦</h3>
                    <h5>Real-Time Tracking</h5>
                    <p class="text-muted">Get live updates on your package location and delivery status</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card text-center">
                    <h3 style="color: var(--primary); font-size: 2.5rem;">🚚</h3>
                    <h5>Delivery Timeline</h5>
                    <p class="text-muted">View complete journey of your package from sender to destination</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card text-center">
                    <h3 style="color: var(--primary); font-size: 2.5rem;">📍</h3>
                    <h5>Location Updates</h5>
                    <p class="text-muted">Know exactly where your package is at every step of the way</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 DeliverTrack. All rights reserved. | Powered by Advanced Logistics Technology</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="js/script.js"></script>
</body>
</html>
