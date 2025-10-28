<?php
require_once '../db.php';

// Check if routes table has the new columns, if not add them
$columns_check = $conn->query("SHOW COLUMNS FROM routes LIKE 'base_intermediate_charge'");
if ($columns_check->num_rows == 0) {
    $conn->query("ALTER TABLE routes ADD COLUMN base_intermediate_charge DECIMAL(10,2) DEFAULT 1000.00");
    $conn->query("ALTER TABLE routes ADD COLUMN extra_day_charge DECIMAL(10,2) DEFAULT 1500.00");
}

// Check if trip_type column exists, if not add it
$trip_type_check = $conn->query("SHOW COLUMNS FROM routes LIKE 'trip_type'");
if ($trip_type_check->num_rows == 0) {
    $conn->query("ALTER TABLE routes ADD COLUMN trip_type ENUM('oneway', 'roundtrip') DEFAULT 'oneway'");
}

// Check if is_top_route column exists, if not add it
$top_route_check = $conn->query("SHOW COLUMNS FROM routes LIKE 'is_top_route'");
if ($top_route_check->num_rows == 0) {
    $conn->query("ALTER TABLE routes ADD COLUMN is_top_route BOOLEAN DEFAULT FALSE");
    $conn->query("ALTER TABLE routes ADD COLUMN display_order INT DEFAULT 0");
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_route'])) {
        $from_location = intval($_POST['from_location']);
        $to_location = intval($_POST['to_location']);
        $distance = floatval($_POST['distance']);
        $duration = $conn->real_escape_string($_POST['duration']);
        $details = $conn->real_escape_string($_POST['route_details']);
        $intermediate_charge = floatval($_POST['intermediate_charge']);
        $extra_day_charge = floatval($_POST['extra_day_charge']);
        $trip_type = $conn->real_escape_string($_POST['trip_type']);
        $is_top_route = isset($_POST['is_top_route']) ? 1 : 0;
        $display_order = intval($_POST['display_order']);
        
        // Insert the route
        $conn->query("INSERT INTO routes (from_location_id, to_location_id, distance, duration, route_details, base_intermediate_charge, extra_day_charge, trip_type, is_top_route, display_order) 
                     VALUES ($from_location, $to_location, $distance, '$duration', '$details', $intermediate_charge, $extra_day_charge, '$trip_type', $is_top_route, $display_order)");
        
        header("Location: routes.php?success=1");
        exit();
    }
    
    if (isset($_POST['update_route'])) {
        $id = intval($_POST['id']);
        $from_location = intval($_POST['from_location']);
        $to_location = intval($_POST['to_location']);
        $distance = floatval($_POST['distance']);
        $duration = $conn->real_escape_string($_POST['duration']);
        $details = $conn->real_escape_string($_POST['route_details']);
        $intermediate_charge = floatval($_POST['intermediate_charge']);
        $extra_day_charge = floatval($_POST['extra_day_charge']);
        $trip_type = $conn->real_escape_string($_POST['trip_type']);
        $is_top_route = isset($_POST['is_top_route']) ? 1 : 0;
        $display_order = intval($_POST['display_order']);
        
        // Update the route
        $conn->query("UPDATE routes SET 
                     from_location_id = $from_location, 
                     to_location_id = $to_location, 
                     distance = $distance, 
                     duration = '$duration', 
                     route_details = '$details',
                     base_intermediate_charge = $intermediate_charge,
                     extra_day_charge = $extra_day_charge,
                     trip_type = '$trip_type',
                     is_top_route = $is_top_route,
                     display_order = $display_order
                     WHERE id = $id");
        
        header("Location: routes.php?updated=1");
        exit();
    }
    
    if (isset($_POST['delete_route'])) {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM routes WHERE id = $id");
        header("Location: routes.php?deleted=1");
        exit();
    }
}

// Get route details for editing if ID is provided
$edit_route = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_result = $conn->query("
        SELECT r.*, 
               f.name as from_name, 
               t.name as to_name 
        FROM routes r
        JOIN locations f ON r.from_location_id = f.id
        JOIN locations t ON r.to_location_id = t.id
        WHERE r.id = $edit_id
    ");
    
    if ($edit_result->num_rows > 0) {
        $edit_route = $edit_result->fetch_assoc();
    }
}

// Get filter if set
$trip_filter = isset($_GET['trip_type']) ? $_GET['trip_type'] : '';
$top_route_filter = isset($_GET['top_route']) ? $_GET['top_route'] : '';

// Build query with optional filter
$query = "
    SELECT r.*, 
           f.name as from_name, 
           t.name as to_name 
    FROM routes r
    JOIN locations f ON r.from_location_id = f.id
    JOIN locations t ON r.to_location_id = t.id
";

$where_conditions = [];
if (!empty($trip_filter)) {
    $trip_filter_clean = $conn->real_escape_string($trip_filter);
    $where_conditions[] = "r.trip_type = '$trip_filter_clean'";
}

if (!empty($top_route_filter)) {
    if ($top_route_filter === 'top') {
        $where_conditions[] = "r.is_top_route = TRUE";
    } elseif ($top_route_filter === 'regular') {
        $where_conditions[] = "r.is_top_route = FALSE";
    }
}

if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

$query .= " ORDER BY r.is_top_route DESC, r.display_order ASC, r.created_at DESC";

// Get all routes with location names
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
    if (!isset($row['is_top_route'])) {
        $row['is_top_route'] = false;
    }
    if (!isset($row['display_order'])) {
        $row['display_order'] = 0;
    }
    
    $routes[] = $row;
}

$locations = getLocations($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Cab - Routes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .route-card {
            transition: all 0.3s;
            border-left: 4px solid #4e73df;
        }
        .top-route-card {
            border-left: 4px solid #ffc107;
            background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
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
        .btn-edit {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
        .top-route-badge {
            background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
            color: #000;
            font-weight: bold;
        }
        .top-route-star {
            color: #ffc107;
            text-shadow: 0 0 5px rgba(255,193,7,0.5);
        }
        .form-check-input:checked {
            background-color: #ffc107;
            border-color: #ffc107;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-mountain me-2"></i>Tourist Cab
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
                        <a class="nav-link active" href="routes.php">Routes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="top_routes.php">Top Routes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cabs.php">Cabs</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <!-- Success Messages -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Route added successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Route updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-info alert-dismissible fade show">
                Route deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="fw-bold"><i class="fas fa-route me-2"></i> Travel Routes</h2>
                <p class="text-muted">Manage all travel routes and their pricing</p>
            </div>
            <div class="col-md-6 text-end">
                
                <button class="btn btn-custom text-white" data-bs-toggle="modal" data-bs-target="#addRouteModal">
                    <i class="fas fa-plus me-2"></i>Add New Route
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-3">
                <form method="GET" action="routes.php">
                    <div class="form-group mb-3">
                        <label for="trip_type_filter" class="form-label">Trip Type</label>
                        <select name="trip_type" id="trip_type_filter" class="form-select" onchange="this.form.submit()">
                            <option value="">All Trip Types</option>
                            <option value="oneway" <?= $trip_filter === 'oneway' ? 'selected' : '' ?>>One Way</option>
                            <option value="roundtrip" <?= $trip_filter === 'roundtrip' ? 'selected' : '' ?>>Round Trip</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="top_route_filter" class="form-label">Route Type</label>
                        <select name="top_route" id="top_route_filter" class="form-select" onchange="this.form.submit()">
                            <option value="">All Routes</option>
                            <option value="top" <?= $top_route_filter === 'top' ? 'selected' : '' ?>>Top Routes</option>
                            <option value="regular" <?= $top_route_filter === 'regular' ? 'selected' : '' ?>>Regular Routes</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Routes List -->
        <div class="row">
            <div class="col-12">
                <?php if (!empty($routes)): ?>
                    <div class="list-group">
                        <?php foreach ($routes as $route): ?>
                            <div class="list-group-item mb-3 route-card <?= $route['is_top_route'] ? 'top-route-card' : '' ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div style="flex: 1;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="mb-0">
                                                <?php if ($route['is_top_route']): ?>
                                                    <i class="fas fa-star top-route-star me-2"></i>
                                                <?php endif; ?>
                                                <?= htmlspecialchars($route['from_name']) ?> 
                                                <i class="fas fa-arrow-right mx-2 text-muted"></i>
                                                <?= htmlspecialchars($route['to_name']) ?>
                                            </h5>
                                            <div class="d-flex gap-2">
                                                <?php if ($route['is_top_route']): ?>
                                                    <span class="trip-badge top-route-badge">
                                                        <i class="fas fa-crown me-1"></i> Top Route
                                                    </span>
                                                <?php endif; ?>
                                                <span class="trip-badge <?= $route['trip_type'] === 'roundtrip' ? 'roundtrip-badge' : 'oneway-badge' ?>">
                                                    <?= ucfirst($route['trip_type']) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <p class="mb-1">
                                            <span class="badge bg-primary me-2">
                                                <i class="fas fa-road me-1"></i> <?= $route['distance'] ?> km
                                            </span>
                                            <span class="badge bg-success me-2">
                                                <i class="fas fa-clock me-1"></i> <?= htmlspecialchars($route['duration']) ?>
                                            </span>
                                            <?php if ($route['is_top_route'] && $route['display_order'] > 0): ?>
                                                <span class="badge bg-info">
                                                    <i class="fas fa-sort-numeric-down me-1"></i> Order: <?= $route['display_order'] ?>
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                        
                                        <!-- Pricing Rules -->
                                        <div class="pricing-rules mt-3">
                                            <h6 class="mb-2"><i class="fas fa-money-bill-wave me-1"></i> Pricing Rules:</h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="fas fa-stop-circle me-1"></i> Base Charge: ₹<?= number_format($route['base_intermediate_charge'], 2) ?>
                                                    </small>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar-day me-1"></i> Extra Day Charge: ₹<?= number_format($route['extra_day_charge'], 2) ?> per day
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php if (!empty($route['route_details'])): ?>
                                            <p class="mt-2 mb-0 text-muted">
                                                <?= htmlspecialchars($route['route_details']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex">
                                        <a href="?edit=<?= $route['id'] ?>" class="btn btn-sm btn-edit text-white me-2">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this route?')">
                                            <input type="hidden" name="id" value="<?= $route['id'] ?>">
                                            <button type="submit" name="delete_route" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-route fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No routes found</h4>
                        <p>Create your first route to get started</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Route Modal -->
    <div class="modal fade" id="addRouteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $edit_route ? 'Edit Route' : 'Add New Route' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <?php if ($edit_route): ?>
                        <input type="hidden" name="id" value="<?= $edit_route['id'] ?>">
                    <?php endif; ?>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">From Location</label>
                                <select class="form-select" name="from_location" required id="fromLocation">
                                    <option value="">Select location</option>
                                    <?php foreach ($locations as $location): ?>
                                        <option value="<?= $location['id'] ?>" <?= ($edit_route && $edit_route['from_location_id'] == $location['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($location['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">To Location</label>
                                <select class="form-select" name="to_location" required id="toLocation">
                                    <option value="">Select location</option>
                                    <?php foreach ($locations as $location): ?>
                                        <option value="<?= $location['id'] ?>" <?= ($edit_route && $edit_route['to_location_id'] == $location['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($location['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Distance (km)</label>
                                <input type="number" step="0.01" class="form-control" name="distance" required value="<?= $edit_route ? $edit_route['distance'] : '' ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Duration</label>
                                <input type="text" class="form-control" name="duration" placeholder="e.g. 2 hours" required value="<?= $edit_route ? htmlspecialchars($edit_route['duration']) : '' ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Trip Type</label>
                                <select name="trip_type" class="form-select" required>
                                    <option value="oneway" <?= ($edit_route && $edit_route['trip_type'] === 'oneway') ? 'selected' : '' ?>>One Way</option>
                                    <option value="roundtrip" <?= ($edit_route && $edit_route['trip_type'] === 'roundtrip') ? 'selected' : '' ?>>Round Trip</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Base Charge (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="intermediate_charge" value="<?= $edit_route ? $edit_route['base_intermediate_charge'] : '1000.00' ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Extra Day Charge (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="extra_day_charge" value="<?= $edit_route ? $edit_route['extra_day_charge'] : '1500.00' ?>" required>
                            </div>
                        </div>
                        
                        <!-- Top Route Options -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_top_route" id="isTopRoute" <?= ($edit_route && $edit_route['is_top_route']) ? 'checked' : '' ?>>
                                    <label class="form-check-label fw-bold text-warning" for="isTopRoute">
                                        <i class="fas fa-star me-1"></i> Mark as Top Route
                                    </label>
                                </div>
                                <small class="text-muted">Top routes will be featured prominently on the website</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Display Order</label>
                                <input type="number" class="form-control" name="display_order" value="<?= $edit_route ? $edit_route['display_order'] : '0' ?>" min="0" max="100">
                                <small class="text-muted">Lower numbers appear first (0 = default order)</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Route Details</label>
                            <textarea class="form-control" name="route_details" rows="3" placeholder="Enter route details, landmarks, or special instructions"><?= $edit_route ? htmlspecialchars($edit_route['route_details']) : '' ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <?php if ($edit_route): ?>
                            <button type="submit" name="update_route" class="btn btn-edit text-white">Update Route</button>
                        <?php else: ?>
                            <button type="submit" name="add_route" class="btn btn-custom text-white">Save Route</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> Tourist Cab. All rights reserved. AB Software Solution</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // If we're editing, show the modal automatically
            <?php if ($edit_route): ?>
                var addRouteModal = new bootstrap.Modal(document.getElementById('addRouteModal'));
                addRouteModal.show();
            <?php endif; ?>

            // Toggle display order field based on top route checkbox
            const topRouteCheckbox = document.getElementById('isTopRoute');
            const displayOrderInput = document.querySelector('input[name="display_order"]');
            
            function toggleDisplayOrder() {
                if (topRouteCheckbox.checked) {
                    displayOrderInput.closest('.col-md-6').style.display = 'block';
                } else {
                    displayOrderInput.closest('.col-md-6').style.display = 'none';
                    displayOrderInput.value = '0';
                }
            }
            
            topRouteCheckbox.addEventListener('change', toggleDisplayOrder);
            toggleDisplayOrder(); // Initial call
        });
    </script>
</body>
</html>