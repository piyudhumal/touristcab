<?php
include 'db.php';

// Add this near the top of the file, after the database connection
if (isset($_GET['booking_type']) && $_GET['booking_type'] === 'airport') {
    $tripType = $_GET['trip_type'] ?? 'pickup';
    $airportId = $_GET['airport_id'] ?? 0;
    $addressId = $_GET['address_id'] ?? 0;
    
    // Validate airport and address IDs
    if ($airportId <= 0 || $addressId <= 0) {
        header("Location: index.php?error=invalid_locations");
        exit();
    }
    
    // Get airport and address details
    $airportQuery = $conn->prepare("
        SELECT a.*, c.city_name 
        FROM airport a 
        JOIN cities c ON a.city_id = c.city_id 
        WHERE a.id = ?
    ");
    $airportQuery->bind_param("i", $airportId);
    $airportQuery->execute();
    $airportResult = $airportQuery->get_result();
    $airport = $airportResult->fetch_assoc();
    
    $addressQuery = $conn->prepare("SELECT name FROM locations WHERE id = ?");
    $addressQuery->bind_param("i", $addressId);
    $addressQuery->execute();
    $addressResult = $addressQuery->get_result();
    $address = $addressResult->fetch_assoc();
    
    if (!$airport || !$address) {
        header("Location: index.php?error=invalid_locations");
        exit();
    }
    
    // Set from and to locations based on trip type
    if ($tripType === 'pickup') {
        $fromLocationId = $airportId;
        $toLocationId = $addressId;
        $fromLocationName = $airport['airport_name'];
        $toLocationName = $address['name'];
    } else {
        $fromLocationId = $addressId;
        $toLocationId = $airportId;
        $fromLocationName = $address['name'];
        $toLocationName = $airport['airport_name'];
    }
    
    // Get cabs for airport transfers
    $cabsQuery = $conn->prepare("
        SELECT c.*, a.airport_name, ci.city_name, c.terms_conditions
        FROM cabs c
        LEFT JOIN airport a ON c.airport_id = a.id
        LEFT JOIN cities ci ON c.city_id = ci.city_id
        WHERE c.cab_type = 'airport' 
        AND c.airport_id = ? 
        AND c.is_active = TRUE
        ORDER BY c.discounted_rate ASC
    ");
    $cabsQuery->bind_param("i", $airportId);
    $cabsQuery->execute();
    $cabs = $cabsQuery->get_result();
    
    // Set locations for display
    $locations = [
        'from_location' => $fromLocationName,
        'to_location' => $toLocationName
    ];
    
    $distance = ''; // Airport cabs might not have distance info
    $duration = ''; // Airport cabs might not have duration info
}

$query = "
    SELECT c.*, ci.city_name, a.airport_name
    FROM cabs c
    LEFT JOIN cities ci ON c.city_id = ci.city_id
    LEFT JOIN airport a ON c.airport_id = a.id
    WHERE 1=1
";
if (!empty($_GET['from_id'])) {
    $from_id = intval($_GET['from_id']);
    $query .= " AND (c.city_id = $from_id OR c.airport_id = $from_id)";
}

if (!empty($_GET['to_id'])) {
    $to_id = intval($_GET['to_id']);
    $query .= " AND (c.city_id = $to_id OR c.airport_id = $to_id)";
}


// Get location IDs from URL
$fromLocationId = isset($_GET['from_id']) ? (int)$_GET['from_id'] : 0;
$toLocationId   = isset($_GET['to_id']) ? (int)$_GET['to_id'] : 0;
$booking_type   = $_GET['booking_type'] ?? 'oneway';
$pickup_date    = $_GET['pickupDate'] ?? '';
$pickup_time    = $_GET['pickupTime'] ?? '';

// $outboundStops  = $_GET['outbound_stops'] ?? [];
// $returnStops    = $_GET['return_stops'] ?? [];
$outboundStops = isset($_GET['outbound_stops']) && $_GET['outbound_stops'] !== ''
    ? explode(',', $_GET['outbound_stops'])
    : [];
$returnStops = isset($_GET['return_stops']) && $_GET['return_stops'] !== ''
    ? explode(',', $_GET['return_stops'])
    : [];

// Ensure arrays
if (!is_array($outboundStops)) $outboundStops = [$outboundStops];
if (!is_array($returnStops))   $returnStops   = [$returnStops];

// Validate location IDs
if ($fromLocationId <= 0 || $toLocationId <= 0) {
    header("Location: index.php?error=invalid_locations");
    exit();
}

// Check if route exists
$routeCheck = $conn->prepare("
    SELECT COUNT(*) as route_count 
    FROM routes 
    WHERE from_location_id = ? AND to_location_id = ?
");
$routeCheck->bind_param("ii", $fromLocationId, $toLocationId);
$routeCheck->execute();
$routeResult = $routeCheck->get_result();
$routeExists = $routeResult->fetch_assoc()['route_count'] > 0;

if (!$routeExists) {
    header("Location: index.php?error=no_route");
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
        'name'  => $stop['name']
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
$extraDayCharge     = $routeDetails['extra_day_charge'] ?? 1500.00;

// ✅ Calculate stop charges (DB stops + user-selected stops)
$dbStopCharge        = count($stops) * $intermediateCharge;
$outboundStopCharge  = count($outboundStops) * 1000; 
$returnStopCharge    = count($returnStops) * 1000;
$totalIntermediateCharge = $dbStopCharge + $outboundStopCharge + $returnStopCharge;

// Calculate extra day charges for round trips
$extraDaysCharge = 0;
$extraDays = 0;
$returnDate = '';
if ($booking_type === 'roundtrip' && !empty($pickup_date)) {
    $returnDate = $_GET['returnDate'] ?? '';
    
    if (!empty($returnDate)) {
        $start        = new DateTime($pickup_date);
        $end          = new DateTime($returnDate);
        $tripDuration = $end->diff($start)->days;
        
        // For round trips: same day = 0 extra days, next day = 1 extra day, etc.
        if ($tripDuration > 0) {
            $extraDays = $tripDuration;
            $extraDaysCharge = $extraDays * $extraDayCharge;
        }
    }
}
// echo $booking_type;
// $booking_type= oneway;
// Get cabs for the specified route - UPDATED to include terms data
// Get cabs for the specified route - UPDATED to include terms data
$cabsQuery = $conn->prepare("
    SELECT c.*, r.distance, r.duration 
    FROM cabs c
    JOIN routes r ON c.route_id = r.id
    WHERE r.from_location_id = ? 
      AND r.to_location_id = ? 
      AND r.trip_type = ?
");
$cabsQuery->bind_param("iis", $fromLocationId, $toLocationId, $booking_type);

$cabsQuery->execute();
// print_r($cabsQuery);
$cabs = $cabsQuery->get_result();
// print_r($cabs);

// Default vehicle images mapping as a fallback
$default_vehicle_images = [
    'Sedan'           => 'images/vehicles/sedan.jpg',
    'Hatchback'       => 'images/vehicles/hatchback.jpg',
    'SUV'             => 'images/vehicles/suv.jpg',
    'Luxury'          => 'images/vehicles/luxury.jpg',
    'Mini Bus'        => 'images/vehicles/minibus.jpg',
    'Tempo Traveller' => 'images/vehicles/tempotraveller.jpg'
];

// Get distance and duration from first cab (if available)
$distance = '';
$duration = '';
if ($cabs->num_rows > 0) {
    $firstCab = $cabs->fetch_assoc();
    $distance = $firstCab['distance'];
    $duration = $firstCab['duration'];
    $cabs->data_seek(0); // Reset result pointer
}

// Fetch search values safely

$from_id     = isset($_GET['from_id']) ? intval($_GET['from_id']) : 0;
$to_id       = isset($_GET['to_id']) ? intval($_GET['to_id']) : 0;
$pickup_date = isset($_GET['pickupDate']) ? trim($_GET['pickupDate']) : '';
$pickup_time = isset($_GET['pickupTime']) ? trim($_GET['pickupTime']) : '';
$trip_type   = isset($_GET['booking_type']) ? trim($_GET['booking_type']) : '';

// आता DB मधून location ची नावं fetch करू
$from_location = '';
$to_location   = '';

if ($from_id > 0) {
    $res = $conn->query("SELECT name FROM locations WHERE id = $from_id LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $from_location = $row['name'];
    }
}

if ($to_id > 0) {
    $res = $conn->query("SELECT name FROM locations WHERE id = $to_id LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $to_location = $row['name'];
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Tourist Cab | Premium Cab Services in Mahabaleshwar</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Experience premium cab services and tour packages in Mahabaleshwar with InterCity Cab Taxi. Comfortable rides, expert drivers, and customized tours.">
    <!-- Favicon -->
    <link rel="icon" href="images/favicon.png" type="image/png">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="css/style.css">
   <style>
    /* ===== CSS VARIABLES ===== */
    :root {
        --primary: #2c3e50;
        --secondary: #e74c3c;
        --accent: #3498db;
        --light: #f8f9fa;
        --dark: #1a1a1a;
        --success: #27ae60;
        --warning: #f39c12;
        --gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        --gradient-secondary: linear-gradient(135deg, #e74c3c 0%, #f39c12 100%);
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.15);
        --border-radius: 12px;
        --transition: all 0.3s ease;
    }

    /* ===== BASE STYLES ===== */
    body {
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
        padding-top: 0;
        background-color: #ffffff;
    }

    /* ===== TOP BAR STYLES ===== */
    .topbar {
        background: var(--dark);
        color: white;
        padding: 8px 0;
        font-size: 0.9rem;
        position: relative;
        z-index: 1030;
        display: block !important;
    }

    .topbar-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: var(--transition);
    }

    .topbar-link:hover {
        color: white;
    }

    .topbar-divider {
        color: rgba(255, 255, 255, 0.5);
        margin: 0 10px;
    }

    .topbar-social-link {
        color: rgba(255, 255, 255, 0.8);
        margin-left: 12px;
        font-size: 1rem;
        transition: var(--transition);
    }

    .topbar-social-link:hover {
        color: white;
        transform: translateY(-2px);
    }

    /* ===== NAVIGATION STYLES ===== */
   .navbar {
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 10px 0;
        transition: var(--transition);
        position: sticky;
        top: 0;
        z-index: 1020;
    }

    .navbar.scrolled {
        padding: 8px 0;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
        padding: 0;
        margin: 0;
    }

    .navbar-brand img {
        max-height: 50px;
        transition: var(--transition);
    }

    .brand-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
        line-height: 1;
    }

    .brand-links a {
        font-size: 0.8rem;
        color: var(--dark);
        transition: var(--transition);
    }

    .brand-links a:hover {
        color: var(--secondary);
    }

    .nav-link {
        font-weight: 500;
        color: var(--dark);
        margin: 0 5px;
        position: relative;
        transition: var(--transition);
    }

    .nav-link:hover, .nav-link.active {
        color: var(--secondary);
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background: var(--secondary);
        transition: var(--transition);
        transform: translateX(-50%);
    }

    .nav-link:hover::after, .nav-link.active::after {
        width: 80%;
    }

    /* ===== DROPDOWN STYLES ===== */
    .navbar .dropdown-menu {
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-radius: 10px;
        padding: 15px;
        min-width: 320px;
        margin-top: 10px;
    }

    .navbar .dropdown-item {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        transition: all 0.3s;
        color: #333;
        text-decoration: none;
    }

    .navbar .dropdown-item:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
        color: #2c3e50;
    }

    .navbar .dropdown-item img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 15px;
        flex-shrink: 0; /* Prevent image shrinking */
    }

    .navbar .dropdown-item-content {
        flex: 1;
    }

    .navbar .dropdown-item-title {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 4px;
        font-size: 1rem;
    }

    .navbar .dropdown-item-desc {
        font-size: 0.85rem;
        color: #6c757d;
    }

    /* ===== DROPDOWN IMAGE SIZE FIXES ===== */

    /* Service card container fixes */
    .service-card {
        position: relative;
        margin-bottom: 20px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        /* Fixed height for consistency */
        height: 180px;
    }

    /* Service images - fixed sizing */
    .service-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        background-color: #f8f9fa; /* Fallback color while loading */
        background-size: cover;
        background-position: center;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }

    .service-card:hover .service-image {
        transform: scale(1.05);
    }

    .service-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.7));
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 20px;
        color: white;
    }

    .service-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 8px;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }

    .service-desc {
        font-size: 0.9rem;
        opacity: 0.9;
        line-height: 1.4;
    }

    .service-link {
        color: inherit;
        text-decoration: none;
        display: block;
        height: 100%;
    }

    .service-link:hover {
        color: inherit;
    }

    .dropdown-header {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
        font-size: 1.4rem;
        border-bottom: 2px solid #f8f9fa;
        padding-bottom: 10px;
    }

    /* ===== DROPDOWN LAYOUT IMPROVEMENTS ===== */
    .mega-menu {
        width: 700px;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        border: none;
        margin-top: 10px;
    }

    /* Ensure consistent grid layout */
    .mega-menu .row {
        margin-left: -10px;
        margin-right: -10px;
    }

    .mega-menu .col-lg-6,
    .mega-menu .col-md-6 {
        padding-left: 10px;
        padding-right: 10px;
    }

    /* Dropdown item content alignment */
    .navbar .dropdown-item-content {
        flex: 1;
        min-width: 0; /* Prevent content overflow */
    }

    /* Loading state */
    .service-image:not([src]) {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% {
            background-position: 200% 0;
        }
        100% {
            background-position: -200% 0;
        }
    }

    /* Animation for dropdown */
    .dropdown-menu {
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Custom button style */
    .navbar .nav-link {
        font-weight: 600;
        color: #2c3e50;
        transition: color 0.3s;
    }

    .navbar .nav-link:hover {
        color: #3498db;
    }

    .navbar .dropdown-toggle:focus {
        box-shadow: none;
    }

    /* Ensure dropdown works on hover for desktop */
    @media (min-width: 992px) {
        .navbar .nav-item.dropdown:hover .dropdown-menu {
            display: block;
        }
        
        .navbar .dropdown-menu {
            left: auto;
            right: 0;
        }
    }

    .navbar {
        padding: 1rem 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .nav-item.dropdown .dropdown-toggle::after {
        display: inline-block;
        margin-left: 0.5em;
        vertical-align: middle;
        content: "▾";
        border: none;
    }

    /* ===== BUTTON STYLES ===== */
    .btn-primary {
        background: var(--gradient);
        border: none;
        font-weight: 500;
        padding: 10px 20px;
        transition: var(--transition);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    /* ===== FOOTER STYLES ===== */
    .site-footer {
        background: var(--dark);
        color: white;
        padding: 60px 0 20px;
        margin-top: 50px;
    }

    .footer-title {
        color: white;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background: var(--secondary);
    }

    .footer-about {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: var(--transition);
        display: block;
        padding: 5px 0;
    }

    .footer-links a:hover {
        color: white;
        transform: translateX(5px);
    }

    .footer-contact {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-contact li {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        color: rgba(255, 255, 255, 0.8);
    }

    .footer-contact i {
        margin-right: 10px;
        color: var(--secondary);
        margin-top: 3px;
    }

    .footer-contact a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: var(--transition);
    }

    .footer-contact a:hover {
        color: white;
    }

    .visitor-counter {
        background: rgba(255, 255, 255, 0.1);
        padding: 10px 15px;
        border-radius: 8px;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 20px;
        margin-top: 30px;
    }

    .copyright {
        color: rgba(255, 255, 255, 0.7);
    }

    .credits a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: var(--transition);
    }

    .credits a:hover {
        color: white;
    }

    /* ===== CONTACT SIDEBAR STYLES ===== */
    .contact-sidebar {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .contact-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        box-shadow: var(--shadow-lg);
        transition: var(--transition);
        position: relative;
    }

    .contact-btn.phone {
        background: var(--success);
    }

    .contact-btn.whatsapp {
        background: #25D366;
    }

    .contact-btn.email {
        background: var(--accent);
    }

    .contact-btn:hover {
        transform: translateY(-5px);
        color: white;
    }

    /* ===== MOBILE RESPONSIVE STYLES ===== */
    @media (max-width: 991.98px) {
        /* Topbar mobile fixes */
        .topbar {
            padding: 10px 0;
        }
        
        .topbar-contact {
            text-align: center;
            margin-bottom: 8px;
        }
        
        .topbar-social {
            text-align: center;
        }
        
        .topbar-link {
            font-size: 0.85rem;
        }
        
        .topbar-divider {
            margin: 0 5px;
        }

        /* Navbar mobile styles */
        .navbar {
            padding: 8px 0;
        }
        
        .navbar-brand {
            margin-right: 0;
        }
        
        .navbar-brand img {
            max-height: 45px;
        }
        
        .brand-name {
            font-size: 1.1rem;
        }
        
        .navbar-toggler {
            border: none;
            padding: 6px 8px;
            background: var(--light);
            border-radius: 6px;
            font-size: 1rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        .navbar-toggler-icon {
            width: 20px;
            height: 20px;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2844, 62, 80, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Navbar collapse positioning */
        .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: white;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            z-index: 1020;
            padding: 15px;
            border-radius: 0 0 10px 10px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .nav-item {
            margin-bottom: 8px;
        }
        
        .nav-link {
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: block;
            text-align: center;
        }
        
        .nav-link:hover,
        .nav-link.active {
            background: var(--light);
            color: var(--secondary);
        }

        /* Brand links mobile */
        .brand-links-mobile {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        /* Dropdown mobile fixes */
        .navbar .dropdown-menu {
            display: block !important;
            position: static !important;
            float: none !important;
            width: 100% !important;
            margin: 10px 0 0 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            transform: none !important;
        }
        
        /* Mega menu mobile adjustments */
        .mega-menu {
            width: 100% !important;
            max-width: 100% !important;
            padding: 15px !important;
            margin: 10px 0 0 0 !important;
            box-shadow: none !important;
            border: 1px solid rgba(0,0,0,0.1) !important;
            border-radius: 8px !important;
            background: #f8f9fa !important;
        }
        
        /* ===== DROPDOWN IMAGE MOBILE FIXES ===== */
        /* Service cards mobile adjustments - OPTIMIZED HEIGHTS */
        .service-card {
            height: 160px; /* INCREASED from 140px for better mobile view */
            margin-bottom: 12px;
        }
        
        .service-title {
            font-size: 1.1rem; /* Slightly larger for better readability */
            margin-bottom: 6px;
        }
        
        .service-desc {
            font-size: 0.85rem; /* Slightly larger for better readability */
            line-height: 1.3;
        }
        
        .service-overlay {
            padding: 15px; /* Adjusted padding for mobile */
        }
        
        /* Dropdown items mobile - FIXED HEIGHT 100PX (INCREASED) */
        .navbar .dropdown-item img {
            width: 60px; /* Slightly increased width */
            height: 100px !important; /* INCREASED from 90px for better mobile view */
            margin-right: 12px;
            object-fit: cover; /* Ensure proper image scaling */
        }
        
        /* Fix dropdown header */
        .dropdown-header {
            font-size: 1.2rem; /* Slightly larger for mobile */
            margin-bottom: 12px;
            padding-bottom: 8px;
        }
        
        /* Ensure dropdown arrows are visible */
        .dropdown-toggle::after {
            display: inline-block !important;
        }

        /* Footer mobile adjustments */
        .site-footer {
            padding: 40px 0 20px;
        }
        
        .footer-widget {
            margin-bottom: 30px;
        }
        
        .footer-bottom {
            text-align: center;
        }
        
        .footer-bottom .row > div {
            margin-bottom: 10px;
        }

        /* Contact sidebar mobile */
        .contact-sidebar {
            right: 15px;
            bottom: 15px;
        }
        
        .contact-btn {
            width: 45px;
            height: 45px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 767.98px) {
        /* Additional mobile optimizations for dropdown */
        .mega-menu {
            padding: 12px !important;
        }
        
        .service-card {
            height: 150px; /* Slightly reduced for smaller tablets */
        }
        
        /* Ensure dropdown images maintain 100px height */
        .navbar .dropdown-item img {
            height: 100px !important;
        }
    }

    @media (max-width: 575.98px) {
        .container {
            padding-left: 10px;
            padding-right: 10px;
        }
        
        .hero-title {
            font-size: 1.4rem;
        }
        
        .hero-subtitle {
            font-size: 0.9rem;
        }
        
        .feature-item {
            font-size: 0.8rem;
        }
        
        .feature-icon {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
        }

        .navbar-brand img {
            max-height: 45px;
        }
        
        .brand-name {
            font-size: 1rem;
        }

        .contact-btn {
            width: 40px;
            height: 40px;
            font-size: 0.8rem;
        }

        .site-footer {
            padding: 30px 0 15px;
        }

        /* Mobile navbar improvements */
        .navbar-collapse {
            padding: 10px;
        }
        
        .nav-link {
            padding: 8px 12px;
            font-size: 0.9rem;
        }
        
        /* Mega menu on very small screens */
        .mega-menu {
            padding: 10px !important;
        }
        
        /* ===== DROPDOWN IMAGE SMALL SCREEN FIXES ===== */
        /* Service cards on very small screens - OPTIMIZED */
        .service-card {
            height: 140px; /* Better height for small phones */
            margin-bottom: 10px;
        }
        
        .service-title {
            font-size: 1rem;
            margin-bottom: 4px;
        }
        
        .service-desc {
            font-size: 0.8rem;
            line-height: 1.2;
        }
        
        .service-overlay {
            padding: 12px; /* Reduced padding for small screens */
        }
        
        /* Dropdown items on small screens - MAINTAIN 100PX HEIGHT */
        .navbar .dropdown-item img {
            width: 50px;
            height: 100px !important; /* Maintain 100px height on small screens */
            margin-right: 10px;
        }
        
        /* Footer text adjustments */
        .footer-title {
            font-size: 1.1rem;
        }
        
        .footer-about, .footer-links a, .footer-contact li {
            font-size: 0.85rem;
        }
    }

    /* Extra small devices (phones under 400px) */
    @media (max-width: 400px) {
        .service-card {
            height: 130px; /* Compact but still usable */
        }
        
        .service-title {
            font-size: 0.95rem;
        }
        
        .service-desc {
            font-size: 0.75rem;
        }
        
        .service-overlay {
            padding: 10px;
        }
        
        /* Maintain 100px height even on very small screens */
        .navbar .dropdown-item img {
            height: 100px !important;
        }
    }

    /* Hide navbar toggle on desktop */
    @media (min-width: 992px) {
        .navbar-toggler {
            display: none !important;
        }
        
        .navbar-collapse {
            display: flex !important;
            flex-basis: auto;
        }
    }

    /* ===== ANIMATION KEYFRAMES ===== */
    @keyframes car-drive {
        0% {
            left: -80px;
        }
        100% {
            left: 100%;
        }
    }

    @keyframes wheel-spin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes road-move {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-30px);
        }
    }

    @keyframes zoom-in-out {
        0% {
            transform: scale(1);
        }
        100% {
            transform: scale(1.05);
        }
    }

    
.route-header {
    background-color: white;
    padding: 1rem 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 4rem;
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

/* WhatsApp floating button */
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 40px;
    right: 40px;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 3px #999;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.whatsapp-float:hover {
    background-color: #128C7E;
    transform: scale(1.05);
}

/* Mobile Responsive Styles */
@media (max-width: 1200px) {
    .container {
        max-width: 100%;
        padding-left: 15px;
        padding-right: 15px;
    }
}

@media (max-width: 992px) {
    .cab-main-section {
        flex-wrap: wrap;
    }
    
    .price-section {
        flex-direction: row;
        justify-content: space-between;
        width: 100%;
        margin-top: 1rem;
        margin-left: 0;
        align-items: center;
    }
}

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
    
    /* Hide desktop call button on mobile */
    .desktop-call-btn {
        display: none;
    }
    
    .whatsapp-float {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        font-size: 24px;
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
    
    .route-header {
        top: 55px;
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
    
    .whatsapp-float {
        width: 45px;
        height: 45px;
        bottom: 15px;
        right: 15px;
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .cab-main-section {
        padding: 0.75rem;
    }
    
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
    
    .feature-item {
        width: 100%;
        justify-content: flex-start;
    }
    
    .ac-charges-info, .intermediate-charges-info, .extra-days-info {
        font-size: 0.8rem;
        padding: 0.4rem 0.6rem;
    }
}

@media (max-width: 360px) {
    .cab-title {
        font-size: 1rem;
    }
    
    .cab-subtitle {
        font-size: 0.8rem;
    }
    
    .price-current {
        font-size: 1.2rem;
    }
    
    .price-original {
        font-size: 0.85rem;
    }
    
    .btn-select-cab {
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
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
        max-height: calc(100vh - 200px);
}
    
    
    
    /* Cab slider container */
    .cab-slider-container {
        position: relative;
        width: 100%;
        margin-bottom: 10px;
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
    .route-header {
        position: relative !important;
        margin-bottom: 4rem !important;
        padding: 0.75rem 0 !important;
          bottom: 10;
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

@media (max-width: 991.98px) {
    .navbar-collapse {
        background-color: white;
        padding: 1rem;
        border-radius: 0 0 0.5rem 0.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
    }
    
    .navbar > .container {
        position: relative;
        flex-wrap: nowrap;
    }
    
    .navbar-brand {
        flex-shrink: 0;
    }
    
    .navbar-toggler {
        margin-left: auto;
    }
}
  </style>
</head>

<body>
   <!-- Top Bar - FIXED -->
    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="topbar-contact">
                        <a href="mailto:touristscab@gmail.com" class="topbar-link">
                            <i class="fas fa-envelope me-1"></i> touristscab@gmail.com
                        </a>
                        <span class="topbar-divider d-none d-md-inline">|</span>
                        <a href="tel:+919270066700" class="topbar-link">
                            <i class="fas fa-phone me-1"></i> +91 9270066700
                        </a>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="topbar-social">
                        <span class="topbar-text d-none d-md-inline">Follow us:</span>
                        <a href="#" class="topbar-social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="topbar-social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/919270066700" class="topbar-social-link" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Navigation - FIXED -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <!-- Brand/logo -->
        <a class="navbar-brand p-0 me-lg-4" href="index.php">
            <div class="d-flex align-items-center">
                <img src="images/logo cab1.jpg" alt="Tourist Cab Logo" class="img-fluid">
                <div class="brand-text ms-2 ms-lg-3">
                    <a href="index.php" class="fw-bold lh-1 text-uppercase text-decoration-none brand-name">Tourist Cab</a>
                    <div class="brand-links d-none d-lg-flex gap-2 lh-1 mt-1">
                        <a href="satara.php" class="text-decoration-none small fw-semibold">Satara</a>
                        <span class="fw-semibold">|</span>
                        <a href="mahabaleshwar.php" class="text-decoration-none small fw-semibold">Mahabaleshwar</a>
                        <span class="fw-semibold">|</span>
                        <a href="panchgani.php" class="text-decoration-none small fw-semibold">Panchagani</a>
                    </div>
                </div>
            </div>
        </a>

        <!-- Toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                
                <!-- About -->
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>

                <!-- Services with Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="services.php" id="servicesDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-concierge-bell me-1"></i> Services
                    </a>
                    <ul class="dropdown-menu mega-menu" aria-labelledby="servicesDropdown">
                        <li>
                            <div class="dropdown-header">Our Services</div>
                            <div class="row">
                                <!-- Service 1 -->
                                <div class="col-lg-6 col-md-6 mb-3">
                                    <a href="sightseeing.php" class="service-link">
                                        <div class="service-card">
                                            <img src="images/sightseeing.jpeg" 
                                                 alt="Sightseeing Tours" class="service-image">
                                            <div class="service-overlay">
                                                <div class="service-title">
                                                    <i class="fas fa-running me-2"></i>Sightseeing
                                                </div>
                                                <div class="service-desc">Explore beautiful destinations with our guided tours</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <!-- Service 2 -->
                                <div class="col-lg-6 col-md-6 mb-3">
                                        <a href="accommodation.php" class="service-link">
                                            <div class="service-card">
                                                <img src="https://img.freepik.com/free-photo/hotel-room-interior-with-bedroom-area-living-space-kitchen_1262-12288.jpg?semt=ais_hybrid&w=740&q=80" 
                                                     alt="Ellipticals" class="service-image">
                                                <div class="service-overlay">
                                                    <div class="service-title">
                                                        <i class="fas fa-walking me-2"></i>accommodation
                                                    </div>
                                                    <div class="service-desc">Your journey deserves a stay as special as your destination</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                            </div>
                        </li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link" href="vehicles.php">Vehicles</a></li>
                <li class="nav-item"><a class="nav-link" href="view packages.php">Packages</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>

            <!-- Mobile brand links - HORIZONTAL -->
            <div class="d-lg-none mt-3 pt-3 border-top">
                <div class="brand-links-mobile d-flex justify-content-center align-items-center flex-wrap gap-3">
                    <a href="satara.php" class="text-decoration-none small fw-semibold text-nowrap">Satara</a>
                    <span class="text-muted small fw-semibold">|</span>
                    <a href="mahabaleshwar.php" class="text-decoration-none small fw-semibold text-nowrap">Mahabaleshwar</a>
                    <span class="text-muted small fw-semibold">|</span>
                    <a href="panchgani.php" class="text-decoration-none small fw-semibold text-nowrap">Panchagani</a>
                </div>
            </div>

            <!-- Call button in nav menu for mobile -->
            <div class="d-lg-none mt-3">
                <a href="tel:+919270066700" class="btn btn-primary rounded-pill w-100">
                    <i class="fas fa-phone me-1"></i> +91 9270066700
                </a>
            </div>
        </div>

        <!-- Desktop call button (hidden on mobile) -->
        <div class="d-none d-lg-block ms-lg-3">
            <a href="tel:+919270066700" class="btn btn-primary rounded-pill">
                <i class="fas fa-phone me-1"></i> Call Now
            </a>
        </div>
    </div>
</nav>

  <!-- Rest of your content remains exactly the same -->
    <div class="route-header">
        <div class="container">
            <div class="d-flex align-items-center">
                <a href="index.php" class="me-2 text-decoration-none text-primary"><i class="fas fa-arrow-left"></i></a>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">Select Car</h6>
                    <div class="route-info">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="me-2"><?php echo htmlspecialchars($locations['from_location']); ?> > <?php echo htmlspecialchars($locations['to_location']); ?></span>
                            <span class="badge bg-secondary me-2"><?php echo ucfirst($booking_type); ?></span>
                            <?php if (!empty($pickup_date)): ?>
                                <span><i class="far fa-calendar-alt me-1"></i> <?php echo date('d-m-Y', strtotime($pickup_date)); ?></span>
                            <?php endif; ?>
                             <?php if (!empty($pickup_time)): ?>
                                <span class="ms-2"><i class="far fa-clock me-1"></i> <?php echo htmlspecialchars($pickup_time); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($distance) && !empty($duration)): ?>
                            <div class="mt-1 small">
                                <span class="me-3"><i class="fas fa-road me-1"></i> <?php echo $distance; ?> km</span>
                                <!-- <span><i class="fas fa-clock me-1"></i> <?php echo $duration; ?></span> -->
                            </div>
                        <?php endif; ?>
                        
                        <!-- Display intermediate stops if available -->
                        <?php if (!empty($stops) || !empty($outboundStops) || !empty($returnStops)): ?>
                            <div class="mt-2">
                                <div class="fw-medium small">
                                    <i class="fas fa-map-marker-alt me-1"></i> 
                                    Route with 
                                    <?php 
                                        $totalStops = count($stops) + count($outboundStops) + count($returnStops);
                                        echo $totalStops; 
                                    ?> stop<?php echo $totalStops > 1 ? 's' : ''; ?>
                                    
                                    <span class="stops-toggle" data-bs-toggle="collapse" data-bs-target="#stopsCollapse">
                                        <i class="fas fa-chevron-down ms-1"></i> Show stops
                                    </span>
                                </div>

                                <div class="collapse mt-1" id="stopsCollapse">
                                    <div class="intermediate-stops">
                                        <?php 
                                        $counter = 1;

                                        // DB route stops
                                        if (!empty($stops)) {
                                            foreach ($stops as $stop): ?>
                                                <div class="stop-item">
                                                    <div class="stop-number"><?php echo $counter++; ?></div>
                                                    <div class="stop-name"><?php echo htmlspecialchars($stop['name']); ?></div>
                                                </div>
                                            <?php endforeach; 
                                        }

                                        // Outbound stops (user-added)
                                        if (!empty($outboundStops)) {
                                            foreach ($outboundStops as $stopId) {
                                                // fetch stop name from DB
                                                $stmt = $conn->prepare("SELECT name FROM locations WHERE id = ? LIMIT 1");
                                                $stmt->bind_param("i", $stopId);
                                                $stmt->execute();
                                                $res = $stmt->get_result();
                                                $row = $res->fetch_assoc();
                                                $stopName = $row['name'] ?? 'Unknown Stop';
                                                ?>
                                                <div class="stop-item">
                                                    <div class="stop-number"><?php echo $counter++; ?></div>
                                                    <div class="stop-name"><?php echo htmlspecialchars($stopName); ?> <small class="text-muted">(Outbound)</small></div>
                                                </div>
                                            <?php }
                                        }

                                        // Return stops (user-added)
                                        if (!empty($returnStops)) {
                                            foreach ($returnStops as $stopId) {
                                                $stmt = $conn->prepare("SELECT name FROM locations WHERE id = ? LIMIT 1");
                                                $stmt->bind_param("i", $stopId);
                                                $stmt->execute();
                                                $res = $stmt->get_result();
                                                $row = $res->fetch_assoc();
                                                $stopName = $row['name'] ?? 'Unknown Stop';
                                                ?>
                                                <div class="stop-item">
                                                    <div class="stop-number"><?php echo $counter++; ?></div>
                                                    <div class="stop-name"><?php echo htmlspecialchars($stopName); ?> <small class="text-muted">(Return)</small></div>
                                                </div>
                                            <?php }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container pb-4">
        <?php if ($cabs->num_rows > 0): ?>
            
            
            <?php
             $cabIndex = 0;

             $adminpath = './admin/';
        while ($cab = $cabs->fetch_assoc()): 
            $cabIndex++;
            $vehicleType = $cab['vehicle_type'];

            $imagePath = $cab['vehicle_url'] ?: ($default_vehicle_images[$vehicleType] ?? './admin/images/vehicles/default.jpg');
            $imagePath = $adminpath . $imagePath;
            $hasDiscount = ($cab['discounted_rate'] > 0 && $cab['discounted_rate'] < $cab['base_rate']);
            $acCharges = $cab['ac_charges'] ?? 0;
            
            // Check if toll is included for this cab
            $tollIncluded = false;
            if (!empty($cab['inclusive_details'])) {
                $inclusions = explode(',', $cab['inclusive_details']);
                foreach ($inclusions as $inclusion) {
                    if (stripos(trim($inclusion), 'toll') !== false) {
                        $tollIncluded = true;
                        break;
                    }
                }
            }
                
                // Calculate total prices with intermediate charges and extra day charges
                $totalBaseRate = $cab['base_rate'] + $totalIntermediateCharge + $extraDaysCharge;
                $totalDiscountedRate = $cab['discounted_rate'] + $totalIntermediateCharge + $extraDaysCharge;
                
                // Get inclusions and exclusions from database
                $inclusions = !empty($cab['inclusive_details']) ? explode(',', $cab['inclusive_details']) : [];
                $exclusions = !empty($cab['exclusive_details']) ? explode(',', $cab['exclusive_details']) : [];
                
                // Generate WhatsApp message based on booking type
                if ($booking_type === 'roundtrip') {
                    $whatsapp_message = "I'd like to book a round trip cab!%0A%0A";
                    $whatsapp_message .= "Cab Type: " . urlencode($cab['vehicle_name']) . "%0A";
                    $whatsapp_message .= "From: " . urlencode($locations['from_location']) . "%0A";
                    $whatsapp_message .= "To: " . urlencode($locations['to_location']) . "%0A";
                    $whatsapp_message .= "Pickup Date: " . urlencode($pickup_date) . "%0A";
                    $whatsapp_message .= "Return Date: " . urlencode($returnDate) . "%0A";
                    $whatsapp_message .= "Total Price: ₹" . ($hasDiscount ? $totalDiscountedRate : $totalBaseRate) . "%0A";
                    $whatsapp_message .= "%0APlease confirm my round trip booking.";
                } else {
                    $whatsapp_message = "I'd like to book a one-way cab!%0A%0A";
                    $whatsapp_message .= "Cab Type: " . urlencode($cab['vehicle_name']) . "%0A";
                    $whatsapp_message .= "From: " . urlencode($locations['from_location']) . "%0A";
                    $whatsapp_message .= "To: " . urlencode($locations['to_location']) . "%0A";
                    $whatsapp_message .= "Pickup Date: " . urlencode($pickup_date) . "%0A";
                    $whatsapp_message .= "Total Price: ₹" . ($hasDiscount ? $totalDiscountedRate : $totalBaseRate) . "%0A";
                    $whatsapp_message .= "%0APlease confirm my one-way booking.";
                }
            ?>
           <div class="cab-card">
            <div class="cab-main-section">
                <div class="cab-image-wrapper">
                    <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($cab['vehicle_type']); ?>" class="cab-image">
                    <?php if ($tollIncluded): ?>
                        <div class="toll-badge">Toll Included</div>
                    <?php endif; ?>
                </div>
                    <div class="cab-info">
                        <h3 class="cab-title"><?php echo htmlspecialchars($cab['vehicle_name']); ?></h3>
                        <p class="cab-subtitle"><?php echo htmlspecialchars($cab['vehicle_type']); ?></p>
                        
                        <div class="cab-features">
                            <?php if ($acCharges > 0): ?>
                                <div class="feature-item">
                                    <i class="fas fa-snowflake feature-icon"></i>
                                    <span>Toll Included</span>
                                </div>
                            <?php endif; ?>
                            <div class="feature-item">
                                <i class="fas fa-user-friends feature-icon"></i>
                                <span><?php echo $cab['capacity'] ?? 4; ?> Seats</span>
                            </div>
                            <?php if ($hasDiscount): ?>
                                <div class="feature-item">
                                    <i class="fas fa-tag feature-icon"></i>
                                    <span>Discount</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Display AC charges information -->
                        <?php if ($acCharges > 0): ?>
                        <div class="ac-charges-info">
                            <i class="fas fa-info-circle"></i>
                            AC charges: ₹<?php echo number_format($acCharges, 2); ?> (included in total price)
                        </div>
                        <?php endif; ?>
                        
                        <!-- Display intermediate charges information -->
                        <?php if ($totalIntermediateCharge > 0): ?>
                        <div class="intermediate-charges-info">
                            <i class="fas fa-map-marker-alt"></i>
                            Intermediate stops charges: ₹<?php echo number_format($totalIntermediateCharge, 2); ?>
                            <?php if (!empty($stops)): ?>
                                <br><small>Includes <?php echo count($stops); ?> route stop(s): ₹<?php echo number_format($dbStopCharge, 2); ?></small>
                            <?php endif; ?>
                            <?php if (!empty($outboundStops)): ?>
                                <br><small>Includes <?php echo count($outboundStops); ?> outbound stop(s): ₹<?php echo number_format($outboundStopCharge, 2); ?></small>
                            <?php endif; ?>
                            <?php if (!empty($returnStops)): ?>
                                <br><small>Includes <?php echo count($returnStops); ?> return stop(s): ₹<?php echo number_format($returnStopCharge, 2); ?></small>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Display extra day charges information for round trips -->
                        <?php if ($booking_type === 'roundtrip' && $extraDaysCharge > 0): ?>
                        <div class="extra-days-info">
                            <i class="fas fa-calendar-plus"></i>
                            <?php 
                            echo $extraDays . ' extra day' . ($extraDays > 1 ? 's' : '') . ' charges: ₹' . number_format($extraDaysCharge, 2);
                            echo '<br><small>₹' . number_format($extraDayCharge, 2) . ' per extra day</small>';
                            ?>
                        </div>
                        <?php elseif ($booking_type === 'roundtrip'): ?>
                        <div class="additional-info">
                            <i class="fas fa-check-circle text-success"></i>
                            Same day return - no extra charges
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="price-section">
                        <div>
                            <?php if ($hasDiscount): ?>
                                <div class="price-details">
                                    <span class="price-original">₹<?php echo number_format($totalBaseRate, 0); ?></span>
                                    <span class="price-savings">Save ₹<?php echo number_format($totalBaseRate - $totalDiscountedRate, 0); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="price-current">₹<?php echo number_format($hasDiscount ? $totalDiscountedRate : $totalBaseRate, 0); ?></div>
                        </div>
                        <a href="https://wa.me/919763177055?text=<?php echo $whatsapp_message; ?>" class="whatsapp-btn" target="_blank">
                            <i class="fab fa-whatsapp whatsapp-icon"></i>
                        </a>
                    </div>
                </div>

                <!-- Details Section -->
                <div class="details-section">
                    <div class="details-header" data-bs-toggle="collapse" data-bs-target="#details-<?php echo $cabIndex; ?>" aria-expanded="false" aria-controls="details-<?php echo $cabIndex; ?>">
                        Details
                    </div>
                    
                    <div id="details-<?php echo $cabIndex; ?>" class="collapse">
                        <div class="details-content">
                            <div class="facility-tabs">
                                <button class="facility-tab active" data-target="inclusions-<?php echo $cabIndex; ?>">Inclusions</button>
                                <button class="facility-tab" data-target="exclusions-<?php echo $cabIndex; ?>">Exclusions</button>
                                <button class="facility-tab" data-target="terms-<?php echo $cabIndex; ?>">Terms</button>
                            </div>
                            
                            <!-- Inclusions Section -->
                            <div id="inclusions-<?php echo $cabIndex; ?>" class="facility-content active">
                                <?php if (!empty($inclusions)): ?>
                                    <?php foreach ($inclusions as $inclusion): ?>
                                    <div class="inclusion-item">
                                        <i class="fas fa-check inclusion-icon"></i>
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
                                        <i class="fas fa-times exclusion-icon"></i>
                                        <span><?php echo htmlspecialchars(trim($exclusion)); ?></span>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="no-items">No exclusions listed</div>
                                <?php endif; ?>
                            </div>

                            <!-- Terms & Conditions Section -->
                            <div id="terms-<?php echo $cabIndex; ?>" class="facility-content">
                                <?php 
                                // Get terms from database
                                $terms = [];
                                if (!empty($cab['terms_conditions'])) {
                                    if (strpos($cab['terms_conditions'], ',') !== false) {
                                        $terms = explode(',', $cab['terms_conditions']);
                                    } else {
                                        $terms = [$cab['terms_conditions']];
                                    }
                                }
                                ?>
                                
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
            <div class="no-cabs-container text-center py-5">
                <i class="fas fa-taxi fa-3x text-muted mb-3"></i>
                <h4 class="mb-3">Book this route on Whatsapp</h4>
                <p class="text-muted mb-4">We couldn't find any available cabs for this route.</p>
               

                <?php
$whatsapp_number = "919763177055"; // change to your number

$message = "Hello, I would like to book a cab.\n\n";

if ($trip_type !== '') {
    $message .= "🚗 Trip Type: $trip_type\n";
}
if ($from_location !== '') {
    $message .= "📍 From: $from_location\n";
}
if ($to_location !== '') {
    $message .= "🏁 To: $to_location\n";
}
if ($pickup_date !== '') {
    $message .= "📅 Pickup Date: $pickup_date\n";
}
if ($pickup_time !== '') {
    $message .= "⏰ Pickup Time: $pickup_time\n";
}

$message .= "\nPlease confirm availability.";
$encoded_message = urlencode($message);
?>

<a href="https://wa.me/<?= $whatsapp_number ?>?text=<?= $encoded_message ?>"
   target="_blank"
   class="btn btn-success">
   📲 Book Now on WhatsApp
</a>
    



            </div>
        <?php endif; ?>
    </div>


    <!-- Footer -->
   

    <!-- Floating Contact Button -->
    <div class="contact-sidebar">
        <a href="tel:+919763688599" class="contact-btn phone" title="Call Us">
            <i class="fas fa-phone-alt"></i>
        </a>
        <a href="https://wa.me/919763177055" target="_blank" class="contact-btn whatsapp" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="mailto:intercitycabtaxi@gmail.com" class="contact-btn email" title="Email">
            <i class="fas fa-envelope"></i>
        </a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Set current year in footer
        document.getElementById('current-year').textContent = new Date().getFullYear();
        
        // Sticky navbar on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile navigation improvements
        document.addEventListener('DOMContentLoaded', function() {
            // Close mobile menu when clicking on a link
            const navLinks = document.querySelectorAll('.nav-link');
            const navbarToggler = document.querySelector('.navbar-toggler');
            const navbarCollapse = document.querySelector('.navbar-collapse');
            
            navLinks.forEach(function(navLink) {
                navLink.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        // Close the navbar
                        navbarToggler.classList.add('collapsed');
                        navbarCollapse.classList.remove('show');
                    }
                });
            });
            
            // Set current year in footer
            document.getElementById('current-year').textContent = new Date().getFullYear();
        });
    </script>
    
<script>
   // Mobile dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            if (window.innerWidth < 992) {
                e.preventDefault();
                e.stopPropagation();
                
                const parent = this.closest('.dropdown');
                const menu = this.nextElementSibling;
                
                // Close other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(otherMenu => {
                    if (otherMenu !== menu) {
                        otherMenu.classList.remove('show');
                    }
                });
                
                // Toggle current dropdown
                menu.classList.toggle('show');
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 992) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        }
    });
});
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Facility tabs functionality
            const facilityTabs = document.querySelectorAll('.facility-tab');
            
            facilityTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const parent = this.closest('.details-content');
                    
                    // Remove active class from all tabs in this section
                    parent.querySelectorAll('.facility-tab').forEach(t => {
                        t.classList.remove('active');
                    });
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Hide all facility contents in this section
                    parent.querySelectorAll('.facility-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    
                    // Show the targeted facility content
                    document.getElementById(targetId).classList.add('active');
                });
            });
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