<?php
// airport.php
require_once 'db.php';

// Create tbl_airport table if it doesn't exist
$create_table_sql = "CREATE TABLE IF NOT EXISTS tbl_airport (
    id INT AUTO_INCREMENT PRIMARY KEY,
    airport_location VARCHAR(255) NOT NULL,
    airport_name VARCHAR(255) NOT NULL,
    vehicle_type VARCHAR(100),
    vehicle_name VARCHAR(255),
    capacity INT DEFAULT 4,
    vehicle_url VARCHAR(500),
    vehicle_image VARCHAR(500), -- New column for image path
    base_rate DECIMAL(10, 2),
    discounted_rate DECIMAL(10, 2),
    ac_charges DECIMAL(10, 2),
    inclusive_details TEXT,
    exclusive_details TEXT,
    terms_conditions TEXT,
    is_active TINYINT(1) DEFAULT 1,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if (!$conn->query($create_table_sql)) {
    die("Error creating table: " . $conn->error);
}

// Add capacity column to the table if it doesn't exist
$check_column_sql = "SHOW COLUMNS FROM tbl_airport LIKE 'capacity'";
$result = $conn->query($check_column_sql);
if ($result->num_rows == 0) {
    $add_column_sql = "ALTER TABLE tbl_airport ADD COLUMN capacity INT DEFAULT 4 AFTER vehicle_name";
    $conn->query($add_column_sql);
}

// Add vehicle_image column to the table if it doesn't exist
$check_image_column_sql = "SHOW COLUMNS FROM tbl_airport LIKE 'vehicle_image'";
$result_image = $conn->query($check_image_column_sql);
if ($result_image->num_rows == 0) {
    $add_image_column_sql = "ALTER TABLE tbl_airport ADD COLUMN vehicle_image VARCHAR(500) AFTER vehicle_url";
    $conn->query($add_image_column_sql);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_airport'])) {
        $airport_location = $conn->real_escape_string($_POST['airport_location']);
        $airport_name = $conn->real_escape_string($_POST['airport_name']);
        $vehicle_type = $conn->real_escape_string($_POST['vehicle_type']);
        $vehicle_name = $conn->real_escape_string($_POST['vehicle_name']);
        $capacity = intval($_POST['capacity']);
        $vehicle_url = $conn->real_escape_string($_POST['vehicle_url']);
        $base_rate = floatval($_POST['base_rate']);
        $discounted_rate = floatval($_POST['discounted_rate']);
        $ac_charges = floatval($_POST['ac_charges']);
        $inclusive_details = $conn->real_escape_string($_POST['inclusive_details']);
        $exclusive_details = $conn->real_escape_string($_POST['exclusive_details']);
        $terms_conditions = $conn->real_escape_string($_POST['terms_conditions']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $status = isset($_POST['status']) ? 1 : 0;
        
        // Handle image upload
        $vehicle_image = '';
        if (isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/airport/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['vehicle_image']['name'], PATHINFO_EXTENSION);
            $file_name = 'vehicle_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            // Check if image file is an actual image
            $check = getimagesize($_FILES['vehicle_image']['tmp_name']);
            if ($check !== false) {
                if (move_uploaded_file($_FILES['vehicle_image']['tmp_name'], $file_path)) {
                    $vehicle_image = $file_path;
                }
            }
        }

        $sql = "INSERT INTO tbl_airport (airport_location, airport_name, vehicle_type, vehicle_name, capacity, vehicle_url, vehicle_image, base_rate, discounted_rate, ac_charges, inclusive_details, exclusive_details, terms_conditions, is_active, status) 
                VALUES ('$airport_location', '$airport_name', '$vehicle_type', '$vehicle_name', $capacity, '$vehicle_url', '$vehicle_image', $base_rate, $discounted_rate, $ac_charges, '$inclusive_details', '$exclusive_details', '$terms_conditions', $is_active, $status)";
        
        if ($conn->query($sql)) {
            header("Location: airport.php?success=1");
            exit();
        } else {
            $error = "Error adding airport: " . $conn->error;
        }
    }

    if (isset($_POST['update_airport'])) {
        $id = intval($_POST['id']);
        $airport_location = $conn->real_escape_string($_POST['airport_location']);
        $airport_name = $conn->real_escape_string($_POST['airport_name']);
        $vehicle_type = $conn->real_escape_string($_POST['vehicle_type']);
        $vehicle_name = $conn->real_escape_string($_POST['vehicle_name']);
        $capacity = intval($_POST['capacity']);
        $vehicle_url = $conn->real_escape_string($_POST['vehicle_url']);
        $base_rate = floatval($_POST['base_rate']);
        $discounted_rate = floatval($_POST['discounted_rate']);
        $ac_charges = floatval($_POST['ac_charges']);
        $inclusive_details = $conn->real_escape_string($_POST['inclusive_details']);
        $exclusive_details = $conn->real_escape_string($_POST['exclusive_details']);
        $terms_conditions = $conn->real_escape_string($_POST['terms_conditions']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $status = isset($_POST['status']) ? 1 : 0;
        
        // Handle image upload
        $vehicle_image = '';
        if (isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/airport/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['vehicle_image']['name'], PATHINFO_EXTENSION);
            $file_name = 'vehicle_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            // Check if image file is an actual image
            $check = getimagesize($_FILES['vehicle_image']['tmp_name']);
            if ($check !== false) {
                if (move_uploaded_file($_FILES['vehicle_image']['tmp_name'], $file_path)) {
                    $vehicle_image = $file_path;
                    // Delete old image if exists
                    $old_image_sql = "SELECT vehicle_image FROM tbl_airport WHERE id = $id";
                    $old_image_result = $conn->query($old_image_sql);
                    if ($old_image_result->num_rows > 0) {
                        $old_image = $old_image_result->fetch_assoc()['vehicle_image'];
                        if (!empty($old_image) && file_exists($old_image)) {
                            unlink($old_image);
                        }
                    }
                    // Update with new image
                    $conn->query("UPDATE tbl_airport SET vehicle_image = '$vehicle_image' WHERE id = $id");
                }
            }
        }

        $sql = "UPDATE tbl_airport SET 
                airport_location = '$airport_location', 
                airport_name = '$airport_name', 
                vehicle_type = '$vehicle_type',
                vehicle_name = '$vehicle_name',
                capacity = $capacity,
                vehicle_url = '$vehicle_url',
                base_rate = $base_rate,
                discounted_rate = $discounted_rate,
                ac_charges = $ac_charges,
                inclusive_details = '$inclusive_details',
                exclusive_details = '$exclusive_details',
                terms_conditions = '$terms_conditions',
                is_active = $is_active,
                status = $status 
                WHERE id = $id";
        
        if ($conn->query($sql)) {
            header("Location: airport.php?updated=1");
            exit();
        } else {
            $error = "Error updating airport: " . $conn->error;
        }
    }

    if (isset($_POST['delete_airport'])) {
        $id = intval($_POST['id']);
        
        // Delete associated image
        $image_sql = "SELECT vehicle_image FROM tbl_airport WHERE id = $id";
        $image_result = $conn->query($image_sql);
        if ($image_result->num_rows > 0) {
            $image_path = $image_result->fetch_assoc()['vehicle_image'];
            if (!empty($image_path) && file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        $conn->query("DELETE FROM tbl_airport WHERE id = $id");
        header("Location: airport.php?deleted=1");
        exit();
    }

    if (isset($_POST['update_airport_status'])) {
        $id = intval($_POST['id']);
        $status = isset($_POST['status']) ? 1 : 0;
        $conn->query("UPDATE tbl_airport SET status = $status WHERE id = $id");
        header("Location: airport.php");
        exit();
    }
}

// Get all airports
$airports = [];
$sql = "SELECT * FROM tbl_airport ORDER BY status DESC, airport_name";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $airports[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Cab - Airport Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #1a73e8 0%, #6c5ce7 100%);
            --secondary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            --warning-gradient: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            --danger-gradient: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .page-header {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            border-left: 4px solid #1a73e8;
        }
        
        .airport-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        
        .airport-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow);
            border: none;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .airport-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }
        
        .airport-header {
            background: var(--primary-gradient);
            color: white;
            padding: 20px;
            position: relative;
        }
        
        .airport-icon {
            font-size: 2.2rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        
        .airport-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .airport-location {
            font-size: 0.95rem;
            opacity: 0.9;
        }
        
        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .status-active {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: white;
        }
        
        .status-inactive {
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            color: white;
        }
        
        .card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .airport-details {
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        .detail-item {
            display: flex;
            margin-bottom: 12px;
            align-items: flex-start;
        }
        
        .detail-icon {
            width: 24px;
            margin-right: 12px;
            color: #6c5ce7;
            flex-shrink: 0;
        }
        
        .detail-content {
            flex-grow: 1;
        }
        
        .detail-label {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 2px;
        }
        
        .detail-value {
            font-size: 0.95rem;
            font-weight: 500;
            color: #343a40;
        }
        
        .pricing-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 8px;
            margin-bottom: 8px;
        }
        
        .base-price {
            background: rgba(52, 152, 219, 0.1);
            color: #2980b9;
        }
        
        .discount-price {
            background: rgba(46, 204, 113, 0.1);
            color: #27ae60;
        }
        
        .ac-price {
            background: rgba(155, 89, 182, 0.1);
            color: #8e44ad;
        }
        
        .card-footer {
            background: rgba(0, 0, 0, 0.03);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 15px 20px;
        }
        
        .action-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-status {
            border-radius: 8px;
            padding: 6px 15px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .btn-edit {
            color: #6c5ce7;
            border: 1px solid #6c5ce7;
            border-radius: 8px;
            padding: 6px 12px;
        }
        
        .btn-edit:hover {
            background: #6c5ce7;
            color: white;
        }
        
        .btn-delete {
            color: #e74c3c;
            border: 1px solid #e74c3c;
            border-radius: 8px;
            padding: 6px 12px;
        }
        
        .btn-delete:hover {
            background: #e74c3c;
            color: white;
        }
        
        .modal-content {
            border-radius: 16px;
            overflow: hidden;
            border: none;
            box-shadow: var(--hover-shadow);
        }
        
        .modal-header {
            background: var(--primary-gradient);
            color: white;
        }
        
        .btn-close {
            filter: invert(1);
        }
        
        .btn-custom {
            background: var(--primary-gradient);
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(108, 92, 231, 0.4);
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 0 0.25rem rgba(108, 92, 231, 0.25);
        }
        
        .form-check-input:checked {
            background-color: #6c5ce7;
            border-color: #6c5ce7;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
        }
        
        .empty-state-icon {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        footer {
            margin-top: 60px;
        }
        
        .vehicle-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .image-preview {
            width: 100%;
            height: 200px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            overflow: hidden;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
        }
        
        .image-placeholder {
            color: #6c757d;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-plane-departure me-2"></i>Tourist Cab
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="city.php">Cities</a></li>
                    <li class="nav-item"><a class="nav-link" href="locations.php">Locations</a></li>
                    <li class="nav-item"><a class="nav-link" href="routes.php">Routes</a></li>
                    <li class="nav-item"><a class="nav-link" href="cabs.php">Cabs</a></li>
                    <li class="nav-item"><a class="nav-link active" href="airport.php">Airports</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Airport added successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Airport updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i>Airport deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-2"><i class="fas fa-plane me-2"></i> Airport Management</h2>
                    <p class="text-muted mb-0">Manage airports for your transportation services</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <button class="btn btn-custom text-white" data-bs-toggle="modal" data-bs-target="#addAirportModal">
                        <i class="fas fa-plus me-2"></i>Add New Airport
                    </button>
                </div>
            </div>
        </div>

        <?php if (empty($airports)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-plane-arrival"></i>
                </div>
                <h4 class="mb-3">No Airports Found</h4>
                <p class="text-muted mb-4">Get started by adding your first airport to the system</p>
                <button class="btn btn-custom text-white" data-bs-toggle="modal" data-bs-target="#addAirportModal">
                    <i class="fas fa-plus me-2"></i>Add New Airport
                </button>
            </div>
        <?php else: ?>
            <div class="airport-grid">
                <?php foreach ($airports as $airport): ?>
                    <div class="airport-card">
                        <div class="airport-header">
                            <div class="airport-icon">
                                <i class="fas fa-plane"></i>
                            </div>
                            <h5 class="airport-title"><?= htmlspecialchars($airport['airport_name']) ?></h5>
                            <p class="airport-location mb-0"><?= htmlspecialchars($airport['airport_location']) ?></p>
                            <span class="status-badge <?= $airport['status'] ? 'status-active' : 'status-inactive' ?>">
                                <?= $airport['status'] ? 'ACTIVE' : 'INACTIVE' ?>
                            </span>
                        </div>
                        
                        <div class="card-body">
                            <?php if (!empty($airport['vehicle_image'])): ?>
                                <img src="<?= htmlspecialchars($airport['vehicle_image']) ?>" class="vehicle-image" alt="Vehicle Image">
                            <?php endif; ?>
                            
                            <div class="airport-details">
                                <?php if (!empty($airport['vehicle_name'])): ?>
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-car"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Vehicle</div>
                                            <div class="detail-value">
                                                <?= htmlspecialchars($airport['vehicle_name']) ?>
                                                <?php if (!empty($airport['vehicle_type'])): ?>
                                                    <small class="text-muted">(<?= htmlspecialchars($airport['vehicle_type']) ?>)</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($airport['capacity'])): ?>
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Passenger Capacity</div>
                                            <div class="detail-value">
                                                <?= htmlspecialchars($airport['capacity']) ?> persons
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-tag"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Pricing</div>
                                            <div>
                                                <span class="pricing-badge base-price">
                                                    Base: ₹<?= number_format($airport['base_rate'], 2) ?>
                                                </span>
                                                <span class="pricing-badge discount-price">
                                                    Discount: ₹<?= number_format($airport['discounted_rate'], 2) ?>
                                                </span>
                                                <?php if ($airport['ac_charges']): ?>
                                                    <span class="pricing-badge ac-price">
                                                        AC: ₹<?= number_format($airport['ac_charges'], 2) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($airport['inclusive_details'])): ?>
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Inclusions</div>
                                            <div class="detail-value"><?= htmlspecialchars(substr($airport['inclusive_details'], 0, 50)) ?>...</div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($airport['exclusive_details'])): ?>
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-times-circle"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Exclusions</div>
                                            <div class="detail-value"><?= htmlspecialchars(substr($airport['exclusive_details'], 0, 50)) ?>...</div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="action-buttons">
                                <form method="POST" class="me-2">
                                    <input type="hidden" name="id" value="<?= $airport['id'] ?>">
                                    <input type="hidden" name="status" value="<?= $airport['status'] ? 0 : 1 ?>">
                                    <button type="submit" name="update_airport_status" class="btn btn-sm <?= $airport['status'] ? 'btn-warning' : 'btn-success' ?> btn-status">
                                        <i class="fas <?= $airport['status'] ? 'fa-pause' : 'fa-play' ?> me-1"></i>
                                        <?= $airport['status'] ? 'Deactivate' : 'Activate' ?>
                                    </button>
                                </form>
                                
                                <div>
                                    <button class="btn btn-sm btn-edit me-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editAirportModal" 
                                        onclick="editAirport(<?= htmlspecialchars(json_encode($airport)) ?>)">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this airport?')" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $airport['id'] ?>">
                                        <button type="submit" name="delete_airport" class="btn btn-sm btn-delete">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="mt-3 text-muted small">
                                <i class="fas fa-clock me-1"></i>
                                Created: <?= date('M j, Y', strtotime($airport['created_at'])) ?>
                                <?php if ($airport['created_at'] != $airport['updated_at']): ?>
                                    <span class="ms-2">
                                        Updated: <?= date('M j, Y', strtotime($airport['updated_at'])) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add Airport Modal -->
    <div class="modal fade" id="addAirportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Airport</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Airport Name *</label>
                                <input type="text" class="form-control" name="airport_name" required placeholder="e.g., Indira Gandhi International Airport">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cities *</label>
                                <input type="text" class="form-control" name="airport_location" required placeholder="e.g., New Delhi">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Type</label>
                                <input type="text" class="form-control" name="vehicle_type" placeholder="e.g., Sedan, SUV, Mini">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Name</label>
                                <input type="text" class="form-control" name="vehicle_name" placeholder="e.g., Toyota Innova, Swift Dzire">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Passenger Capacity</label>
                                <input type="number" class="form-control" name="capacity" value="4" min="1" max="20" required>
                                <div class="form-text">Number of passengers the vehicle can accommodate</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle URL</label>
                                <input type="url" class="form-control" name="vehicle_url" placeholder="e.g., https://example.com/vehicle-image.jpg">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Vehicle Image</label>
                                <input type="file" class="form-control" name="vehicle_image" id="vehicle_image" accept="image/*">
                                <div class="form-text">Upload an image of the vehicle (JPG, PNG, GIF)</div>
                                
                                <div class="image-preview mt-3" id="imagePreview">
                                    <div class="image-placeholder">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p>Image Preview</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Base Rate (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="base_rate" placeholder="e.g., 500.00">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Discounted Rate (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="discounted_rate" placeholder="e.g., 450.00">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">AC Charges (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="ac_charges" placeholder="e.g., 100.00">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Inclusive Details</label>
                                <textarea class="form-control" name="inclusive_details" rows="3" placeholder="What's included in the fare"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exclusive Details</label>
                                <textarea class="form-control" name="exclusive_details" rows="3" placeholder="What's not included in the fare"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Terms & Conditions</label>
                                <textarea class="form-control" name="terms_conditions" rows="3" placeholder="Terms and conditions for booking"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                                    <label class="form-check-label" for="is_active">Cab Service Active</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="status" id="status" checked>
                                    <label class="form-check-label" for="status">Airport Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_airport" class="btn btn-custom text-white">Add Airport</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Airport Modal -->
    <div class="modal fade" id="editAirportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Airport</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Airport Name *</label>
                                <input type="text" class="form-control" name="airport_name" id="edit_airport_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"> Cities *</label>
                                <input type="text" class="form-control" name="airport_location" id="edit_airport_location" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Type</label>
                                <input type="text" class="form-control" name="vehicle_type" id="edit_vehicle_type" placeholder="e.g., Sedan, SUV, Mini">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Name</label>
                                <input type="text" class="form-control" name="vehicle_name" id="edit_vehicle_name" placeholder="e.g., Toyota Innova, Swift Dzire">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Passenger Capacity</label>
                                <input type="number" class="form-control" name="capacity" id="edit_capacity" min="1" max="20" required>
                                <div class="form-text">Number of passengers the vehicle can accommodate</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle URL</label>
                                <input type="url" class="form-control" name="vehicle_url" id="edit_vehicle_url" placeholder="e.g., https://example.com/vehicle-image.jpg">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Vehicle Image</label>
                                <input type="file" class="form-control" name="vehicle_image" id="edit_vehicle_image" accept="image/*">
                                <div class="form-text">Upload an image of the vehicle (JPG, PNG, GIF)</div>
                                
                                <div class="image-preview mt-3" id="editImagePreview">
                                    <div class="image-placeholder">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p>Image Preview</p>
                                    </div>
                                </div>
                                
                                <div id="currentImageContainer" class="mt-3">
                                    <small class="text-muted">Current Image:</small>
                                    <div id="currentImage" class="mt-2"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Base Rate (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="base_rate" id="edit_base_rate" placeholder="e.g., 500.00">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Discounted Rate (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="discounted_rate" id="edit_discounted_rate" placeholder="e.g., 450.00">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">AC Charges (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="ac_charges" id="edit_ac_charges" placeholder="e.g., 100.00">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Inclusive Details</label>
                                <textarea class="form-control" name="inclusive_details" id="edit_inclusive_details" rows="3" placeholder="What's included in the fare"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exclusive Details</label>
                                <textarea class="form-control" name="exclusive_details" id="edit_exclusive_details" rows="3" placeholder="What's not included in the fare"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Terms & Conditions</label>
                                <textarea class="form-control" name="terms_conditions" id="edit_terms_conditions" rows="3" placeholder="Terms and conditions for booking"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active">
                                    <label class="form-check-label" for="edit_is_active">Cab Service Active</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="status" id="edit_status">
                                    <label class="form-check-label" for="edit_status">Airport Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update_airport" class="btn btn-custom text-white">Update Airport</button>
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
        function editAirport(airport) {
            document.getElementById('edit_id').value = airport.id;
            document.getElementById('edit_airport_name').value = airport.airport_name || "";
            document.getElementById('edit_airport_location').value = airport.airport_location || "";
            document.getElementById('edit_vehicle_type').value = airport.vehicle_type || "";
            document.getElementById('edit_vehicle_name').value = airport.vehicle_name || "";
            document.getElementById('edit_capacity').value = airport.capacity || 4;
            document.getElementById('edit_vehicle_url').value = airport.vehicle_url || "";
            document.getElementById('edit_base_rate').value = airport.base_rate || "";
            document.getElementById('edit_discounted_rate').value = airport.discounted_rate || "";
            document.getElementById('edit_ac_charges').value = airport.ac_charges || "";
            document.getElementById('edit_inclusive_details').value = airport.inclusive_details || "";
            document.getElementById('edit_exclusive_details').value = airport.exclusive_details || "";
            document.getElementById('edit_terms_conditions').value = airport.terms_conditions || "";
            document.getElementById('edit_is_active').checked = !!Number(airport.is_active);
            document.getElementById('edit_status').checked = !!Number(airport.status);
            
            // Show current image if exists
            const currentImageContainer = document.getElementById('currentImageContainer');
            const currentImage = document.getElementById('currentImage');
            
            if (airport.vehicle_image) {
                currentImage.innerHTML = `<img src="${airport.vehicle_image}" class="img-thumbnail" style="max-height: 150px;" alt="Current Vehicle Image">`;
                currentImageContainer.style.display = 'block';
            } else {
                currentImageContainer.style.display = 'none';
            }
        }
        
        // Image preview functionality
        document.getElementById('vehicle_image').addEventListener('change', function() {
            const file = this.files[0];
            const preview = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                
                reader.addEventListener('load', function() {
                    preview.innerHTML = `<img src="${this.result}" alt="Image Preview">`;
                });
                
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = `
                    <div class="image-placeholder">
                        <i class="fas fa-image fa-3x mb-2"></i>
                        <p>Image Preview</p>
                    </div>
                `;
            }
        });
        
        document.getElementById('edit_vehicle_image').addEventListener('change', function() {
            const file = this.files[0];
            const preview = document.getElementById('editImagePreview');
            
            if (file) {
                const reader = new FileReader();
                
                reader.addEventListener('load', function() {
                    preview.innerHTML = `<img src="${this.result}" alt="Image Preview">`;
                });
                
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = `
                    <div class="image-placeholder">
                        <i class="fas fa-image fa-3x mb-2"></i>
                        <p>Image Preview</p>
                    </div>
                `;
            }
        });
    </script>
</body>
</html>