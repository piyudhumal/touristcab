<?php
include 'db.php';

// Get parameters for both intercity and local cabs
$fromLocationId = isset($_GET['from_id']) ? (int)$_GET['from_id'] : 0;
$toLocationId = isset($_GET['to_id']) ? (int)$_GET['to_id'] : 0;
$city_id = isset($_GET['city_id']) ? (int)$_GET['city_id'] : 0;
$booking_type = $_GET['booking_type'] ?? 'oneway';
$pickup_date = $_GET['pickupDate'] ?? '';
$pickup_time = $_GET['pickupTime'] ?? '';
$returnDate = $_GET['returnDate'] ?? '';

// Determine if this is a local cab request
$is_local = ($city_id > 0);

// For local cabs
if ($is_local) {
    // Fetch city name
    $city_name = '';
    if ($city_id > 0) {
        $stmt = $conn->prepare("SELECT city_name FROM cities WHERE city_id = ?");
        $stmt->bind_param("i", $city_id);
        $stmt->execute();
        $stmt->bind_result($city_name);
        $stmt->fetch();
        $stmt->close();
    }
    
     // Set default location names for display
    $locations = [
        'from_location' => $city_name,
        'to_location' => 'Local Area'
    ];

    // Get selected package from URL
    $selected_package = isset($_GET['package']) ? $_GET['package'] : '4 Hours / 40 KM';
    
    // Define available packages
    $packages = ["4 Hours / 40 KM", "8 Hours / 80 KM", "12 Hours / 120 KM"];
    
    // Map frontend package names to backend values
    $package_mapping = [
        '4 Hours / 40 KM' => '4_hours_40_km',
        '8 Hours / 80 KM' => '8_hours_80_km',
        '12 Hours / 120 KM' => '12_hours_120_km'
    ];
    
    $backend_package = $package_mapping[$selected_package] ?? '4_hours_40_km';
    
    // Fetch local cabs for the selected package
    $cabsQuery = $conn->prepare("
        SELECT id, vehicle_name, vehicle_type, capacity, base_rate, discounted_rate, 
               vehicle_url, ac_charges, package,
               inclusive_details, exclusive_details, terms_conditions
        FROM cabs 
        WHERE city_id = ? AND package = ? AND is_active = 1
        ORDER BY base_rate ASC
    ");
    
    if ($cabsQuery) {
        $cabsQuery->bind_param("is", $city_id, $backend_package);
        $cabsQuery->execute();
        $cabs = $cabsQuery->get_result();
    } else {
        // Handle query error
        error_log("Error in cabs query: " . $conn->error);
        $cabs = false;
    }
    
    $distance = '';
    $duration = '';
    $stops = [];
    $totalIntermediateCharge = 0;
    $extraDaysCharge = 0;
}

   
// For intercity cabs
else {
    // ... (rest of your intercity cab code remains the same)
    // Validate location IDs
    if ($fromLocationId <= 0 || $toLocationId <= 0) {
        header("Location: index.php");
        exit();
    }

    // Get location names
    $locationQuery = $conn->prepare("
        SELECT
            (SELECT name FROM locations WHERE id = ?) as from_location,
            (SELECT name FROM locations WHERE id = ?) as to_location
    ");
    $locationQuery->bind_param("ii", $fromLocationId, $toLocationId);
    $locationQuery->execute();
    $locationResult = $locationQuery->get_result();
    $locations = $locationResult->fetch_assoc();

    if (!$locations || !$locations['from_location'] || !$locations['to_location']) {
        die("Invalid locations selected");
    }

    // Get intermediate stops for the route
    $stops = [];
    $stopsQuery = $conn->prepare("
        SELECT l.id, l.name, il.stop_order
        FROM intermediate_locations il
        JOIN locations l ON il.location_id = l.id
        WHERE il.route_id IN (
            SELECT id FROM routes 
            WHERE from_location_id = ? AND to_location_id = ?
        )
        ORDER BY il.stop_order
    ");
    $stopsQuery->bind_param("ii", $fromLocationId, $toLocationId);
    $stopsQuery->execute();
    $stopsResult = $stopsQuery->get_result();

    while ($stop = $stopsResult->fetch_assoc()) {
        $stops[] = [
            'order' => $stop['stop_order'],
            'name' => $stop['name']
        ];
    }

    // Get route details for charges
    $routeQuery = $conn->prepare("
        SELECT base_intermediate_charge, extra_day_charge 
        FROM routes 
        WHERE from_location_id = ? AND to_location_id = ?
        LIMIT 1
    ");
    $routeQuery->bind_param("ii", $fromLocationId, $toLocationId);
    $routeQuery->execute();
    $routeResult = $routeQuery->get_result();
    $routeDetails = $routeResult->fetch_assoc();

    // Set default charges if not found
    $intermediateCharge = $routeDetails['base_intermediate_charge'] ?? 1000.00;
    $extraDayCharge = $routeDetails['extra_day_charge'] ?? 1500.00;

    // Calculate total intermediate charges
    $totalIntermediateCharge = count($stops) * $intermediateCharge;

    // Calculate extra day charges for round trips
    $extraDaysCharge = 0;
    if ($booking_type === 'roundtrip' && !empty($pickup_date)) {
        $returnDate = $_GET['returnDate'] ?? '';
        
        if (!empty($returnDate)) {
            $start = new DateTime($pickup_date);
            $end = new DateTime($returnDate);
            $tripDuration = $end->diff($start)->days;
            
            // For round trips: same day = 0 extra days, next day = 1 extra day, etc.
            if ($tripDuration > 0) {
                $extraDays = $tripDuration; // Each additional day beyond pickup day
                $extraDaysCharge = $extraDays * $extraDayCharge;
            }
        }
    }

    // Get cabs for the specified route
    $cabsQuery = $conn->prepare("
        SELECT c.*, r.distance, r.duration, c.terms_conditions
        FROM cabs c
        JOIN routes r ON c.route_id = r.id
        WHERE r.from_location_id = ? AND r.to_location_id = ? AND c.is_active = TRUE
        ORDER BY c.discounted_rate ASC
    ");
    $cabsQuery->bind_param("ii", $fromLocationId, $toLocationId);
    $cabsQuery->execute();
    $cabs = $cabsQuery->get_result();

    // Get distance and duration from first cab (if available)
    $distance = '';
    $duration = '';
    if ($cabs->num_rows > 0) {
        $firstCab = $cabs->fetch_assoc();
        $distance = $firstCab['distance'];
        $duration = $firstCab['duration'];
        $cabs->data_seek(0); // Reset result pointer
    }
}

// Default vehicle images mapping as a fallback
$default_vehicle_images = [
    'Sedan' => 'images/vehicles/sedan.jpg',
    'Hatchback' => 'images/vehicles/hatchback.jpg',
    'SUV' => 'images/vehicles/suv.jpg',
    'Luxury' => 'images/vehicles/luxury.jpg',
    'Mini Bus' => 'images/vehicles/minibus.jpg',
    'Tempo Traveller' => 'images/vehicles/tempotraveller.jpg'
];
//fetch
$city_id       = $_GET['city_id'] ?? 0;
$pickup_date   = $_GET['pickupDate'] ?? '';
$pickup_time   = $_GET['pickupTime'] ?? '';
$trip_type     = $_GET['triptype'] ?? ''; // Use 'triptype' instead of 'booking_type'

// Initialize locations
$from_location = '';
$to_location   = '';

// Fetch city name from DB - SAFE VERSION
if (!empty($city_id) && is_numeric($city_id)) {
    $city_id = intval($city_id);
    $stmt = $conn->prepare("SELECT name FROM locations WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $city_id);
        $stmt->execute();
        $stmt->bind_result($to_location);
        if ($stmt->fetch()) {
            // Successfully got city name
        }
        $stmt->close();
    }
} else {
    // If city_id is not numeric, use it as the name directly
    $to_location = $city_id;
}
$from_location = 'Local Area'; // Default for local cabs
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_local ? 'Local Cabs' : 'Available Cabs'; ?> - <?php echo htmlspecialchars($locations['from_location']); ?> to <?php echo htmlspecialchars($locations['to_location']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
.root {
  --primary-color: #e74c3c;
  --primary-dark: #c0392b;
  --secondary-color: #2c3e50;
  --accent-color: #f39c12;
  --light-color: #f9f9f9;
  --dark-color: #333;
  --text-color: #555;
  --transition: all 0.3s ease;
}

:root {
    --primary-color: #4a6bff;
    --accent-color: #28a745;
    --danger-color: #dc3545;
    --warning-color: #ffc107;
    --text-color: #333;
    --secondary-text: #6c757d;
    --bg-light: #f8f9fa;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

body {
  font-family: 'Poppins', sans-serif;
  padding-top: 70px;
  background-color: #f8f9fa;
}

/* Navbar Base */
.navbar {
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  padding: 0.5rem 0;
  background: #fff !important;
}

.navbar .container {
  max-width: 1140px;
  padding: 0 15px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* Logo */
.navbar-brand img {
  height: 60px;
  width: 60px;
  border-radius: 5px;
  transition: transform 0.3s ease;
}
.navbar-brand img:hover {
  transform: scale(1.05);
}

/* Brand name */
.brand-name {
  font-weight: 700;
  color: var(--secondary-color);
  line-height: 1;
  transition: var(--transition);
}
.brand-name:hover {
  color: var(--primary-color);
}

/* Brand links */
.brand-links a {
  color: #34495e;
  font-size: 0.8rem;
  transition: var(--transition);
}
.brand-links a:hover {
  color: var(--primary-color);
  transform: translateY(-2px);
}

/* Mobile brand links */
.brand-links-mobile a {
  color: #34495e;
  font-size: 0.85rem;
  transition: var(--transition);
  padding: 5px 10px;
  border-radius: 4px;
}
.brand-links-mobile a:hover {
  color: var(--primary-color);
  background-color: rgba(231, 76, 60, 0.1);
}

/* Navbar links */
.navbar-nav .nav-link {
  text-decoration: none;
  position: relative;
  padding: 0.5rem 1rem;
  margin: 0 0.25rem;
  border-radius: 4px;
  transition: var(--transition);
}
.navbar-nav .nav-link:hover {
  background-color: rgba(231, 76, 60, 0.1);
  color: var(--primary-color);
}
.navbar-nav .nav-link.active {
  color: var(--primary-color);
  font-weight: 600;
}
.navbar-nav .nav-link.active::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 30px;
  height: 2px;
  background-color: var(--primary-color);
  transition: width 0.3s ease;
}

/* Mobile collapse menu */
@media (max-width: 991.98px) {
  .navbar-collapse {
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    margin-top: 10px;
  }
  .navbar-nav .nav-link {
    text-align: center;
    padding: 10px 0;
    border-bottom: 1px solid #f1f1f1;
  }
  .navbar-nav .nav-link:last-child {
    border-bottom: none;
  }
  .navbar-nav .nav-link.active::after {
    display: none;
  }
  
  /* Mobile Logo and brand name */
  .navbar-brand img {
    height: 70px !important;
    width: 70px !important;
    margin-right: 8px;
  }
  .brand-name {
    font-size: 1.1rem !important;
    line-height: 1.2;
  }
  
  /* Toggle button positioning */
  .navbar-toggler {
    position: relative;
    margin: 0;
    padding: 0.25rem 0.5rem;
  }

  /* Brand alignment */
  .navbar-brand .d-flex {
    align-items: center;
  }
  
  .brand-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
}

/* Desktop larger logo */
@media (min-width: 992px) {
  .navbar-brand img {
    height: 100px !important;
    width: 100px !important;
    margin-right: 10px;
  }
  .brand-name {
    font-size: 1.5rem !important;
  }

  .brand-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .navbar-brand {
    display: flex;
    align-items: center;
  }
}

/* Call button styling */
.btn.btn-primary.rounded-pill {
  background: var(--primary-color);
  border: none;
  transition: var(--transition);
}
.btn.btn-primary.rounded-pill:hover {
  background: var(--primary-dark);
  transform: scale(1.05);
}
.navbar-toggler {
  border: none;
  width: 30px;
  height: 24px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 0;
}

.navbar-toggler .line {
  display: block;
  height: 3px;
  width: 100%;
  background-color: var(--primary-color);
  border-radius: 2px;
  transition: all 0.3s ease;
}

/* When collapsed (hamburger) */
.navbar-toggler.collapsed .line:nth-child(1) {
  transform: rotate(0) translateY(0);
}
.navbar-toggler.collapsed .line:nth-child(2) {
  opacity: 1;
}
.navbar-toggler.collapsed .line:nth-child(3) {
  transform: rotate(0) translateY(0);
}

/* When expanded (cross) */
.navbar-toggler:not(.collapsed) .line:nth-child(1) {
  transform: rotate(45deg) translateY(8px);
}
.navbar-toggler:not(.collapsed) .line:nth-child(2) {
  opacity: 0;
}
.navbar-toggler:not(.collapsed) .line:nth-child(3) {
  transform: rotate(-45deg) translateY(-8px);
}





.route-header {
    background-color: white;
    padding: 1rem 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 3rem;
    position: sticky;
    top: 100px;
    z-index: 100;
}

.cab-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    margin-bottom: 1.5rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.cab-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
}

.cab-main-section {
    display: flex;
    padding: 1.25rem;
    position: relative;
}

.cab-image-wrapper {
    flex-shrink: 0;
    width: 120px;
    height: 90px;
    border-radius: 8px;
    overflow: hidden;
    margin-right: 1rem;
    border: 1px solid #f0f0f0;
    position: relative;
}

.cab-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cab-info {
    flex-grow: 1;
    min-width: 0;
}

.cab-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.2rem;
    color: #2c3e50;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.cab-subtitle {
    font-size: 0.85rem;
    color: var(--secondary-text);
    margin-bottom: 0.75rem;
}

.cab-features {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 0.5rem;
}

.feature-item {
    display: flex;
    align-items: center;
    font-size: 0.8rem;
    color: var(--secondary-text);
    background: #f8f9fa;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    white-space: nowrap;
}

.feature-icon {
    font-size: 0.9rem;
    color: var(--primary-color);
    margin-right: 0.3rem;
}

.price-section {
    text-align: right;
    margin-left: 0.5rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: flex-end;
    min-width: 120px;
}

.price-current {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    line-height: 1;
}

.price-details {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    margin-bottom: 0.5rem;
}

.price-original {
    font-size: 0.9rem;
    color: var(--secondary-text);
    text-decoration: line-through;
}

.price-savings {
    font-size: 0.8rem;
    color: var(--accent-color);
    font-weight: 600;
}

.btn-select-cab {
    background-color: var(--primary-color);
    color: #fff;
    border: none;
    padding: 0.5rem 1.25rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: background-color 0.2s;
    white-space: nowrap;
}

.btn-select-cab:hover {
    background-color: #3a5ef7;
    transform: translateY(-1px);
}

.additional-info {
    font-size: 0.8rem;
    color: var(--secondary-text);
    margin-top: 0.5rem;
}

.additional-info i {
    margin-right: 0.3rem;
}

/* Details Section */
.details-section {
    background-color: #f9fafb;
    padding: 0;
    border-top: 1px solid #eee;
}

.details-header {
    padding: 0.75rem 1.25rem;
    background-color: #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    font-weight: 500;
    user-select: none;
}

.details-header:after {
    content: '\f078';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    transition: transform 0.3s;
}

.details-header[aria-expanded="true"]:after {
    transform: rotate(180deg);
}

.details-content {
    padding: 1rem 1.25rem;
}

.facility-tabs {
    display: flex;
    border-bottom: 1px solid #e5e7eb;
    margin-bottom: 1rem;
    overflow-x: auto;
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
}

.facility-tabs::-webkit-scrollbar {
    display: none;
}

.facility-tab {
    padding: 0.5rem 0.75rem;
    cursor: pointer;
    border: none;
    background: transparent;
    color: var(--secondary-text);
    font-weight: 500;
    white-space: nowrap;
    font-size: 0.9rem;
    border-bottom: 2px solid transparent;
}

.facility-tab.active {
    color: var(--primary-color);
    border-bottom: 2px solid var(--primary-color);
}

.facility-content {
    display: none;
}

.facility-content.active {
    display: block;
}

.inclusion-item, .exclusion-item, .term-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 0.75rem;
    font-size: 0.9rem;
}

.inclusion-icon {
    color: var(--accent-color);
    margin-right: 0.5rem;
    flex-shrink: 0;
    margin-top: 0.1rem;
}

.exclusion-icon {
    color: var(--danger-color);
    margin-right: 0.5rem;
    flex-shrink: 0;
    margin-top: 0.1rem;
}

.term-icon {
    color: var(--primary-color);
    margin-right: 0.5rem;
    flex-shrink: 0;
    margin-top: 0.1rem;
}

.no-items {
    color: var(--secondary-text);
    font-style: italic;
    font-size: 0.9rem;
}

/* Round trip info note */
.roundtrip-note {
    background-color: #fff8e1;
    border-left: 4px solid var(--warning-color);
    padding: 0.75rem 1rem;
    margin: 1rem 0;
    border-radius: 4px;
    font-size: 0.85rem;
}

.roundtrip-note i {
    color: #ff9800;
    margin-right: 0.5rem;
}

/* Intermediate stops */
.intermediate-stops {
    background-color: #f8f9fa;
    border-radius: 6px;
    padding: 0.75rem;
    margin-top: 0.5rem;
}

.stop-item {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
    padding: 0.5rem;
    background-color: white;
    border-radius: 4px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

.stop-number {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    background-color: var(--primary-color);
    color: white;
    border-radius: 50%;
    font-size: 0.75rem;
    font-weight: bold;
    margin-right: 0.5rem;
    flex-shrink: 0;
}

.stop-name {
    flex-grow: 1;
    font-size: 0.9rem;
}

.stops-toggle {
    color: var(--primary-color);
    cursor: pointer;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: inline-flex;
    align-items: center;
}

.stops-toggle:hover {
    text-decoration: underline;
}

/* WhatsApp button styling */
.whatsapp-btn {
    background: none !important;
    padding: 0 !important;
    display: inline-block;
}

.whatsapp-icon {
    color: #25D366;
    font-size: 1.5rem;
}

/* Toll included badge styling */
.toll-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background-color: rgba(40, 167, 69, 0.9);
    color: white;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.2rem 0.5rem;
    border-radius: 4px;
    z-index: 10;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

/* Charge info styles */
.ac-charges-info, .intermediate-charges-info, .extra-days-info {
    padding: 0.5rem 0.75rem;
    margin-top: 0.5rem;
    border-radius: 4px;
    font-size: 0.85rem;
    width: 100%;
}

.ac-charges-info {
    background-color: #e7f3ff;
    border-left: 4px solid #4a6bff;
}

.ac-charges-info i {
    color: #4a6bff;
    margin-right: 0.5rem;
}

.intermediate-charges-info {
    background-color: #f0f9f0;
    border-left: 4px solid #28a745;
}

.intermediate-charges-info i {
    color: #28a745;
    margin-right: 0.5rem;
}

.extra-days-info {
    background-color: #fff3cd;
    border-left: 4px solid #ffc107;
}

.extra-days-info i {
    color: #ffc107;
    margin-right: 0.5rem;
}

/* Package tabs for local cabs */
.package-tabs {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.package-tab {
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    color: var(--secondary-text);
    font-weight: 500;
    border-bottom: 3px solid transparent;
    margin-bottom: -1px;
    transition: all 0.3s ease;
    display: block;
    text-align: center;
}

.package-tab:hover, .package-tab.active {
    color: var(--primary-color);
    border-bottom-color: var(--primary-color);
}

.local-info {
    background-color: #e7f3ff;
    border-left: 4px solid #4a6bff;
    padding: 0.75rem 1rem;
    margin-bottom: 1.5rem;
    border-radius: 4px;
    font-size: 0.9rem;
}

.local-info i {
    color: #4a6bff;
    margin-right: 0.5rem;
}

/* No cabs container */
.no-cabs-container {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: var(--card-shadow);
    text-align: center;
    margin: 2rem 0;
}

/* Brand links in navbar */
.brand-links {
    font-size: 0.7rem;
}

.brand-links a {
    color: #34495e;
    text-decoration: none;
}

.brand-links a:hover {
    text-decoration: underline;
}

/* Route info fixes */
.route-info span {
    word-break: break-word;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    body {
        padding-top: 60px;
    }
    
    .navbar-brand img {
        height: 35px;
    }
    
    .route-header {
        top: 60px;
        padding: 0.75rem 0;
    }
    
    .cab-main-section {
        flex-direction: column;
        padding: 1rem;
    }

    .cab-image-wrapper {
        width: 100%;
        height: 140px;
        margin-right: 0;
        margin-bottom: 0.75rem;
    }

    .price-section {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        margin-top: 0.75rem;
        margin-left: 0;
        text-align: left;
    }
    
    .price-details {
        align-items: flex-start;
        margin-bottom: 0;
    }
    
    .btn-select-cab {
        padding: 0.6rem 1.5rem;
    }
    
    .cab-features {
        gap: 0.5rem;
    }
    
    .feature-item {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }
    
    .additional-info {
        font-size: 0.75rem;
    }
    
    /* Route info adjustments */
    .route-info .d-flex {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .route-info .badge {
        margin-top: 0.25rem;
        margin-bottom: 0.25rem;
    }
    
    /* Hide desktop call button on mobile */
    .desktop-call-btn {
        display: none;
    }
    
    /* Package tabs on mobile */
    .package-tabs .d-flex {
        flex-direction: column;
    }
    
    .package-tab {
        text-align: center;
        padding: 1rem;
        border-bottom: 1px solid #eee;
        border-left: 3px solid transparent;
    }
    
    .package-tab:hover, .package-tab.active {
        border-left-color: var(--primary-color);
        border-bottom-color: #eee;
    }
}

@media (min-width: 769px) {
    /* Hide mobile call button on desktop */
    .mobile-call-btn {
        display: none;
    }
}

@media (max-width: 576px) {
    .navbar-brand span {
        display: none;
    }
    
    .cab-title {
        font-size: 1.1rem;
    }
    
    .price-current {
        font-size: 1.3rem;
    }
    
    .facility-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    
    .facility-tab {
        font-size: 0.8rem;
        padding: 0.5rem;
    }
    
    .details-content {
        padding: 0.75rem;
    }
    
    .inclusion-item, .exclusion-item, .term-item {
        font-size: 0.85rem;
    }
    
    /* Container padding adjustment */
    .container {
        padding-left: 12px;
        padding-right: 12px;
    }
    
    /* WhatsApp button adjustment */
    .whatsapp-icon {
        font-size: 1.3rem;
    }
}

@media (max-width: 400px) {
    .cab-features {
        flex-direction: column;
        gap: 0.25rem;
        align-items: flex-start;
    }
    
    .price-section {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .btn-select-cab {
        width: 100%;
        text-align: center;
    }
    
    /* Fix for very small screens */
    .cab-main-section {
        padding: 0.75rem;
    }
    
    .details-header {
        padding: 0.5rem 0.75rem;
    }
    
    .price-current {
        font-size: 1.2rem;
    }
}

/* Additional utility classes */
.text-ellipsis {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.flex-1 {
    flex: 1;
}

/* Animation for smooth transitions */
.cab-card, .feature-item, .btn-select-cab {
    transition: all 0.3s ease;
}

/* Focus states for accessibility */
button:focus, a:focus {
    outline: 2px solid var(--primary-color);
    outline-offset: 2px;
}

/* Print styles */
@media print {
    .navbar, .whatsapp-btn, .btn-select-cab {
        display: none !important;
    }
    
    body {
        padding-top: 0;
    }
    
    .cab-card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}

/* Mobile-specific slider styles (will only apply on mobile) */
@media (max-width: 768px) {
    body.mobile-cab-view {
        /* overflow: hidden; */
        height: 100vh;
    }
    
    .container.pb-4 {
        padding-bottom: 0 !important;
        overflow: hidden;
        height: calc(100vh - 180px);
        position: relative;
    }
    
    /* Hide all cabs by default */
    .cab-card {
        display: none;
        margin-bottom: 0;
        height: 100%;
        overflow-y: auto;
        padding-bottom: 80px;
        box-sizing: border-box;
    }
    
    /* Show only the active cab */
    .cab-card.active {
           display: flex;
        flex-direction: column; /* image+info row and then details */
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 10px;
        margin-bottom: 15px;

         overflow-y: auto;
        /* -webkit-overflow-scrolling: touch; */
        max-height: calc(100vh - 250px);
    }

    
    
    
    /* Cab slider container */
    .cab-slider-container {
        position: relative;
        width: 100%;
        margin-bottom: 15px;
        height: 120px;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none; /* Firefox */
        padding: 0 40px;
        box-sizing: border-box;
    }
    
    .cab-slider-container::-webkit-scrollbar {
        display: none; /* Chrome, Safari */
    }
    
    /* Cab thumbnails in slider */
    .cab-thumbnail {
        display: inline-block;
        width: 100px;
        height: 100px;
        margin-right: 10px;
        border-radius: 8px;
        overflow: hidden;
        position: relative;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .cab-thumbnail.active {
        border-color: #4a6bff;
        box-shadow: 0 4px 8px rgba(74, 107, 255, 0.3);
    }
    
    .cab-thumbnail img {
        width: 100%;
        height: 70px;
        object-fit: cover;
    }
    
    .cab-thumbnail-info {
        padding: 5px;
        text-align: center;
        font-size: 12px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        background: white;
        font-weight: 500;
    }
    
    .cab-thumbnail-price {
        position: absolute;
        top: 5px;
        right: 5px;
        background: #4a6bff;
        color: white;
        font-size: 10px;
        font-weight: bold;
        padding: 2px 5px;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    /* Slider navigation */
    .slider-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        z-index: 10;
        cursor: pointer;
        border: 1px solid #e9ecef;
    }
    
    .slider-nav.prev {
        left: 5px;
    }
    
    .slider-nav.next {
        right: 5px;
    }
    
    /* Adjust route header for mobile */
   @media (max-width: 768px) {
    .route-header {
        padding: 3rem 0 !important;
        margin-bottom: 1rem !important;
    }

     .route-info .d-flex {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between;
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 5px;
    }
    
    .route-info .d-flex > * {
        flex-shrink: 0;
        margin-right: 10px;
        white-space: nowrap;
    }
    
    .route-info .badge {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
}
    /* Package tabs in route header */
    .package-tabs .d-flex {
        flex-direction: row !important;
        overflow-x: auto;
        padding-bottom: 5px;
        margin-top: 0.5rem;
    }
    
    .package-tab {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        white-space: nowrap;
    }
}

/* Additional fix for very small screens */
@media (max-width: 400px) {
    .route-info .d-flex {
        font-size: 0.85rem;
    }
    
    .route-info .badge {
        font-size: 0.7rem;
        padding: 0.3em 0.6em;
    }
    
    .package-tab {
        padding: 0.4rem 0.6rem;
        font-size: 0.75rem;
    }
    /* Adjust cab card for mobile view */
    .cab-main-section {
        flex-direction: column;
        padding: 1rem;
    }
    
    .cab-image-wrapper {
        width: 100%;
        height: 160px;
        margin-right: 0;
        margin-bottom: 0.75rem;
        flex
    }
    
    .price-section {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        margin-top: 0.75rem;
        margin-left: 0;
        text-align: left;
    }
    
    /* Make WhatsApp button more prominent */
    .whatsapp-btn {
        background: #25D366 !important;
        padding: 10px 15px !important;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
          text-decoration: none !important;
    }
    
    .whatsapp-icon {
        color: white !important;
        font-size: 1.5rem;
    }
    
    
}

/* Desktop styles remain unchanged */
@media (min-width: 769px) {
    .cab-slider-container, 
    .slider-nav,
    .fixed-select-btn {
        display: none !important;
    }
    
    .cab-card {
        display: block !important;
    }
}

</style>
</head>

<body>
  <!-- Navigation - Fixed Version -->
  
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
  <div class="container">
    <!-- Brand/logo -->
    <a class="navbar-brand p-0 me-lg-4" href="index.php">
      <div class="d-flex align-items-center">
        <img src="images/logo1.jpg" alt="InterCity Tours Logo" class="me-2">
        <div class="brand-text">
          <a href="index.php" class="fw-bold lh-1 text-uppercase text-decoration-none brand-name">InterCity Tours</a>
          <div class="brand-links d-none d-lg-flex gap-2 lh-1 mt-1">
            <a href="vehicles.php" class="text-decoration-none small fw-semibold">Taxi</a>
            <span class="fw-semibold">|</span>
            <a href="sightseeing.php" class="text-decoration-none small fw-semibold">Sightseeing</a>
            <span class="fw-semibold">|</span>
            <a href="accomodation.php" class="text-decoration-none small fw-semibold">Accommodation</a>
          </div>
        </div>
      </div>
    </a>

<button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
  aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
  <span class="line"></span>
  <span class="line"></span>
  <span class="line"></span>
</button>


    <!-- Navigation Menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
         <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="vehicles.php">Vehicles</a></li>
        <li class="nav-item"><a class="nav-link" href="view packages.php">Packages</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>

      <!-- Mobile brand links -->
      <div class="d-lg-none mt-2 mb-3">
        <div class="brand-links-mobile d-flex justify-content-center gap-3">
          <a href="vehicles.php" class="text-decoration-none small fw-semibold">Taxi</a>
          <a href="sightseeing.php" class="text-decoration-none small fw-semibold">Sightseeing</a>
          <a href="accomodation.php" class="text-decoration-none small fw-semibold">Accommodation</a>
        </div>
      </div>

      <!-- Call button in nav menu for mobile -->
      <div class="d-lg-none mt-2">
        <a href="tel:+919763688599" class="btn btn-primary rounded-pill w-100">
          <i class="fas fa-phone me-1"></i> +91 9763688599
        </a>
      </div>
    </div>

    <!-- Desktop call button (hidden on mobile) -->
    <div class="d-none d-lg-block ms-lg-3">
      <a href="tel:+919763688599" class="btn btn-primary rounded-pill">
        <i class="fas fa-phone me-1"></i> Call Now
      </a>
    </div>
  </div>
</nav>


    <div class="route-header">
        <div class="container">
            <div class="d-flex align-items-center">
                <a href="index.php" class="me-3 text-decoration-none text-primary"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <h5 class="mb-1">Select Car <?php if ($is_local): ?><span class="local-tag">LOCAL</span><?php endif; ?></h5>
                    <div class="route-info">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="me-2"><?php echo htmlspecialchars($locations['from_location']); ?> <?php echo !$is_local ? '> ' . htmlspecialchars($locations['to_location']) : ''; ?></span>
                            <?php if (!$is_local): ?>
                                <span class="badge bg-secondary me-2"><?php echo ucfirst($booking_type); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($pickup_date)): ?>
                                <span><i class="far fa-calendar-alt me-1"></i> <?php echo date('d-m-Y', strtotime($pickup_date)); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($pickup_time)): ?>
                                <span class="ms-2"><i class="far fa-clock me-1"></i> <?php echo htmlspecialchars($pickup_time); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!$is_local && !empty($distance) && !empty($duration)): ?>
                            <div class="mt-1">
                                <span class="me-3"><i class="fas fa-road me-1"></i> <?php echo $distance; ?> km</span>
                                <span><i class="fas fa-clock me-1"></i> <?php echo $duration; ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Display intermediate stops if available -->
                        <?php if (!$is_local && !empty($stops)): ?>
                            <div class="mt-2">
                                <div class="fw-medium">
                                    <i class="fas fa-map-marker-alt me-1"></i> 
                                    Route with <?php echo count($stops); ?> stop<?php echo count($stops) > 1 ? 's' : ''; ?>
                                    <span class="stops-toggle" data-bs-toggle="collapse" data-bs-target="#stopsCollapse">
                                        <i class="fas fa-chevron-down ms-1"></i> Show stops
                                    </span>
                                </div>
                                <div class="collapse mt-2" id="stopsCollapse">
                                    <div class="intermediate-stops">
                                        <?php foreach ($stops as $index => $stop): ?>
                                            <div class="stop-item">
                                                <div class="stop-number"><?php echo $index + 1; ?></div>
                                                <div class="stop-name"><?php echo htmlspecialchars($stop['name']); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                        </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
     <div class="container cab-container">
      <?php if ($is_local): ?>
    <!-- Package Tabs for Local Cabs -->
    <div class="package-tabs">
        <div class="d-flex justify-content-center border-bottom">
            <?php foreach ($packages as $package): 
                // Check if this package has any available cabs
                $backend_package_check = $package_mapping[$package];
                $checkQuery = $conn->prepare("SELECT COUNT(*) as count FROM cabs WHERE city_id = ? AND package = ? AND is_active = 1");
                $checkQuery->bind_param("is", $city_id, $backend_package_check);
                $checkQuery->execute();
                $result = $checkQuery->get_result();
                $count = $result->fetch_assoc()['count'];
                $checkQuery->close();
                
                // Only show tab if there are cabs available for this package
                if ($count > 0 || $package == $selected_package): ?>
                <a href="?city_id=<?php echo $city_id; ?>&pickupDate=<?php echo urlencode($pickup_date); ?>&pickupTime=<?php echo urlencode($pickup_time); ?>&package=<?php echo urlencode($package); ?>"
                   class="package-tab <?php echo $package == $selected_package ? 'active' : ''; ?>">
                    <?php echo $package; ?>
                </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="local-info">
        <i class="fas fa-info-circle"></i>
        <strong>Local Cab Service:</strong> These cabs are available for local travel within <?php echo htmlspecialchars($city_name); ?> and surrounding areas.
        <div class="mt-1">Selected Package: <strong><?php echo htmlspecialchars($selected_package); ?></strong></div>
    </div>
<?php endif; ?>
        <?php if ($cabs->num_rows > 0): ?>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <?php
                       $cabIndex = 0;

             $adminpath = './admin/';
        while ($cab = $cabs->fetch_assoc()): 
            $cabIndex++;
            $vehicleType = $cab['vehicle_type'];

            $imagePath = $cab['vehicle_url'] ?: ($default_vehicle_images[$vehicleType] ?? './admin/images/vehicles/default.jpg');
            $imagePath = $adminpath . $imagePath;
                        $hasDiscount = isset($cab['discounted_rate']) && ($cab['discounted_rate'] > 0 && $cab['discounted_rate'] < $cab['base_rate']);
                        
                        
                        // Calculate total prices for intercity cabs
                        if (!$is_local) {
                            $totalBaseRate = $cab['base_rate'] + $totalIntermediateCharge + $extraDaysCharge;
                            $totalDiscountedRate = $cab['discounted_rate'] + $totalIntermediateCharge + $extraDaysCharge;
                        } else {
                            $totalBaseRate = $cab['base_rate'];
                            $totalDiscountedRate = $cab['discounted_rate'] ?? $cab['base_rate'];
                        }
                        
                        // Get inclusions and exclusions from database
                        $inclusions = !empty($cab['inclusive_details']) ? explode(',', $cab['inclusive_details']) : [];
                        $exclusions = !empty($cab['exclusive_details']) ? explode(',', $cab['exclusive_details']) : [];
                        
                        // Set default seating capacity for local cabs based on vehicle type
                         $capacity = 4; // Default
                        if (!$is_local) {
                            $capacity = $cab['capacity'] ?? 4;
                        } else {
                            // Set seating capacity for local cabs based on vehicle type
                            // switch(strtolower($vehicleType)) {
                            //     case 'sedan':
                            //     case 'hatchback':
                            //         $seatingCapacity = 4;
                            //         break;
                            //     case 'suv':
                            //         $seatingCapacity = 6;
                            //         break;
                            //     case 'luxury':
                            //         $seatingCapacity = 4;
                            //         break;
                            //     case 'mini bus':
                            //         $seatingCapacity = 12;
                            //         break;
                            //     case 'tempo traveller':
                            //         $seatingCapacity = 15;
                            //         break;
                            //     default:
                            //         $seatingCapacity = 4;
                            // }
                        }
                    ?>
                    <div class="cab-card mb-4">
                        <div class="cab-main-section">
                            <div class="cab-image-wrapper">
                                <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($cab['vehicle_name']); ?>" class="cab-image">
                            </div>
                            <div class="cab-info">
                                <div class="cab-title"><?php echo htmlspecialchars($cab['vehicle_name']); ?></div>
                                 <div class="cab-subtitle"><?php echo htmlspecialchars($vehicleType); ?>   (<?= htmlspecialchars($cab['capacity']) ?> Seater) </div> 
                                  <!-- Seats up to <?php echo $capacity; ?> people
                                 -->
                                
                                <!-- Display package information for local cabs -->
                                <?php if ($is_local && !empty($cab['package'])): 
                                    $package_display = [
                                        '4_hours_40_km' => '4 Hours – 40 KM',
                                        '8_hours_80_km' => '8 Hours – 80 KM', 
                                        '12_hours_120_km' => '12 Hours – 120 KM'
                                    ];
                                ?>
                                <div class="package-info">
                                    <span class="badge bg-info">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= $package_display[$cab['package']] ?? 'Custom Package' ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Display intermediate charges information for intercity cabs -->
                                <?php if (!$is_local && !empty($stops)): ?>
                                <div class="intermediate-info mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Includes <?php echo count($stops); ?> intermediate stop(s) 
                                        (₹<?php echo number_format($totalIntermediateCharge, 2); ?> added)
                                    </small>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Display extra day charges information for round trips -->
                                <?php if (!$is_local && $booking_type === 'roundtrip' && $extraDaysCharge > 0): ?>
                                <div class="extra-day-charge mt-2">
                                    <small>
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        <?php 
                                        $extraDays = $extraDaysCharge / $extraDayCharge;
                                        echo $extraDays . ' extra day' . ($extraDays > 1 ? 's' : '') . ' included';
                                        ?>
                                        (₹<?php echo number_format($extraDaysCharge, 2); ?>)
                                    </small>
                                </div>
                                <?php elseif (!$is_local && $booking_type === 'roundtrip'): ?>
                                <div class="extra-day-charge mt-2">
                                    <small>
                                        <i class="fas fa-check-circle me-1 text-success"></i>
                                        Same day return - no extra charges
                                    </small>
                                </div>
                                <?php endif; ?>
                                
                                <div class="cab-features mt-3">
                                    <!-- <div class="feature-item">
                                        <div class="feature-icon"><i class="fas fa-user"></i></div>
                                        <div><?php echo $seatingCapacity; ?> Seats</div>
                                    </div> -->
                                    <div class="feature-item">
                                        <div class="feature-icon"><i class="fas fa-snowflake"></i></div>
                                        <div>Toll Included</div>
                                    </div>
                                    <?php if ($is_local): ?>
                                    <div class="feature-item">
                                        <div class="feature-icon"><i class="fas fa-road"></i></div>
                                        <div><?php echo str_replace('_', ' ', $selected_package); ?></div>
                                    </div>
                                    <?php else: ?>
                                    <div class="feature-item">
                                        <div class="feature-icon"><i class="fas fa-road"></i></div>
                                        <div><?php echo $distance; ?> km</div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="price-section">
                                <div class="price-details">
                                    <?php if ($hasDiscount): ?>
                                        <span class="price-original">₹<?php echo number_format($totalBaseRate, 2); ?></span>
                                        <span class="price-savings">Save ₹<?php echo number_format($totalBaseRate - $totalDiscountedRate, 2); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="price-current">₹<?php echo number_format($hasDiscount ? $totalDiscountedRate : $totalBaseRate, 2); ?></div>
                                <a href="https://wa.me/919763177055?text=I'd%20like%20to%20book%20a%20cab!%0A%0ACab%20Type:%20<?php echo urlencode($cab['vehicle_name']); ?>%0AFrom:%20<?php echo urlencode($locations['from_location']); ?>%0ATo:%20<?php echo urlencode($locations['to_location']); ?>%0APickup%20Date:%20<?php echo urlencode($pickup_date); ?>%0ATotal%20Price:%20₹<?php echo $hasDiscount ? $totalDiscountedRate : $totalBaseRate; ?>%0A%0APlease%20confirm%20my%20booking." 
                           class="whatsapp-btn" target="_blank">
                            <i class="fab fa-whatsapp whatsapp-icon"></i>
                        </a>
                            </div>
                        </div>
                        
                        <!-- Cab Details Dropdown -->
                          <!-- Details Section -->
                <div class="details-section">
            <div class="details-header" data-bs-toggle="collapse" data-bs-target="#details-<?php echo $cabIndex; ?>" aria-expanded="false">
                Details
            </div>
            
            <div id="details-<?php echo $cabIndex; ?>" class="collapse">
                <div class="details-content">
                    <div class="facility-tabs">
                        <button class="facility-tab active" data-tab="inclusions-<?php echo $cabIndex; ?>">Inclusions</button>
                        <button class="facility-tab" data-tab="exclusions-<?php echo $cabIndex; ?>">Exclusions</button>
                        <button class="facility-tab" data-tab="terms-<?php echo $cabIndex; ?>">Terms</button>
                    </div>
                    
                    <!-- Inclusions Section -->
                    <div id="inclusions-<?php echo $cabIndex; ?>" class="facility-content active">
                        <?php if (!empty($inclusions)): ?>
                            <?php foreach ($inclusions as $inclusion): ?>
                            <div class="inclusion-item">
                                <i class="fas fa-check-circle inclusion-icon"></i>
                                <span><?php echo htmlspecialchars(trim($inclusion)); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-items">No inclusions listed</div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Exclusions Section -->
                    <div id="exclusions-<?php echo $cabIndex; ?>" class="facility-content">
                        <?php if (!empty($exclusions)): ?>
                            <?php foreach ($exclusions as $exclusion): ?>
                            <div class="exclusion-item">
                                <i class="fas fa-times-circle exclusion-icon"></i>
                                <span><?php echo htmlspecialchars(trim($exclusion)); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-items">No exclusions listed</div>
                        <?php endif; ?>
                    </div>

                    <!-- Terms & Conditions Section -->
                    <div id="terms-<?php echo $cabIndex; ?>" class="facility-content">
                        <?php if (!empty($terms)): ?>
                            <?php foreach ($terms as $term): ?>
                                <div class="term-item">
                                    <i class="fas fa-info-circle term-icon"></i>
                                    <span><?php echo htmlspecialchars(trim($term)); ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-items">No terms listed</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>

        <?php else: ?>
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-info-circle fa-3x mb-3"></i>
                        <h4>Book this route on Whatsapp</h4>
                        <p>We couldn't find any available cabs for this route.</p>
                       <a href="https://wa.me/919763177055?text=<?php echo urlencode(
    "I'd like to book a cab!\n\n" .
    
  
    "To: " . $to_location . "\n" .
    "Pickup Date: " . $pickup_date . "\n" .
    "Pickup Time: " . $pickup_time . "\n" .
    "Trip Type: " . $trip_type . "\n" .
  
    "\n\nPlease confirm my booking."
); ?>"  target="_blank"
    class="btn btn-success"> 📲 Book Now on WhatsApp
</a>
    
            </div>
        <?php endif; ?>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
       document.addEventListener('DOMContentLoaded', function() {
        // Facility tabs functionality - FIXED VERSION
        const facilityTabs = document.querySelectorAll('.facility-tab');
        
        facilityTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                const parentContainer = this.closest('.details-content');
                
                // Remove active class from all tabs and contents in this container
                parentContainer.querySelectorAll('.facility-tab').forEach(t => t.classList.remove('active'));
                parentContainer.querySelectorAll('.facility-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab and target content
                this.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Package tab functionality
        const packageTabs = document.querySelectorAll('.package-tab');
        
        packageTabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                window.location.href = this.href;
            });
        });
        
        // Highlight the active package tab
        const currentPackage = "<?php echo $selected_package; ?>";
        packageTabs.forEach(tab => {
            if (tab.textContent.trim() === currentPackage) {
                tab.classList.add('active');
            }
        });
        
        // Intermediate stops toggle
        const stopsToggle = document.querySelector('.stops-toggle');
        if (stopsToggle) {
            stopsToggle.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('fa-chevron-down')) {
                    icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
                    this.innerHTML = '<i class="fas fa-chevron-up ms-1"></i> Hide stops';
                } else {
                    icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
                    this.innerHTML = '<i class="fas fa-chevron-down ms-1"></i> Show stops';
                }
            });
        }
    });
    </script>

     <script>
document.addEventListener('DOMContentLoaded', function() {
    // Only apply slider functionality on mobile devices
    if (window.innerWidth <= 768) {
        // Add mobile class to body
        document.body.classList.add('mobile-cab-view');
        
        // Get all cab cards
        const cabCards = document.querySelectorAll('.cab-card');
        
        // Create slider container
        const sliderContainer = document.createElement('div');
        sliderContainer.className = 'cab-slider-container';
        
        // Create navigation buttons
        const prevButton = document.createElement('div');
        prevButton.className = 'slider-nav prev';
        prevButton.innerHTML = '<i class="fas fa-chevron-left"></i>';
        
        const nextButton = document.createElement('div');
        nextButton.className = 'slider-nav next';
        nextButton.innerHTML = '<i class="fas fa-chevron-right"></i>';
        
        // Add navigation to slider
        // sliderContainer.appendChild(prevButton);
        // sliderContainer.appendChild(nextButton);
        
        // Create thumbnails for each cab
        cabCards.forEach((cab, index) => {
            const cabImage = cab.querySelector('.cab-image');
            const cabTitle = cab.querySelector('.cab-title');
            const cabPrice = cab.querySelector('.price-current');
            
            const thumbnail = document.createElement('div');
            thumbnail.className = 'cab-thumbnail';
            thumbnail.dataset.index = index;
            
            if (index === 0) {
                thumbnail.classList.add('active');
            }
            
            // Add image
            if (cabImage) {
                const thumbImg = cabImage.cloneNode(true);
                thumbImg.style.height = '70px';
                thumbnail.appendChild(thumbImg);
            }
            
            // Add price badge
            if (cabPrice) {
                const priceBadge = document.createElement('div');
                priceBadge.className = 'cab-thumbnail-price';
                priceBadge.textContent = cabPrice.textContent;
                thumbnail.appendChild(priceBadge);
            }
            
            // Add title
            const thumbInfo = document.createElement('div');
            thumbInfo.className = 'cab-thumbnail-info';
            thumbInfo.textContent = cabTitle ? cabTitle.textContent : `Cab ${index + 1}`;
            thumbnail.appendChild(thumbInfo);
            
            // Add click event to thumbnail
            thumbnail.addEventListener('click', function() {
                showCab(index);
            });
            
            sliderContainer.appendChild(thumbnail);
        });
        
        // Insert slider after route header
        const routeHeader = document.querySelector('.route-header');
        routeHeader.parentNode.insertBefore(sliderContainer, routeHeader.nextSibling);
        
        // Create fixed select button
        const fixedSelectBtn = document.createElement('div');
        fixedSelectBtn.className = 'fixed-select-btn';
        fixedSelectBtn.innerHTML = `
           
        `;
        
        document.body.appendChild(fixedSelectBtn);
        
        // Show first cab by default
        showCab(0);
        
        // Navigation events
        prevButton.addEventListener('click', function() {
            const currentIndex = getCurrentCabIndex();
            showCab(currentIndex - 1);
        });
        
        nextButton.addEventListener('click', function() {
            const currentIndex = getCurrentCabIndex();
            showCab(currentIndex + 1);
        });
        
        // Book now button event
        document.querySelector('.btn-book-now').addEventListener('click', function() {
            const currentCab = document.querySelector('.cab-card.active');
            const whatsappBtn = currentCab.querySelector('.whatsapp-btn');
            if (whatsappBtn && whatsappBtn.href) {
                window.open(whatsappBtn.href, '_blank');
            }
        });
        
        // Function to show specific cab
        function showCab(index) {
            // Ensure index is within bounds
            if (index < 0) index = cabCards.length - 1;
            if (index >= cabCards.length) index = 0;
            
            // Hide all cabs
            cabCards.forEach(cab => {
                cab.classList.remove('active');
            });
            
            // Show selected cab
            cabCards[index].classList.add('active');
            
            // Update active thumbnail
            document.querySelectorAll('.cab-thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            
            document.querySelector(`.cab-thumbnail[data-index="${index}"]`).classList.add('active');
            
            // Update fixed price
            const currentPrice = cabCards[index].querySelector('.price-current');
            if (currentPrice) {
                document.getElementById('fixed-price').textContent = currentPrice.textContent;
            }
            
            // Scroll to top of the cab card
            window.scrollTo(0, routeHeader.offsetHeight + sliderContainer.offsetHeight);
        }
        
        // Function to get current cab index
        function getCurrentCabIndex() {
            const activeCab = document.querySelector('.cab-card.active');
            return Array.from(cabCards).indexOf(activeCab);
        }
        
        // Add swipe functionality for touch devices
        let touchStartX = 0;
        let touchEndX = 0;
        
        document.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        }, false);
        
        document.addEventListener('touchend', e => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, false);
        
        function handleSwipe() {
            const swipeThreshold = 50;
            
            if (touchEndX < touchStartX - swipeThreshold) {
                // Swipe left - next cab
                const currentIndex = getCurrentCabIndex();
                showCab(currentIndex + 1);
            }
            
            if (touchEndX > touchStartX + swipeThreshold) {
                // Swipe right - previous cab
                const currentIndex = getCurrentCabIndex();
                showCab(currentIndex - 1);
            }
        }
    }
});
</script>

  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17534903656"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-17534903656');
</script>
</body>
</html>