<?php
// Include the database connection file
require_once 'db.php';

// Get values passed from the form/URL
$triptype   = $_GET['triptype']   ?? null;
$airport_id = $_GET['airport']    ?? null;
$city_id    = $_GET['city_id']    ?? null;
$pickupDate = $_GET['pickupDate'] ?? null;
$pickupTime = $_GET['pickupTime'] ?? null;




// If pickupTime is not found, try alternative parameter names

// Initialize variables
$airports = [];
$error = '';


$airportName = '';
if ($airport_id) {
    $stmt = $conn->prepare("SELECT airport_name FROM tbl_airport WHERE id = ?");
    $stmt->bind_param("i", $airport_id);
    $stmt->execute();
    $stmt->bind_result($airportName);
    $stmt->fetch();
    $stmt->close();
}

// ----------------------
// 2. Fetch City Name
// ----------------------
$cityName = '';
if ($city_id) {
    $stmt = $conn->prepare("SELECT name FROM locations WHERE id = ?");
    $stmt->bind_param("i", $city_id);
    $stmt->execute();
    $stmt->bind_result($cityName);
    $stmt->fetch();
    $stmt->close();
}

// ----------------------
// Airport query with support for from_location OR airportName + cityName
// ----------------------
if (!empty($airportName) && !empty($cityName)) {
    // Case 2: use exact Airport + City
    $sql = "SELECT * FROM tbl_airport 
            WHERE airport_name = ? 
              AND airport_location = ?
            ORDER BY airport_name";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $airportName, $cityName);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Case 3: fallback
    $result = $conn->query("SELECT * FROM tbl_airport ORDER BY airport_name");
}


$airports = [];
while ($row = $result->fetch_assoc()) {
    $airports[] = $row;
}

// Get the first airport to display in the header
$firstAirport = !empty($airports) ? $airports[0] : null;

// Default vehicle images
$default_vehicle_images = [
    'Sedan'           => 'images/vehicles/sedan.jpg',
    'Hatchback'       => 'images/vehicles/hatchback.jpg',
    'SUV'             => 'images/vehicles/suv.jpg',
    'Luxury'          => 'images/vehicles/luxury.jpg',
    'Mini Bus'        => 'images/vehicles/minibus.jpg',
    'Tempo Traveller' => 'images/vehicles/tempotraveller.jpg'
];

// Get cab data based on the searched location
if (!empty($airport_id) && !empty($cityName)) {
    $cab_query = "SELECT * FROM tbl_airport WHERE airport_name LIKE ? and airport_location LIKE ?";
    $stmt = $conn->prepare($cab_query);
    $stmt->bind_param("ss", $airport_id, $cityName);
    $stmt->execute();
    $cabs = $stmt->get_result();
} else {
    $cabs = $conn->query("SELECT * FROM tbl_airport");
}

// Sample location data (in a real application, this would come from form inputs)
$from_location = isset($_GET['from_location']) ? $_GET['from_location'] : 'Airport';
$to_location = isset($_GET['to_location']) ? $_GET['to_location'] : 'City Center';
$pickup_date = isset($_GET['pickup_date']) ? $_GET['pickup_date'] : date('Y-m-d');
$booking_type = isset($_GET['trip_type']) ? $_GET['trip_type'] : 'Airport';

// Sample intermediate stops data
$stops = [];
$outboundStops = [];
$returnStops = [];
$totalIntermediateCharge = 0;
$dbStopCharge = 0;
$outboundStopCharge = 0;
$returnStopCharge = 0;

// Sample extra days calculation for round trips
$extraDays = 0;
$extraDayCharge = 500;
$extraDaysCharge = 0;

// Fetch search values safely
// Fetch search values safely - USE THE ORIGINAL VARIABLES FROM TOP OF FILE
$airport_id    = $_GET['airport'] ?? 0; // Use the original parameter name 'airport'
$city_id       = $_GET['city_id'] ?? 0;
$pickup_date   = $_GET['pickupDate'] ?? '';
$pickup_time   = $_GET['pickupTime'] ?? '';
$trip_type     = $_GET['triptype'] ?? ''; // Use 'triptype' instead of 'booking_type'

// Initialize locations
$from_location = '';
$to_location   = '';

// Debug: Check what values we're getting
error_log("Airport ID: " . $airport_id . " (Type: " . gettype($airport_id) . ")");
error_log("City ID: " . $city_id . " (Type: " . gettype($city_id) . ")");

// Fetch airport name from DB - SAFE VERSION
if (!empty($airport_id) && is_numeric($airport_id)) {
    $airport_id = intval($airport_id);
    $stmt = $conn->prepare("SELECT airport_name FROM tbl_airport WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $airport_id);
        $stmt->execute();
        $stmt->bind_result($from_location);
        if ($stmt->fetch()) {
            // Successfully got airport name
        }
        $stmt->close();
    }
} else {
    // If airport_id is not numeric, use it as the name directly
    $from_location = $airport_id;
}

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

// Fallback if locations are still empty
if (empty($from_location)) {
    $from_location = 'Airport';
}
if (empty($to_location)) {
    $to_location = 'City Center';
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airport Information System</title>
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
       text-decoration: none !important;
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
    
    /* Hide desktop call button on mobile */
    .desktop-call-btn {
        display: none;
    }
    
    /* Fix for route info on mobile */
    .route-info .d-flex {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .route-info .badge {
        margin-top: 0.25rem;
        margin-bottom: 0.25rem;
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
    
    /* Fix for small screens */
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

/* Additional fixes for specific elements */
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

.no-cabs-container {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: var(--card-shadow);
}

/* Fix for route header text overflow */
.route-info span {
    word-break: break-word;
}

/* Fix for image aspect ratio */
.cab-image-wrapper {
    position: relative;
}

.cab-image {
    object-fit: cover;
    width: 100%;
    height: 100%;
}

/* Fix for long vehicle names */
.cab-title {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Fix for feature items on small screens */
.feature-item {
    white-space: nowrap;
}

/* Fix for details section toggle */
.details-header {
    user-select: none;
}

/* Fix for price section alignment */
.price-section {
    min-width: 120px;
}

/* Fix for container padding on mobile */
@media (max-width: 576px) {
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }
}

/* Fix for navbar toggler alignment */
.navbar-toggler {
    border: none;
    padding: 0.25rem 0.5rem;
}

/* Fix for navbar brand alignment */
.navbar-brand {
    display: flex;
    align-items: center;
}

/* Fix for route header on mobile */
@media (max-width: 768px) {
    .route-header .container {
        padding-left: 15px;
        padding-right: 15px;
    }
}

/* Fix for WhatsApp button alignment */
.whatsapp-btn {
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Fix for facility tabs scrolling */
.facility-tabs {
    -webkit-overflow-scrolling: touch;
}

/* Fix for no cabs container */
.no-cabs-container {
    margin-top: 2rem;
    margin-bottom: 2rem;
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
    .route-header {
        position: relative !important;
        margin-bottom: 4rem !important;
        padding: 0.75rem 0 !important;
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


 <div class="route-header">
    <div class="container">
        <div class="d-flex align-items-center">
            <a href="index.php" class="me-2 text-decoration-none text-primary"><i class="fas fa-arrow-left"></i></a>
            <div class="flex-grow-1">
                <h6 class="mb-1 fw-bold">Select Car</h6>
                <div class="route-info">
                    <div class="d-flex flex-wrap align-items-center">
                        <?php 
                        // Determine what to display based on trip type
                        if ($triptype === 'drop' && !empty($cityName)): 
                            // For drop trips: User pickup location -> Airport
                            ?>
                            <span class="me-2"><?php echo htmlspecialchars($cityName); ?> > <?php echo htmlspecialchars($airport_id); ?></span>
                        <?php elseif ($triptype === 'pickup' && !empty($cityName)): 
                            // For pickup trips: Airport -> User destination
                            ?>
                            <span class="me-2"><?php echo htmlspecialchars($airport_id); ?> > <?php echo htmlspecialchars($cityName); ?></span>
                        <?php elseif ($firstAirport): 
                            // Fallback to original display
                            ?>
                            <span class="me-2"><?php echo htmlspecialchars($firstAirport['airport_name']); ?> > <?php echo htmlspecialchars($firstAirport['airport_location']); ?></span>
                        <?php else: 
                            // Final fallback
                            ?>
                            <span class="me-2"><?php echo htmlspecialchars($from_location); ?> > <?php echo htmlspecialchars($to_location); ?></span>
                        <?php endif; ?>
                        
                        <span class="badge bg-secondary me-2"><?php echo ucfirst($booking_type); ?></span>
                        <?php if (!empty($pickup_date)): ?>
                            <span><i class="far fa-calendar-alt me-1"></i> <?php echo date('d-m-Y', strtotime($pickup_date)); ?></span>
                        <?php endif; ?>
                         <?php if (!empty($pickupTime)): ?>
                            <span class="ms-2"><i class="far fa-clock me-1"></i> <?php echo htmlspecialchars($pickupTime); ?></span>
                            <?php endif; ?>
                    </div>
                    <?php if (!empty($distance) && !empty($duration)): ?>
                        <div class="mt-1 small">
                            <span class="me-3"><i class="fas fa-road me-1"></i> <?php echo $distance; ?> km</span>
                            <span><i class="fas fa-clock me-1"></i> <?php echo $duration; ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="container pb-4">
        <?php 
       

        if ($cabs && $cabs->num_rows > 0): ?>
            <?php if ($booking_type === 'roundtrip'): ?>
            <div class="roundtrip-note">
                <i class="fas fa-info-circle"></i>
                <strong>Note:</strong> For round trips exceeding the third day, an additional 50 km per day will be charged.
            </div>
            <?php endif; ?>
            
            <?php
          
                $cabIndex = 0;
   $adminpath = './admin/';
        while ($cab = $cabs->fetch_assoc()): 
            $cabIndex++;
            $vehicleType = $cab['vehicle_type'];

            $imagePath = $cab['vehicle_image'] ?: ($default_vehicle_images[$vehicleType] ?? './admin/uploads/airport/vehicle/default.jpg');
            $imagePath = $adminpath . $imagePath;
                $hasDiscount = (isset($cab['discounted_rate']) && isset($cab['base_rate']) && $cab['discounted_rate'] < $cab['base_rate']);
                $acCharges = isset($cab['ac_charges']) ? $cab['ac_charges'] : 0;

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
                $totalBaseRate = (isset($cab['base_rate']) ? $cab['base_rate'] : 0) + $totalIntermediateCharge + $extraDaysCharge;
                $totalDiscountedRate = (isset($cab['discounted_rate']) ? $cab['discounted_rate'] : 0) + $totalIntermediateCharge + $extraDaysCharge;
                
                // Get inclusions and exclusions from database
                $inclusions = !empty($cab['inclusive_details']) ? explode(',', $cab['inclusive_details']) : [];
                $exclusions = !empty($cab['exclusive_details']) ? explode(',', $cab['exclusive_details']) : [];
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
                         <?php
    // ✅ Fix pickup & drop text dynamically
    if (!empty($airport_id) && !empty($cityName)) {
        if ($triptype === 'drop') {
            // Drop: City → Airport
            $from_location = $cityName;
            $to_location   = $airport_id;
        } elseif ($triptype === 'pickup') {
            // Pickup: Airport → City
            $from_location = $airport_id;
            $to_location   = $cityName;
        }
    }
    ?>
                          <!-- ✅ WhatsApp Enquiry Button -->
    <a href="https://wa.me/919763177055?text=<?php echo urlencode(
        "I'd like to book a cab!\n\n" .
        "Cab Type: " . $cab['vehicle_name'] . "\n" .
        "From: " . $from_location . "\n" .
        "To: " . $to_location . "\n" .
        "Pickup Date: " . $pickup_date . "\n" .
        "Total Price: ₹" . ($hasDiscount ? $totalDiscountedRate : $totalBaseRate) .
        "\n\nPlease confirm my booking."
    ); ?>" class="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp whatsapp-icon"></i> 
    </a>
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
                
<a href="https://wa.me/919763177055?text=<?php echo urlencode(
    "I'd like to book a cab!\n\n" .
    
    "From: " . $from_location . "\n" .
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
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const facilityTabs = document.querySelectorAll('.facility-tab');
            
            facilityTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const container = this.closest('.details-content');
                    
                    // Remove active class from all tabs and content
                    container.querySelectorAll('.facility-tab').forEach(t => t.classList.remove('active'));
                    container.querySelectorAll('.facility-content').forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked tab and target content
                    this.classList.add('active');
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