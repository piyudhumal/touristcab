<?php 
require_once '../db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_location'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $is_popular = isset($_POST['is_popular']) ? 1 : 0;
        
        $conn->query("INSERT INTO locations (name, is_popular) VALUES ('$name', $is_popular)");
        header("Location: locations.php?success=1");
        exit();
    }
    
    if (isset($_POST['delete_location'])) {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM locations WHERE id = $id");
        header("Location: locations.php?deleted=1");
        exit();
    }
}

// Handle search query
$search_query = "";
$locations = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM locations WHERE name LIKE '%$search_query%'";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $locations[] = $row;
        }
    }
} else {
    $sql = "SELECT * FROM locations";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $locations[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Cab - Locations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
        }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1586016413664-864c0dd76f53?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 40px;
        }
        .location-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            transition: background-color 0.2s ease-in-out;
        }
        .location-item:hover {
            background-color: #f8f9fa;
        }
        .location-item:last-child {
            border-bottom: none;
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
                        <a class="nav-link active" href="locations.php">Locations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="routes.php">Routes</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Explore InterCity Tours</h1>
            <p class="lead">Discover the most beautiful locations and plan your perfect journey</p>
        </div>
    </div>

    <div class="container mb-5">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Location added successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-info alert-dismissible fade show">
                Location deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="fw-bold"><i class="fas fa-map-marker-alt me-2"></i> Locations</h2>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-custom text-white" data-bs-toggle="modal" data-bs-target="#addLocationModal">
                    <i class="fas fa-plus me-2"></i>Add New Location
                </button>
            </div>
        </div>
        
        <div class="mb-4">
            <form action="locations.php" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search locations..." name="search" value="<?= htmlspecialchars($search_query) ?>">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <a href="locations.php" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>

        <?php if (empty($locations)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No locations found.</h4>
                <p>Add your first location or try a different search.</p>
            </div>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($locations as $location): ?>
                    <li class="list-group-item location-item">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-pin me-3 text-primary"></i>
                            <h5 class="mb-0 me-3"><?= htmlspecialchars($location['name']) ?></h5>
                            <?php if ($location['is_popular']): ?>
                                <span class="badge bg-warning text-dark">Popular</span>
                            <?php endif; ?>
                        </div>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this location?')">
                            <input type="hidden" name="id" value="<?= $location['id'] ?>">
                            <button type="submit" name="delete_location" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="addLocationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Location Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_popular" id="isPopular">
                            <label class="form-check-label" for="isPopular">
                                Mark as popular location
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_location" class="btn btn-custom text-white">Save Location</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> Tourist Cab . All rights reserved. AB Software Solution</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>
</body>
</html>