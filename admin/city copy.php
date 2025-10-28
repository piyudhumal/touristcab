<?php
// city.php
require_once 'db.php';

// Create cities table if it doesn't exist
$create_table_sql = "CREATE TABLE IF NOT EXISTS cities (
    city_id INT AUTO_INCREMENT PRIMARY KEY,
    city_name VARCHAR(100) NOT NULL UNIQUE,
    city_status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (!$conn->query($create_table_sql)) {
    die("Error creating table: " . $conn->error);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_city'])) {
        $city_name = $conn->real_escape_string(trim($_POST['city_name']));
        $city_status = isset($_POST['city_status']) ? 1 : 0;
        
        // Check if city already exists
        $check_result = $conn->query("SELECT city_id FROM cities WHERE city_name = '$city_name'");
        if ($check_result->num_rows > 0) {
            $error = "City '$city_name' already exists!";
        } else {
            $conn->query("INSERT INTO cities (city_name, city_status) VALUES ('$city_name', $city_status)");
            header("Location: city.php?success=1");
            exit();
        }
    }
    
    if (isset($_POST['update_city'])) {
        $city_id = intval($_POST['city_id']);
        $city_name = $conn->real_escape_string(trim($_POST['city_name']));
        $city_status = isset($_POST['city_status']) ? 1 : 0;
        
        // Check if city name already exists (excluding current city)
        $check_result = $conn->query("SELECT city_id FROM cities WHERE city_name = '$city_name' AND city_id != $city_id");
        if ($check_result->num_rows > 0) {
            $error = "City '$city_name' already exists!";
        } else {
            $conn->query("UPDATE cities SET city_name = '$city_name', city_status = $city_status WHERE city_id = $city_id");
            header("Location: city.php?updated=1");
            exit();
        }
    }
    
    if (isset($_POST['delete_city'])) {
        $city_id = intval($_POST['city_id']);
        $conn->query("DELETE FROM cities WHERE city_id = $city_id");
        header("Location: city.php?deleted=1");
        exit();
    }
    
    if (isset($_POST['update_city_status'])) {
        $city_id = intval($_POST['city_id']);
        $city_status = isset($_POST['city_status']) ? 1 : 0;
        $conn->query("UPDATE cities SET city_status = $city_status WHERE city_id = $city_id");
        header("Location: city.php");
        exit();
    }
}

// Get all cities
$cities = [];
$result = $conn->query("SELECT * FROM cities ORDER BY city_status DESC, city_name");
while ($row = $result->fetch_assoc()) {
    $cities[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intercitycabtaxi Travel - City Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .city-card {
            transition: all 0.3s;
            border-radius: 10px;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .city-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .city-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            position: relative;
        }
        .active-city {
            border-left: 5px solid #28a745;
        }
        .inactive-city {
            border-left: 5px solid #dc3545;
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
        }
        .city-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-active {
            background-color: #28a745;
            color: white;
        }
        .status-inactive {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-mountain me-2"></i>Intercitycabtaxi Travel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="city.php">Cities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="locations.php">Locations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="routes.php">Routes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cabs.php">Cabs</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                City added successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                City updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-info alert-dismissible fade show">
                City deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="fw-bold"><i class="fas fa-city me-2"></i> City Management</h2>
                <p class="text-muted">Manage cities for your transportation services</p>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-custom text-white" data-bs-toggle="modal" data-bs-target="#addCityModal">
                    <i class="fas fa-plus me-2"></i>Add New City
                </button>
            </div>
        </div>

        <div class="row g-4">
            <?php if (empty($cities)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>No cities found. Add your first city to get started.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($cities as $city): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card city-card h-100 <?= $city['city_status'] ? 'active-city' : 'inactive-city' ?>">
                            <div class="city-header text-center">
                                <div class="city-icon">
                                    <i class="fas fa-city"></i>
                                </div>
                                <h5 class="card-title mb-0"><?= htmlspecialchars($city['city_name']) ?></h5>
                                
                                <span class="status-badge <?= $city['city_status'] ? 'status-active' : 'status-inactive' ?>">
                                    <?= $city['city_status'] ? 'ACTIVE' : 'INACTIVE' ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="text-muted">City ID:</span>
                                        <strong>#<?= $city['city_id'] ?></strong>
                                    </div>
                                    <div class="text-end">
                                        <span class="text-muted">Status:</span>
                                        <strong class="<?= $city['city_status'] ? 'text-success' : 'text-danger' ?>">
                                            <?= $city['city_status'] ? 'Active' : 'Inactive' ?>
                                        </strong>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <form method="POST" class="me-2">
                                        <input type="hidden" name="city_id" value="<?= $city['city_id'] ?>">
                                        <input type="hidden" name="city_status" value="<?= $city['city_status'] ? 0 : 1 ?>">
                                        <button type="submit" name="update_city_status" class="btn btn-sm <?= $city['city_status'] ? 'btn-warning' : 'btn-success' ?>">
                                            <?= $city['city_status'] ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                    </form>
                                    
                                    <button class="btn btn-sm btn-outline-primary me-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editCityModal" 
                                            onclick="editCity(<?= htmlspecialchars(json_encode($city)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this city? This action cannot be undone.')">
                                        <input type="hidden" name="city_id" value="<?= $city['city_id'] ?>">
                                        <button type="submit" name="delete_city" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <small class="text-muted">
                                    <?php
                                    $created = new DateTime($city['created_at']);
                                    $updated = new DateTime($city['updated_at']);
                                    echo "Created: " . $created->format('M j, Y');
                                    if ($created != $updated) {
                                        echo "<br>Updated: " . $updated->format('M j, Y');
                                    }
                                    ?>
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add City Modal -->
    <div class="modal fade" id="addCityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New City</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">City Name</label>
                            <input type="text" class="form-control" name="city_name" required 
                                   placeholder="Enter city name" maxlength="100">
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="city_status" id="city_status" checked>
                            <label class="form-check-label" for="city_status">
                                Active (Available for routes)
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_city" class="btn btn-custom text-white">Add City</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit City Modal -->
    <div class="modal fade" id="editCityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit City</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="city_id" id="edit_city_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">City Name</label>
                            <input type="text" class="form-control" name="city_name" id="edit_city_name" required 
                                   placeholder="Enter city name" maxlength="100">
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="city_status" id="edit_city_status">
                            <label class="form-check-label" for="edit_city_status">
                                Active (Available for routes)
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update_city" class="btn btn-custom text-white">Update City</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> Intercitycabtaxi Travel. All rights reserved. AB Software Solution</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editCity(city) {
            document.getElementById('edit_city_id').value = city.city_id;
            document.getElementById('edit_city_name').value = city.city_name;
            document.getElementById('edit_city_status').checked = city.city_status;
        }
    </script>
</body>
</html>