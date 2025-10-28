<?php
require_once 'auth.php';
require_once 'db.php';

// Get counts for dashboard
$locations_count = $conn->query("SELECT COUNT(*) as count FROM locations")->fetch_assoc()['count'];
$routes_count = $conn->query("SELECT COUNT(*) as count FROM routes")->fetch_assoc()['count'];
// FIXED: Changed 'is_available' to 'is_active' which exists in your cabs table
$cabs_count = $conn->query("SELECT COUNT(*) as count FROM cabs WHERE is_active = 1")->fetch_assoc()['count'];
$popular_locations = $conn->query("SELECT * FROM locations WHERE is_popular = 1 LIMIT 3");
// Fetch all packages from database
// $packages = $conn->query("SELECT * FROM packages");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Cab - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
        }
        
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--primary) 0%, #224abe 100%);
            min-height: 100vh;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 5px;
            border-radius: 5px;
            padding: 10px 15px;
        }
        
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        
        .topbar {
            height: 70px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            background: white;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-icon {
            font-size: 2rem;
            opacity: 0.3;
        }
        
        .bg-primary {
            background-color: var(--primary) !important;
        }
        
        .bg-success {
            background-color: var(--success) !important;
        }
        
        .bg-info {
            background-color: var(--info) !important;
        }
        
        .bg-warning {
            background-color: var(--warning) !important;
        }
        
        .popular-card {
            border-left: 5px solid var(--primary);
            transition: all 0.3s;
        }
        
        .popular-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .badge-popular {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--warning);
            color: #000;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .welcome-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1586016413664-864c0dd76f53?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body id="page-top">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-primary">
                <div class="position-sticky pt-3">
                    <a class="navbar-brand d-flex align-items-center justify-content-center mb-4" href="#">
                        <i class="fas fa-mountain fa-2x text-white me-2"></i>
                        <span class="h4 text-white fw-bold">Tourist Cab</span>
                    </a>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">
                                <i class="fas fa-fw fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="locations.php">
                                <i class="fas fa-fw fa-map-marker-alt"></i>
                                <span>Locations</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="city.php">
                                <i class="fas fa-fw fa-map-marker-alt"></i>
                                <span>City Locations</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="routes.php">
                                <i class="fas fa-fw fa-route"></i>
                                <span>Routes</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cabs.php">
                                <i class="fas fa-fw fa-taxi"></i>
                                <span>Cabs</span>
                            </a>
                        </li>

                         <li class="nav-item">
                            <a class="nav-link active" href="add_packages.php">
                                <i class="fas fa-fw fa-gift"></i>
                                <span>Packages</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Topbar -->
                <nav class="navbar topbar mb-4 static-top shadow">
                    <div class="container-fluid">
                        <h5 class="mb-0 text-gray-800">Dashboard</h5>
                        <div class="d-flex">
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle fa-fw"></i>
                                    <span>Admin</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-user fa-sm fa-fw mr-2"></i> Profile</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-cogs fa-sm fa-fw mr-2"></i> Settings</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Welcome Section -->
                <div class="welcome-section">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-4 fw-bold">Welcome to Tourist Cab</h1>
                            <p class="lead">Manage your travel destinations, routes and cab services all in one place</p>
                            <a href="locations.php" class="btn btn-light btn-lg">Get Started</a>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-mountain fa-10x opacity-50"></i>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Locations</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $locations_count ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-map-marker-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Routes</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $routes_count ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-route fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Available Cabs</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $cabs_count ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-taxi fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Popular Locations -->
                <!-- <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Popular Locations</h6>
                                <a href="locations.php" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php while($location = $popular_locations->fetch_assoc()): ?>
                                    <div class="col-md-4 mb-4">
                                        <div class="card popular-card h-100">
                                            <div class="position-relative">
                                                <div class="card-img-top bg-secondary" style="height: 150px; background: #eee;"></div>
                                                <span class="badge-popular">Popular</span>
                                            </div>
                                            <div class="card-body">
                                                <h5 class="card-title"><?= htmlspecialchars($location['name']) ?></h5>
                                                <p class="card-text text-muted">
                                                    <?= strlen($location['description']) > 100 ? 
                                                        substr(htmlspecialchars($location['description']), 0, 100) . '...' : 
                                                        htmlspecialchars($location['description']) ?>
                                                </p>
                                            </div>
                                            <div class="card-footer bg-white">
                                                <a href="locations.php" class="btn btn-sm btn-primary">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                    
                                    <?php if ($popular_locations->num_rows == 0): ?>
                                    <div class="col-12 text-center py-4">
                                        <i class="fas fa-star fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No popular locations marked yet</h5>
                                        <p>Mark locations as popular in the locations page</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4 mb-3 mb-md-0">
                                        <a href="locations.php?add=1" class="btn btn-primary btn-icon-split p-3">
                                            <span class="icon text-white-50">
                                                <i class="fas fa-plus"></i>
                                            </span>
                                            <span class="text">Add Location</span>
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-3 mb-md-0">
                                        <a href="routes.php?add=1" class="btn btn-success btn-icon-split p-3">
                                            <span class="icon text-white-50">
                                                <i class="fas fa-plus"></i>
                                            </span>
                                            <span class="text">Add Route</span>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="cabs.php?add=1" class="btn btn-info btn-icon-split p-3">
                                            <span class="icon text-white-50">
                                                <i class="fas fa-plus"></i>
                                            </span>
                                            <span class="text">Add Cab</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> Tourist Cab. All rights reserved. AB Software Solution</p>
        </div>
    </footer>

    
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enable tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>
</body>
</html>