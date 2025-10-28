<?php

// cabs.php
require_once 'db.php';

// Add local packages
$local_packages = [
    '4_hours_40_km' => '4 Hours – 40 KM',
    '8_hours_80_km' => '8 Hours – 80 KM', 
    '12_hours_120_km' => '12 Hours – 120 KM'
];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new cab
    
    if (isset($_POST['add_cab'])) {

        
        $cab_type = $_POST['cab_type'];
        $city_id = null;
        $route_id = null;
        $airport_id = null;
        
        // Set appropriate IDs based on cab type
        if ($cab_type == 'local') {
            $city_id = $_POST['city_id'];
        } else if ($cab_type == 'airport') {
            $airport_id = $_POST['airport_id'];
            // Get city_id from airport selection
            $airport_stmt = $conn->prepare("SELECT city_id FROM airports WHERE id = ?");
            $airport_stmt->bind_param("i", $airport_id);
            $airport_stmt->execute();
            $airport_result = $airport_stmt->get_result();
            if ($airport_row = $airport_result->fetch_assoc()) {
                $city_id = $airport_row['city_id'];
            }
        } else {
            $route_id = $_POST['route_id'];
        }
        
        $vehicle_type = $_POST['vehicle_type'];
        $vehicle_name = $_POST['vehicle_name'];
           $capacity = $_POST['capacity']; // Added capacity field
        $base_rate = $_POST['base_rate'];
        $discounted_rate = $_POST['discounted_rate'];
        $ac_charges = $_POST['ac_charges'];
        $inclusive_details = $_POST['inclusive_details'];
        $exclusive_details = $_POST['exclusive_details'];
        $terms_conditions = $_POST['terms_conditions'];
        $is_active = isset($_POST['is_active']) ? 1 : 0;
      $package = $_POST['package'];;

        // Handle image upload
        $vehicle_url = '';
        if (!empty($_POST['vehicle_url'])) {
            // Use URL if provided
            $vehicle_url = $_POST['vehicle_url'];
        } elseif (isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] == UPLOAD_ERR_OK) {
            // Handle file upload
            $upload_dir = 'images/vehicles/';
            $file_name = time() . '_' . basename($_FILES['vehicle_image']['name']);
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['vehicle_image']['tmp_name'], $target_path)) {
                $vehicle_url = $target_path;
            } else {
                $error = "Error uploading image file.";
            }
        }

        // Validation for required fields based on cab type
        if ($cab_type == 'local' && empty($city_id)) {
            $error = "Please select a city for a local cab.";
        } else if ($cab_type == 'airport' && empty($airport_id)) {
            $error = "Please select an airport for an airport cab.";
        } else if (($cab_type == 'oneway' || $cab_type == 'roundtrip') && empty($route_id)) {
            $error = "Please select a route for this cab type.";
        } else {
           // Update the SQL to include package - FIXED parameter order
            $stmt = $conn->prepare("INSERT INTO cabs (cab_type, city_id, route_id, vehicle_type, capacity, vehicle_name, vehicle_url, base_rate, discounted_rate, ac_charges, inclusive_details, exclusive_details, terms_conditions, is_active, package) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("siisisssddsssss", $cab_type, $city_id, $route_id, $vehicle_type, $capacity, $vehicle_name, $vehicle_url, $base_rate, $discounted_rate, $ac_charges, $inclusive_details, $exclusive_details, $terms_conditions, $is_active, $package);
            
            if ($stmt->execute()) {
                header("Location: cabs.php?success=1&tab=" . $cab_type);
                exit();
            } else {
                $error = "Error adding cab: " . $conn->error;
            }
        }
    }
    
    // Update cab status (active/inactive)
    if (isset($_POST['update_status'])) {
        $id = $_POST['id'];
        $is_active = $_POST['is_active'];
        $cab_type = $_POST['cab_type'];

        $stmt = $conn->prepare("UPDATE cabs SET is_active = ? WHERE id = ?");
        $stmt->bind_param("ii", $is_active, $id);
        
        if ($stmt->execute()) {
            header("Location: cabs.php?updated=1&tab=" . $cab_type);
            exit();
        } else {
            $error = "Error updating cab status: " . $conn->error;
        }
    }
    
    // Edit cab
    if (isset($_POST['edit_cab'])) {
        $id = $_POST['id'];
        $cab_type = $_POST['cab_type'];
        $city_id = ($cab_type == 'local') ? $_POST['city_id'] : null;
        $route_id = ($cab_type != 'local') ? $_POST['route_id'] : null;
        $vehicle_type = $_POST['vehicle_type'];
           $capacity = $_POST['capacity']; // Added capacity field
        $vehicle_name = $_POST['vehicle_name'];
        $base_rate = $_POST['base_rate'];
        $discounted_rate = $_POST['discounted_rate'];
        $ac_charges = $_POST['ac_charges'];
        $inclusive_details = $_POST['inclusive_details'];
        $exclusive_details = $_POST['exclusive_details'];
        $terms_conditions = $_POST['terms_conditions'];
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $package = ($cab_type == 'local') ? $_POST['package'] : null;

        // Handle image upload for edit
        $vehicle_url = $_POST['current_vehicle_url'];
        
        if (!empty($_POST['vehicle_url'])) {
            // Use new URL if provided
            $vehicle_url = $_POST['vehicle_url'];
        } elseif (isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] == UPLOAD_ERR_OK) {
            // Handle file upload
            $upload_dir = 'images/vehicles/';
            $file_name = time() . '_' . basename($_FILES['vehicle_image']['name']);
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['vehicle_image']['tmp_name'], $target_path)) {
                $vehicle_url = $target_path;
            } else {
                $error = "Error uploading image file.";
            }
        }

        // Validation for required fields based on cab type
        if ($cab_type == 'local' && empty($city_id)) {
            $error = "Please select a city for a local cab.";
        } else if ($cab_type != 'local' && empty($route_id)) {
            $error = "Please select a route for this cab type.";
        } else {
               // Update binding to include package
            $stmt = $conn->prepare("UPDATE cabs SET cab_type=?, city_id=?, route_id=?, vehicle_type=?, capacity=?, vehicle_name=?, vehicle_url=?, base_rate=?, discounted_rate=?, ac_charges=?, inclusive_details=?, exclusive_details=?, terms_conditions=?, is_active=?, package=? WHERE id=?");
            $stmt->bind_param("siisisssddsssssi", $cab_type, $city_id, $route_id, $vehicle_type, $capacity, $vehicle_name, $vehicle_url, $base_rate, $discounted_rate, $ac_charges, $inclusive_details, $exclusive_details, $terms_conditions, $is_active, $package, $id);
            
            
            if ($stmt->execute()) {
                header("Location: cabs.php?updated=1&tab=" . $cab_type);
                exit();
            } else {
                $error = "Error updating cab: " . $conn->error;
            }
        }
    }
    
    // Delete cab
    if (isset($_POST['delete_cab'])) {
        $id = $_POST['id'];
        $cab_type = $_POST['cab_type'];
        
        $stmt = $conn->prepare("DELETE FROM cabs WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            header("Location: cabs.php?deleted=1&tab=" . $cab_type);
            exit();
        } else {
            $error = "Error deleting cab: " . $conn->error;
        }
    }
}

// Get all routes for dropdown with intermediate locations
// $routes = [];
// $result = $conn->query("
//     SELECT r.*, f.name as from_name, t.name as to_name,
//            (SELECT COUNT(*) FROM intermediate_locations WHERE route_id = r.id) as intermediate_count
//     FROM routes r 
//     JOIN locations f ON r.from_location_id = f.id 
//     JOIN locations t ON r.to_location_id = t.id 
//     ORDER BY f.name, t.name
// ");

$trip_type = isset($_GET['trip_type']) ? $_GET['trip_type'] : 'oneway'; 

$sql = "SELECT * FROM routes WHERE trip_type = '$trip_type' ORDER BY id DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $routes[] = $row;
}

// Get all cities for dropdown (Ensure you use 'city_id' here)
$cities = [];
$result = $conn->query("SELECT * FROM cities ORDER BY city_name");
while ($row = $result->fetch_assoc()) {
    $cities[] = $row;
}

// Get all airports for dropdown
$airport = [];
$result = $conn->query("
    SELECT a.*, c.city_name 
    FROM airport a 
    JOIN cities c ON a.city_id = c.city_id 
    ORDER BY a.airport_name
");
while ($row = $result->fetch_assoc()) {
    $airport[] = $row;
}


// Get cabs by type for separate sections
$cab_types = ['oneway', 'roundtrip', 'local', 'airport'];

$cabs_by_type = [];
foreach ($cab_types as $type) {
    $cabs_by_type[$type] = [];
    
    $query = "
        SELECT c.*, f.name as from_name, t.name as to_name, ci.city_name,
               r.base_intermediate_charge, r.extra_day_charge,
               (SELECT COUNT(*) FROM intermediate_locations WHERE route_id = r.id) as intermediate_count
        FROM cabs c 
        LEFT JOIN routes r ON c.route_id = r.id 
        LEFT JOIN locations f ON r.from_location_id = f.id 
        LEFT JOIN locations t ON r.to_location_id = t.id 
        LEFT JOIN cities ci ON c.city_id = ci.city_id
        WHERE c.cab_type = '$type'
        ORDER BY c.is_active DESC, c.vehicle_type
    ";
    
    $result = $conn->query($query);
    
    while ($row = $result->fetch_assoc()) {
        $cabs_by_type[$type][] = $row;
    }
}

// Vehicle types for dropdown
$vehicle_types = ['Sedan', 'Hatchback', 'SUV', 'Luxury', 'Mini Bus', 'Tempo Traveller'];

// Default vehicle images mapping
$default_vehicle_images = [
    'Sedan' => 'images/vehicles/sedan.jpg',
    'Hatchback' => 'images/vehicles/hatchback.jpg',
    'SUV' => 'images/vehicles/suv.jpg',
    'Luxury' => 'images/vehicles/luxury.jpg',
    'Mini Bus' => 'images/vehicles/minibus.jpg',
    'Tempo Traveller' => 'images/vehicles/tempotraveller.jpg'
];

// Create directories if they don't exist
if (!file_exists('images/vehicles')) {
    mkdir('images/vehicles', 0777, true);
}

// Get active tab from URL or default to oneway
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'oneway';
if (!in_array($active_tab, $cab_types)) {
    $active_tab = 'oneway';
}

// Get cab details for editing
$edit_cab = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $result = $conn->query("
        SELECT c.*, ci.city_name, f.name as from_name, t.name as to_name
        FROM cabs c 
        LEFT JOIN cities ci ON c.city_id = ci.city_id
        LEFT JOIN routes r ON c.route_id = r.id 
        LEFT JOIN locations f ON r.from_location_id = f.id 
        LEFT JOIN locations t ON r.to_location_id = t.id 
        WHERE c.id = $edit_id
    ");
    $edit_cab = $result->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Cab - Cab Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing CSS styles */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-brand {
            font-weight: 800;
        }
        
        .btn-custom {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            transition: all 0.3s;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            border: none;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .vehicle-image-container {
            height: 180px;
            overflow: hidden;
            position: relative;
        }
        
        .vehicle-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .card:hover .vehicle-image {
            transform: scale(1.05);
        }
        
        .cab-header {
            background: linear-gradient(to right, #4e73df, #224abe);
            color: white;
            padding: 15px;
            position: relative;
        }
        
        .vehicle-type-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .city-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .active-cab {
            border-left: 4px solid #1cc88a;
        }
        
        .inactive-cab {
            border-left: 4px solid #e74a3b;
            opacity: 0.85;
        }
        
        .price-highlight {
            font-size: 1.2rem;
            font-weight: 700;
        }
        
        .terms-toggle {
            cursor: pointer;
            font-weight: 500;
        }
        
        .terms-content {
            display: none;
            margin-top: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        
        /* Tab styling */
        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            font-weight: 500;
            padding: 12px 20px;
        }
        
        .nav-tabs .nav-link.active {
            color: #4e73df;
            border-bottom-color: #4e73df;
            background: transparent;
        }
        
        .nav-tabs .nav-link:hover {
            border-bottom-color: #dee2e6;
        }
        
        .tab-pane {
            padding: 20px 0;
        }
        
        .cab-type-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .cab-type-oneway {
            background-color: #4e73df;
            color: white;
        }
        
        .cab-type-roundtrip {
            background-color: #1cc88a;
            color: white;
        }
        
        .cab-type-local {
            background-color: #f6c23e;
            color: black;
        }
        
        .cab-type-airport {
            background-color: #e74a3b;
            color: white;
        }
        
        /* Floating Add Button */
        .floating-add-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .floating-add-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
            color: white;
        }
        
        /* Sidebar styling */
        .sidebar {
            min-height: calc(100vh - 73px);
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
            padding: 20px 0;
        }
        
        .sidebar .nav-link {
            color: #495057;
            padding: 12px 20px;
            border-radius: 0;
            transition: all 0.2s;
        }
        
        .sidebar .nav-link:hover {
            background-color: #e9ecef;
            color: #4e73df;
        }
        
        .sidebar .nav-link.active {
            background-color: #4e73df;
            color: white;
            border-left: 4px solid #224abe;
        }
        
        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
        }
        
        /* Content area */
        .content-area {
            padding: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .action-buttons form {
            display: inline;
        }
        
        /* Package badge styling */
        .package-badge {
            background-color: #6f42c1;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-top: 5px;
            display: inline-block;
        }
        
        /* Image preview styling */
        .image-preview-container {
            margin-top: 10px;
            text-align: center;
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        
        .upload-note {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 5px;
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
                        <a class="nav-link" href="routes.php">Routes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="cabs.php">Cabs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cities.php">Cities</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar d-none d-md-block">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= $active_tab == 'oneway' ? 'active' : '' ?>" href="cabs.php?tab=oneway">
                            <i class="fas fa-arrow-right"></i> One Way Cabs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_tab == 'roundtrip' ? 'active' : '' ?>" href="cabs.php?tab=roundtrip">
                            <i class="fas fa-exchange-alt"></i> Round Trip Cabs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_tab == 'local' ? 'active' : '' ?>" href="cabs.php?tab=local">
                            <i class="fas fa-map-marked-alt"></i> Local Cabs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_tab == 'airport' ? 'active' : '' ?>" href="airport.php?tab=airport">
                            <i class="fas fa-plane"></i> Airport Cabs
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#addCabModal">
                            <i class="fas fa-plus-circle"></i> Add New Cab
                        </a>
                    </li>
                   
                </ul>
            </div>
            
            <div class="col-md-10 content-area">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Cab added successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['updated'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Cab updated successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Cab deleted successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h2 class="fw-bold"><i class="fas fa-car me-2"></i> Cab Fleet Management</h2>
                        <p class="text-muted">Manage your cab fleet by service type</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-custom text-white" data-bs-toggle="modal" data-bs-target="#addCabModal">
                            <i class="fas fa-plus me-2"></i>Add New Cab
                        </button>
                    </div>
                </div>

                <ul class="nav nav-tabs mb-4 d-md-none" id="cabTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= $active_tab == 'oneway' ? 'active' : '' ?>" id="oneway-tab" data-bs-toggle="tab" data-bs-target="#oneway" type="button" role="tab">
                            <i class="fas fa-arrow-right me-1"></i> One Way
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= $active_tab == 'roundtrip' ? 'active' : '' ?>" id="roundtrip-tab" data-bs-toggle="tab" data-bs-target="#roundtrip" type="button" role="tab">
                            <i class="fas fa-exchange-alt me-1"></i> Round Trip
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= $active_tab == 'local' ? 'active' : '' ?>" id="local-tab" data-bs-toggle="tab" data-bs-target="#local" type="button" role="tab">
                            <i class="fas fa-map-marked-alt me-1"></i> Local
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= $active_tab == 'airport' ? 'active' : '' ?>" id="airport-tab" data-bs-toggle="tab" data-bs-target="#airport" type="button" role="tab">
                            <i class="fas fa-plane me-1"></i> Airport
                        </button>
                    </li>
                </ul>

             <div class="tab-content" id="cabTabsContent">
    <?php foreach ($cab_types as $type): ?>
    <div class="tab-pane fade <?= $active_tab == $type ? 'show active' : '' ?>" id="<?= $type ?>" role="tabpanel">
        <div class="row g-4">
            <?php if (!empty($cabs_by_type[$type])): ?>
                <?php foreach ($cabs_by_type[$type] as $cab): 
                    // Use default image based on vehicle type
                    $vehicle_type_key = $cab['vehicle_type'] ?? '';
                    $vehicle_image = $cab['vehicle_url'] ?? '';
                    
                    // Fix the image path logic
                    if (empty($vehicle_image)) {
                        $vehicle_image = $default_vehicle_images[$vehicle_type_key] ?? 'images/vehicles/default.jpg';
                    }
                    
                    // Ensure the image path is correct
                    if (!file_exists($vehicle_image) && isset($default_vehicle_images[$vehicle_type_key])) {
                        $vehicle_image = $default_vehicle_images[$vehicle_type_key];
                    }
                    
                    // If still not found, use a default
                    if (!file_exists($vehicle_image)) {
                        $vehicle_image = 'images/vehicles/default.jpg';
                    }
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 <?= $cab['is_active'] ? 'active-cab' : 'inactive-cab' ?>">
                        <div class="position-relative">
                            <div class="vehicle-image-container">
                                <img src="<?= htmlspecialchars($vehicle_image) ?>" class="vehicle-image" alt="<?= htmlspecialchars($cab['vehicle_name']) ?>">
                            </div>
                            <span class="city-badge">
                                <?php if ($type == 'local'): ?>
                                    <i class="fas fa-city me-1"></i><?= htmlspecialchars($cab['city_name'] ?? 'N/A') ?>
                                <?php elseif ($type == 'airport'): ?>
                                    <i class="fas fa-plane-departure me-1"></i><?= htmlspecialchars($cab['airport_name'] ?? 'N/A') ?>
                                <?php else: ?>
                                    <i class="fas fa-route me-1"></i><?= htmlspecialchars($cab['from_name'] ?? 'N/A') ?> - <?= htmlspecialchars($cab['to_name'] ?? 'N/A') ?>
                                <?php endif; ?>
                            </span>
                            <span class="cab-type-badge cab-type-<?= $type ?>">
                                <?= ucfirst($type) ?>
                            </span>
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                <?= htmlspecialchars($cab['vehicle_name']) ?>
                                <span class="badge bg-<?= $cab['is_active'] ? 'success' : 'danger' ?> ms-2">
                                    <?= $cab['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </h5>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Vehicle Type:</span>
                                <span class="fw-bold"><?= htmlspecialchars($cab['vehicle_type']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Capacity:</span>
                                <span class="fw-bold"><?= htmlspecialchars($cab['capacity']) ?></span>
                            </div>
                            <?php if ($type == 'local' && !empty($cab['package'])): 
                                $package_display = [
                                    '4_hours_40_km' => '4 Hours – 40 KM',
                                    '8_hours_80_km' => '8 Hours – 80 KM', 
                                    '12_hours_120_km' => '12 Hours – 120 KM'
                                ];
                            ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Package:</span>
                                <span class="fw-bold"><?= $package_display[$cab['package']] ?? 'Custom Package' ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Base Rate:</span>
                                <span class="price-highlight text-success">₹<?= number_format($cab['base_rate']) ?></span>
                            </div>
                            
                            <?php if ($cab['discounted_rate'] && $cab['discounted_rate'] < $cab['base_rate']): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Discounted Rate:</span>
                                <span class="price-highlight text-danger">₹<?= number_format($cab['discounted_rate']) ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($cab['ac_charges']): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">AC Charges:</span>
                                <span class="fw-bold">₹<?= number_format($cab['ac_charges']) ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($cab['inclusive_details'])): ?>
                            <div class="mb-2">
                                <span class="text-muted">Includes:</span>
                                <p class="mb-0 small"><?= nl2br(htmlspecialchars($cab['inclusive_details'])) ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <div class="terms-toggle text-primary mb-2" onclick="toggleTerms(this)">
                                <i class="fas fa-chevron-down me-1"></i> Terms & Conditions
                            </div>
                            <div class="terms-content">
                                <?= nl2br(htmlspecialchars($cab['terms_conditions'])) ?>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-white">
                            <div class="action-buttons">
                                <a href="?edit=<?= $cab['id'] ?>&tab=<?= $type ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="id" value="<?= $cab['id'] ?>">
                                    <input type="hidden" name="cab_type" value="<?= $type ?>">
                                    <input type="hidden" name="is_active" value="<?= $cab['is_active'] ? 0 : 1 ?>">
                                    <button type="submit" name="update_status" class="btn btn-sm <?= $cab['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                                        <?= $cab['is_active'] ? '<i class="fas fa-eye-slash"></i> Deactivate' : '<i class="fas fa-eye"></i> Activate' ?>
                                    </button>
                                </form>
                                
                                <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this cab?');">
                                    <input type="hidden" name="id" value="<?= $cab['id'] ?>">
                                    <input type="hidden" name="cab_type" value="<?= $type ?>">
                                    <button type="submit" name="delete_cab" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-car fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No <?= ucfirst($type) ?> Cabs Found</h4>
                    <p class="text-muted">Click the "Add New Cab" button to add your first <?= $type ?> cab.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

                  <!-- Add New Cab Modal -->
                <div class="modal fade" id="addCabModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add New Cab</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Cab Type</label>
                                        <select class="form-select" id="add_cab_type" name="cab_type" required onchange="updateAddFormFields()">
                                            <option value="oneway">One Way</option>
                                            <option value="roundtrip">Round Trip</option>
                                            <option value="local">Local</option>
                                            <option value="airport">Airport</option>
                                        </select>
                                    </div>

                                    <!-- One Way / Round Trip Fields -->
                                    <div class="mb-3 route-fields">
                                        <label class="form-label">Route</label>
                                        
                                        <!-- Add filter for trip type -->
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <select class="form-select" id="route_filter" onchange="filterRoutes()">
                                                    <option value="all">All Routes</option>
                                                    <option value="oneway">One Way Routes</option>
                                                    <option value="roundtrip">Round Trip Routes</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <select class="form-select" id="add_route_id" name="route_id">
                                            <option value="">Select Route</option>
                                            <?php 
                                            // Get all routes with their trip types
                                            $all_routes = $conn->query("
                                                SELECT r.*, f.name as from_name, t.name as to_name 
                                                FROM routes r
                                                JOIN locations f ON r.from_location_id = f.id
                                                JOIN locations t ON r.to_location_id = t.id
                                                ORDER BY f.name, t.name
                                            ");
                                            
                                            while ($route = $all_routes->fetch_assoc()): 
                                                $trip_type = isset($route['trip_type']) ? $route['trip_type'] : 'oneway';
                                            ?>
                                                <option value="<?= $route['id'] ?>" data-trip-type="<?= $trip_type ?>">
                                                    <?= htmlspecialchars($route['from_name']) ?> to <?= htmlspecialchars($route['to_name']) ?> 
                                                    (<?= ucfirst($trip_type) ?>)
                                                    <?php if (isset($route['intermediate_count']) && $route['intermediate_count'] > 0): ?>
                                                        - <?= $route['intermediate_count'] ?> stops
                                                    <?php endif; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Local Cab Fields -->
                                    <div class="mb-3 city-fields" style="display:none;">
                                        <label class="form-label">City</label>
                                        <select class="form-select" id="add_city_id" name="city_id">
                                            <option value="">Select City</option>
                                            <?php foreach ($cities as $city): ?>
                                                <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Airport Cab Fields -->
                                    <div class="mb-3 airport-fields" style="display:none;">
                                        <label class="form-label">Airport</label>
                                        <select class="form-select" id="add_airport_id" name="airport_id">
                                            <option value="">Select Airport</option>
                                            <?php foreach ($airport as $air): ?>
                                                <option value="<?= $air['airport_id'] ?>"><?= htmlspecialchars($air['airport_name']) ?> (<?= htmlspecialchars($air['city_name']) ?>)</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Package Fields for Local Cabs -->
                                    <div class="mb-3 package-fields" style="display:none;">
                                        <label class="form-label">Package</label>
                                        <select class="form-select" id="add_package" name="package">
                                            <option value="">Select Package</option>
                                            <?php foreach ($local_packages as $key => $value): ?>
                                                <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($value) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Vehicle Type</label>
                                        <select class="form-select" name="vehicle_type" required>
                                            <option value="">Select Vehicle Type</option>
                                            <?php foreach ($vehicle_types as $type): ?>
                                                <option value="<?= $type ?>"><?= $type ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Capacity (Number of Passengers)</label>
                                        <input type="number" class="form-control" name="capacity" min="1" max="20" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Vehicle Name</label>
                                        <input type="text" class="form-control" name="vehicle_name" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Vehicle Image URL</label>
                                        <input type="text" class="form-control" name="vehicle_url" placeholder="Enter image URL or leave empty for default">
                                        <div class="upload-note">OR upload an image file:</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Upload Vehicle Image</label>
                                        <input type="file" class="form-control" name="vehicle_image" accept="image/*">
                                        <div class="upload-note">Max file size: 2MB. Supported formats: JPG, PNG, GIF</div>
                                    </div>
                                    
                                    <div class="image-preview-container" id="add-image-preview" style="display: none;">
                                        <img src="" class="image-preview" id="add-preview-image">
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Base Rate (₹)</label>
                                                <input type="number" step="0.01" class="form-control" name="base_rate" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Discounted Rate (₹)</label>
                                                <input type="number" step="0.01" class="form-control" name="discounted_rate">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">AC Charges (₹)</label>
                                                <input type="number" step="0.01" class="form-control" name="ac_charges" value="0">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Inclusive Details</label>
                                        <textarea class="form-control" name="inclusive_details" rows="2" placeholder="What's included in the fare?"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Exclusive Details</label>
                                        <textarea class="form-control" name="exclusive_details" rows="2" placeholder="What's not included in the fare?"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Terms & Conditions</label>
                                        <textarea class="form-control" name="terms_conditions" rows="3" placeholder="Enter terms and conditions"></textarea>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="add_is_active" checked>
                                        <label class="form-check-label" for="add_is_active">Active</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="add_cab" class="btn btn-primary">Add Cab</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Cab Modal -->
                <?php if ($edit_cab): ?>
                <div class="modal fade show" id="editCabModal" tabindex="-1" aria-hidden="false" style="display: block; padding-right: 17px;">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Cab</h5>
                                <a href="cabs.php?tab=<?= $edit_cab['cab_type'] ?>" class="btn-close"></a>
                            </div>
                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= $edit_cab['id'] ?>">
                                <input type="hidden" name="current_vehicle_url" value="<?= $edit_cab['vehicle_url'] ?>">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Cab Type</label>
                                        <select class="form-select" id="edit_cab_type" name="cab_type" required onchange="updateEditFormFields()">
                                            <option value="oneway" <?= $edit_cab['cab_type'] == 'oneway' ? 'selected' : '' ?>>One Way</option>
                                            <option value="roundtrip" <?= $edit_cab['cab_type'] == 'roundtrip' ? 'selected' : '' ?>>Round Trip</option>
                                            <option value="local" <?= $edit_cab['cab_type'] == 'local' ? 'selected' : '' ?>>Local</option>
                                            <option value="airport" <?= $edit_cab['cab_type'] == 'airport' ? 'selected' : '' ?>>Airport</option>
                                        </select>
                                    </div>
                                    
                                    <div id="edit-cab-fields">
                                        <!-- One Way / Round Trip Fields -->
                                        <div class="mb-3 route-fields" style="<?= ($edit_cab['cab_type'] == 'oneway' || $edit_cab['cab_type'] == 'roundtrip') ? '' : 'display:none;' ?>">
                                            <label class="form-label">Route</label>
                                            
                                            <!-- Add filter for trip type -->
                                            <div class="row mb-2">
                                                <div class="col-md-6">
                                                    <select class="form-select" id="edit_route_filter" onchange="filterEditRoutes()">
                                                        <option value="all">All Routes</option>
                                                        <option value="oneway">One Way Routes</option>
                                                        <option value="roundtrip">Round Trip Routes</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <select class="form-select" id="edit_route_id" name="route_id">
                                                <option value="">Select Route</option>
                                                <?php 
                                                // Get all routes with their trip types
                                                $all_routes = $conn->query("
                                                    SELECT r.*, f.name as from_name, t.name as to_name 
                                                    FROM routes r
                                                    JOIN locations f ON r.from_location_id = f.id
                                                    JOIN locations t ON r.to_location_id = t.id
                                                    ORDER BY f.name, t.name
                                                ");
                                                
                                                while ($route = $all_routes->fetch_assoc()): 
                                                    $trip_type = isset($route['trip_type']) ? $route['trip_type'] : 'oneway';
                                                ?>
                                                    <option value="<?= $route['id'] ?>" data-trip-type="<?= $trip_type ?>" <?= $edit_cab['route_id'] == $route['id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($route['from_name']) ?> to <?= htmlspecialchars($route['to_name']) ?> 
                                                        (<?= ucfirst($trip_type) ?>)
                                                        <?php if (isset($route['intermediate_count']) && $route['intermediate_count'] > 0): ?>
                                                            - <?= $route['intermediate_count'] ?> stops
                                                        <?php endif; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        
                                        <!-- Local Cab Fields -->
                                        <div class="mb-3 city-fields" style="<?= $edit_cab['cab_type'] == 'local' ? '' : 'display:none;' ?>">
                                            <label class="form-label">City</label>
                                            <select class="form-select" id="edit_city_id" name="city_id">
                                                <option value="">Select City</option>
                                                <?php foreach ($cities as $city): ?>
                                                    <option value="<?= $city['city_id'] ?>" <?= $edit_cab['city_id'] == $city['city_id'] ? 'selected' : '' ?>><?= htmlspecialchars($city['city_name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <!-- Airport Cab Fields -->
                                        <div class="mb-3 airport-fields" style="<?= $edit_cab['cab_type'] == 'airport' ? '' : 'display:none;' ?>">
                                            <label class="form-label">Airport</label>
                                            <select class="form-select" id="edit_airport_id" name="airport_id">
                                                <option value="">Select Airport</option>
                                                <?php foreach ($airport as $air): ?>
                                                    <option value="<?= $air['airport_id'] ?>" <?= $edit_cab['airport_id'] == $air['airport_id'] ? 'selected' : '' ?>><?= htmlspecialchars($air['airport_name']) ?> (<?= htmlspecialchars($air['city_name']) ?>)</option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <!-- Package Fields for Local Cabs -->
                                        <div class="mb-3 package-fields" style="<?= $edit_cab['cab_type'] == 'local' ? '' : 'display:none;' ?>">
                                            <label class="form-label">Package</label>
                                            <select class="form-select" id="edit_package" name="package">
                                                <option value="">Select Package</option>
                                                <?php foreach ($local_packages as $key => $value): ?>
                                                    <option value="<?= htmlspecialchars($key) ?>" <?= $edit_cab['package'] == $key ? 'selected' : '' ?>><?= htmlspecialchars($value) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Vehicle Type</label>
                                        <select class="form-select" name="vehicle_type" required>
                                            <option value="">Select Vehicle Type</option>
                                            <?php foreach ($vehicle_types as $type): ?>
                                                <option value="<?= $type ?>" <?= $edit_cab['vehicle_type'] == $type ? 'selected' : '' ?>><?= $type ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Capacity (Number of Passengers)</label>
                                        <input type="number" class="form-control" name="capacity" min="1" max="20" value="<?= isset($edit_cab) ? $edit_cab['capacity'] : '' ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Vehicle Name</label>
                                        <input type="text" class="form-control" name="vehicle_name" value="<?= htmlspecialchars($edit_cab['vehicle_name']) ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Vehicle Image URL</label>
                                        <input type="text" class="form-control" name="vehicle_url" value="<?= htmlspecialchars($edit_cab['vehicle_url']) ?>" placeholder="Enter image URL or leave empty for default">
                                        <div class="upload-note">OR upload a new image file:</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Upload New Vehicle Image</label>
                                        <input type="file" class="form-control" name="vehicle_image" accept="image/*">
                                        <div class="upload-note">Max file size: 2MB. Supported formats: JPG, PNG, GIF</div>
                                    </div>
                                    
                                    <div class="image-preview-container" id="edit-image-preview" style="<?= !empty($edit_cab['vehicle_url']) ? '' : 'display: none;' ?>">
                                        <p class="upload-note">Current Image:</p>
                                        <img src="<?= htmlspecialchars($edit_cab['vehicle_url']) ?>" class="image-preview" id="edit-preview-image">
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Base Rate (₹)</label>
                                                <input type="number" step="0.01" class="form-control" name="base_rate" value="<?= $edit_cab['base_rate'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Discounted Rate (₹)</label>
                                                <input type="number" step="0.01" class="form-control" name="discounted_rate" value="<?= $edit_cab['discounted_rate'] ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">AC Charges (₹)</label>
                                                <input type="number" step="0.01" class="form-control" name="ac_charges" value="<?= $edit_cab['ac_charges'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Inclusive Details</label>
                                        <textarea class="form-control" name="inclusive_details" rows="2"><?= htmlspecialchars($edit_cab['inclusive_details']) ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Exclusive Details</label>
                                        <textarea class="form-control" name="exclusive_details" rows="2"><?= htmlspecialchars($edit_cab['exclusive_details']) ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Terms & Conditions</label>
                                        <textarea class="form-control" name="terms_conditions" rows="3"><?= htmlspecialchars($edit_cab['terms_conditions']) ?></textarea>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" <?= $edit_cab['is_active'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="edit_is_active">Active</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="cabs.php?tab=<?= $edit_cab['cab_type'] ?>" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" name="edit_cab" class="btn btn-primary">Update Cab</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-backdrop fade show"></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <a href="#" class="floating-add-btn" data-bs-toggle="modal" data-bs-target="#addCabModal">
        <i class="fas fa-plus"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to toggle terms and conditions display
        function toggleTerms(element) {
            const termsContent = element.nextElementSibling;
            const icon = element.querySelector('i');
            
            if (termsContent.style.display === 'block') {
                termsContent.style.display = 'none';
                icon.className = 'fas fa-chevron-down me-1';
            } else {
                termsContent.style.display = 'block';
                icon.className = 'fas fa-chevron-up me-1';
            }
        }
        
        // Function to update form fields based on cab type for Add form
        function updateAddFormFields() {
            const cabTypeSelect = document.getElementById('add_cab_type');
            const routeFields = document.querySelector('#addCabModal .route-fields');
            const cityFields = document.querySelector('#addCabModal .city-fields');
            const airportFields = document.querySelector('#addCabModal .airport-fields');
            const packageFields = document.querySelector('#addCabModal .package-fields');
            
            const selectedType = cabTypeSelect.value;
            
            if (selectedType === 'local') {
                routeFields.style.display = 'none';
                cityFields.style.display = 'block';
                airportFields.style.display = 'none';
                packageFields.style.display = 'block';
            } else if (selectedType === 'airport') {
                routeFields.style.display = 'none';
                cityFields.style.display = 'none';
                airportFields.style.display = 'block';
                packageFields.style.display = 'none';
            } else {
                routeFields.style.display = 'block';
                cityFields.style.display = 'none';
                airportFields.style.display = 'none';
                packageFields.style.display = 'none';
            }
        }
        
        // Function to update form fields based on cab type for Edit form
        function updateEditFormFields() {
            const cabTypeSelect = document.getElementById('edit_cab_type');
            const routeFields = document.querySelector('#editCabModal .route-fields');
            const cityFields = document.querySelector('#editCabModal .city-fields');
            const airportFields = document.querySelector('#editCabModal .airport-fields');
            const packageFields = document.querySelector('#editCabModal .package-fields');
            
            const selectedType = cabTypeSelect.value;
            
            if (selectedType === 'local') {
                routeFields.style.display = 'none';
                cityFields.style.display = 'block';
                airportFields.style.display = 'none';
                packageFields.style.display = 'block';
            } else if (selectedType === 'airport') {
                routeFields.style.display = 'none';
                cityFields.style.display = 'none';
                airportFields.style.display = 'block';
                packageFields.style.display = 'none';
            } else {
                routeFields.style.display = 'block';
                cityFields.style.display = 'none';
                airportFields.style.display = 'none';
                packageFields.style.display = 'none';
            }
        }
        
        // Function to filter routes based on trip type
        function filterRoutes() {
            const filterValue = document.getElementById('route_filter').value;
            const routeSelect = document.getElementById('add_route_id');
            const options = routeSelect.querySelectorAll('option');
            
            options.forEach(option => {
                if (option.value === '') {
                    // Always show the "Select Route" option
                    option.style.display = '';
                    return;
                }
                
                const tripType = option.getAttribute('data-trip-type');
                
                if (filterValue === 'all' || tripType === filterValue) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        }

        // Function to filter routes in edit modal
        function filterEditRoutes() {
            const filterValue = document.getElementById('edit_route_filter').value;
            const routeSelect = document.getElementById('edit_route_id');
            const options = routeSelect.querySelectorAll('option');
            
            options.forEach(option => {
                if (option.value === '') {
                    // Always show the "Select Route" option
                    option.style.display = '';
                    return;
                }
                
                const tripType = option.getAttribute('data-trip-type');
                
                if (filterValue === 'all' || tripType === filterValue) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        }  
        
        // Image preview functionality
        function setupImagePreview(inputId, previewId, containerId) {
            const input = document.querySelector(`input[name="${inputId}"]`);
            const preview = document.getElementById(previewId);
            const container = document.getElementById(containerId);
            
            if (input) {
                input.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            container.style.display = 'block';
                        }
                        reader.readAsDataURL(file);
                    } else {
                        container.style.display = 'none';
                    }
                });
            }
        }
        
        // Initialize form fields for add and edit modals
        document.addEventListener('DOMContentLoaded', function() {
            // Set up image preview for add form
            setupImagePreview('vehicle_image', 'add-preview-image', 'add-image-preview');
            
            // Set up image preview for edit form
            setupImagePreview('vehicle_image', 'edit-preview-image', 'edit-image-preview');
            
            // Show edit modal if editing
            <?php if ($edit_cab): ?>
                const editModal = new bootstrap.Modal(document.getElementById('editCabModal'));
                editModal.show();
            <?php endif; ?>
        });
    </script>
</body>
</html>