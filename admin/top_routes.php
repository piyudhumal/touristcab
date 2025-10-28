<?php
require_once '../db.php';

// Trip filter from URL
$trip_filter = isset($_GET['trip']) && in_array($_GET['trip'], ['oneway','roundtrip']) ? $_GET['trip'] : '';

// Build query with optional filter
$query = "
    SELECT 
        r.*, 
        f.name as from_name, 
        t.name as to_name,
        COUNT(c.id) as cab_count,
        MIN(c.base_rate) as min_price,
        GROUP_CONCAT(DISTINCT c.vehicle_name SEPARATOR ', ') as vehicles
    FROM routes r
    JOIN locations f ON r.from_location_id = f.id
    JOIN locations t ON r.to_location_id = t.id
    LEFT JOIN cabs c ON r.id = c.route_id AND c.is_active = 1
";

if (!empty($trip_filter)) {
    $trip_filter_clean = $conn->real_escape_string($trip_filter);
    $query .= " WHERE r.trip_type = '$trip_filter_clean'";
}

$query .= " 
    GROUP BY r.id, f.name, t.name, r.distance, r.duration, r.trip_type
    HAVING cab_count > 0
    ORDER BY cab_count DESC, min_price ASC
    LIMIT 10
";

// Get top routes
$routes = [];
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    // Set default values if columns don't exist
    if (!isset($row['base_intermediate_charge'])) {
        $row['base_intermediate_charge'] = 1000.00;
    }
    if (!isset($row['extra_day_charge'])) {
        $row['extra_day_charge'] = 1500.00;
    }
    if (!isset($row['trip_type'])) {
        $row['trip_type'] = 'oneway';
    }
    
    $routes[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Cab - Top Routes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .route-card {
            transition: all 0.3s;
            border-left: 4px solid #4e73df;
        }
        .route-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
        }
        .trip-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 15px;
        }
        .oneway-badge {
            background-color: #4e73df;
            color: white;
        }
        .roundtrip-badge {
            background-color: #1cc88a;
            color: white;
        }
        .popular-badge {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000;
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .price-tag {
            font-size: 1.5rem;
            font-weight: bold;
            color: #e74c3c;
        }
        .cab-count {
            background: #3498db;
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
        }
        .filter-active {
            background: #4e73df !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-mountain me-2"></i>InterCity Tours
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="locations.php">Locations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="routes.php">All Routes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="top_routes.php">Top Routes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cabs.php">Cabs</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="fw-bold"><i class="fas fa-fire me-2 text-warning"></i> Top Popular Routes</h2>
                <p class="text-muted">Most booked routes with best prices and cab availability</p>
            </div>
            <div class="col-md-6 text-end">
                <span class="popular-badge">
                    <i class="fas fa-crown me-1"></i> TOP 10 ROUTES
                </span>
            </div>
        </div>

        <!-- Trip Type Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title mb-3"><i class="fas fa-filter me-2"></i> Filter Routes</h6>
                        <div class="btn-group" role="group">
                            <a href="top_routes.php" 
                               class="btn btn-outline-primary <?= empty($trip_filter) ? 'filter-active' : '' ?>">
                                <i class="fas fa-list me-1"></i> All Routes
                            </a>
                            <a href="top_routes.php?trip=oneway" 
                               class="btn btn-outline-primary <?= $trip_filter === 'oneway' ? 'filter-active' : '' ?>">
                                <i class="fas fa-arrow-right me-1"></i> One Way
                            </a>
                            <a href="top_routes.php?trip=roundtrip" 
                               class="btn btn-outline-primary <?= $trip_filter === 'roundtrip' ? 'filter-active' : '' ?>">
                                <i class="fas fa-exchange-alt me-1"></i> Round Trip
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Routes List -->
        <div class="row">
            <div class="col-12">
                <?php if (!empty($routes)): ?>
                    <div class="row">
                        <?php foreach ($routes as $index => $route): ?>
                            <div class="col-lg-6 mb-4">
                                <div class="card route-card h-100">
                                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-primary">#<?= $index + 1 ?></span>
                                            <span class="trip-badge <?= $route['trip_type'] === 'roundtrip' ? 'roundtrip-badge' : 'oneway-badge' ?> ms-2">
                                                <?= ucfirst($route['trip_type']) ?>
                                            </span>
                                        </div>
                                        <span class="cab-count">
                                            <i class="fas fa-car me-1"></i> <?= $route['cab_count'] ?> cabs
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title mb-0">
                                                <?= htmlspecialchars($route['from_name']) ?> 
                                                <i class="fas fa-arrow-right mx-2 text-muted"></i>
                                                <?= htmlspecialchars($route['to_name']) ?>
                                            </h5>
                                        </div>
                                        
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <small class="text-muted">
                                                    <i class="fas fa-road me-1"></i> Distance
                                                </small>
                                                <p class="mb-0 fw-bold"><?= $route['distance'] ?> km</p>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i> Duration
                                                </small>
                                                <p class="mb-0 fw-bold"><?= htmlspecialchars($route['duration']) ?></p>
                                            </div>
                                        </div>

                                        <!-- Pricing -->
                                        <div class="pricing-section mb-3 p-3 bg-light rounded">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <small class="text-muted">Starting from</small>
                                                    <div class="price-tag">₹<?= number_format($route['min_price']) ?></div>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <a href="route_cab.php?route_id=<?= $route['id'] ?>" 
                                                       class="btn btn-custom btn-sm">
                                                        <i class="fas fa-eye me-1"></i> View Cabs
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Available Vehicles -->
                                        <?php if (!empty($route['vehicles'])): ?>
                                            <div class="vehicles-section">
                                                <small class="text-muted">
                                                    <i class="fas fa-car me-1"></i> Available Vehicles:
                                                </small>
                                                <p class="mb-0 small"><?= htmlspecialchars($route['vehicles']) ?></p>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Pricing Rules -->
                                        <div class="pricing-rules mt-3">
                                            <small class="text-muted d-block mb-1">
                                                <i class="fas fa-money-bill-wave me-1"></i> Pricing Rules:
                                            </small>
                                            <div class="row small">
                                                <div class="col-6">
                                                    <span class="text-muted">
                                                        Base: ₹<?= number_format($route['base_intermediate_charge'], 2) ?>
                                                    </span>
                                                </div>
                                                <div class="col-6">
                                                    <span class="text-muted">
                                                        Extra Day: ₹<?= number_format($route['extra_day_charge'], 2) ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php if (!empty($route['route_details'])): ?>
                                            <div class="route-details mt-2">
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle me-1"></i> 
                                                    <?= htmlspecialchars($route['route_details']) ?>
                                                </small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-footer bg-white">
                                        <div class="row">
                                            <div class="col-6">
                                                <a href="tel:+919876543210" class="btn btn-outline-success btn-sm w-100">
                                                    <i class="fas fa-phone me-1"></i> Call
                                                </a>
                                            </div>
                                            <div class="col-6">
                                                <a href="https://wa.me/919876543210?text=<?= urlencode("I want to book a cab from {$route['from_name']} to {$route['to_name']}") ?>" 
                                                   class="btn btn-outline-success btn-sm w-100" target="_blank">
                                                    <i class="fab fa-whatsapp me-1"></i> WhatsApp
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-route fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No popular routes found</h4>
                        <p class="text-muted"><?= !empty($trip_filter) ? "Try changing your filter or check back later." : "Routes will appear here as they become popular." ?></p>
                        <a href="routes.php" class="btn btn-custom">
                            <i class="fas fa-list me-1"></i> View All Routes
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistics -->
        <?php if (!empty($routes)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-chart-bar me-2"></i> Route Statistics</h5>
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-primary mb-0"><?= count($routes) ?></h3>
                                    <small class="text-muted">Total Top Routes</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-success mb-0">
                                        <?= count(array_filter($routes, function($route) { return $route['trip_type'] === 'oneway'; })) ?>
                                    </h3>
                                    <small class="text-muted">One Way Routes</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-info mb-0">
                                        <?= count(array_filter($routes, function($route) { return $route['trip_type'] === 'roundtrip'; })) ?>
                                    </h3>
                                    <small class="text-muted">Round Trip Routes</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <h3 class="text-warning mb-0">
                                        <?= array_sum(array_column($routes, 'cab_count')) ?>
                                    </h3>
                                    <small class="text-muted">Total Available Cabs</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> Intercitycabtaxi Travel. All rights reserved. AB Software Solution</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>