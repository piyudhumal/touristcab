<?php 
include 'db.php';

$today = date("Y-m-d");

$sql = "SELECT * FROM visitor_counter WHERE visit_date = '$today'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $conn->query("UPDATE visitor_counter SET visits = visits + 1 WHERE visit_date = '$today'");
} else {
    $conn->query("INSERT INTO visitor_counter (visit_date, visits) VALUES ('$today', 1)");
}

$total_sql = "SELECT SUM(visits) AS total FROM visitor_counter";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_visitors = str_pad($total_row['total'], 6, "0", STR_PAD_LEFT);

// Get trip type filter if set
$trip_filter = isset($_GET['trip_type']) && in_array($_GET['trip_type'], ['oneway', 'roundtrip']) ? $_GET['trip_type'] : '';

// Fetch top routes for display on homepage - SIMPLIFIED QUERY
$top_routes_query = "
    SELECT 
        r.*, 
        f.name as from_name, 
        t.name as to_name,
        (SELECT COUNT(*) FROM cabs c WHERE c.route_id = r.id AND c.is_active = 1) as cab_count,
        (SELECT MIN(base_rate) FROM cabs c WHERE c.route_id = r.id AND c.is_active = 1) as starting_price
    FROM routes r
    JOIN locations f ON r.from_location_id = f.id
    JOIN locations t ON r.to_location_id = t.id
    WHERE r.is_top_route = 1
";

// Add trip type filter if selected
if (!empty($trip_filter)) {
    $top_routes_query .= " AND r.trip_type = '" . mysqli_real_escape_string($conn, $trip_filter) . "'";
}

$top_routes_query .= " ORDER BY r.display_order ASC, r.created_at DESC LIMIT 10";

$top_routes_result = mysqli_query($conn, $top_routes_query);
$top_routes = [];

if ($top_routes_result) {
    while ($row = mysqli_fetch_assoc($top_routes_result)) {
        $top_routes[] = $row;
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

      :root {
            --primary-color: #e74c3c;
            --secondary-color: #f39c12;
            --dark-color: #000000;
            --light-color: #ecf0f1;
            --text-color: #bdc3c7;
            --accent-color: #3498db;
            --card-bg: #1a1a1a;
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

    .mega-menu {
        width: 700px;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        border: none;
        margin-top: 10px;
    }

    .service-card {
        position: relative;
        margin-bottom: 20px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 180px;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }

    .service-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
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

    /* ===== MOBILE DROPDOWN FIXES ===== */
    @media (max-width: 991.98px) {
        /* Fix navbar collapse positioning */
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
        
        /* Ensure dropdown menus are visible */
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
        
        /* Service cards adjustments */
        .service-card {
            height: 120px;
            margin-bottom: 10px;
        }
        
        .service-title {
            font-size: 1rem;
        }
        
        .service-desc {
            font-size: 0.8rem;
        }
        
        /* Dropdown items styling */
        .navbar .dropdown-item {
            padding: 12px 15px;
            margin-bottom: 5px;
            background: rgba(0,0,0,0.03);
            border-radius: 8px;
        }
        
        .navbar .dropdown-item img {
            width: 50px;
            height: 50px;
            margin-right: 12px;
        }
        
        /* Fix dropdown header */
        .dropdown-header {
            font-size: 1.1rem;
            margin-bottom: 10px;
            padding-bottom: 8px;
        }
        
        /* Ensure dropdown arrows are visible */
        .dropdown-toggle::after {
            display: inline-block !important;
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

    /* Mobile navbar styles */
    @media (max-width: 991.98px) {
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

        .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: white;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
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

        /* Horizontal brand links for mobile */
        .brand-links-mobile {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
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



    /* ===== HERO SECTION STYLES ===== */
    .hero-section {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        padding: 40px 0 0;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('images/cars image.png') center/cover no-repeat;
        opacity: 0.25;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        padding-bottom: 20px;
    }

    /* FIXED: Title bold and subtitle normal with reduced gap */
    .hero-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .hero-subtitle {
        font-size: 1rem;
        font-weight: 400;
        margin-bottom: 20px;
        opacity: 0.9;
    }

    .hero-features {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 20px;
        justify-content: center;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .feature-icon {
        background: rgba(255, 255, 255, 0.2);
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    /* ===== BOOKING FORM STYLES ===== */
    .full-width-booking-section {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        border-top: 3px solid rgba(255, 255, 255, 0.4);
        padding: 20px 0;
        margin-top: 0;
        position: relative;
        z-index: 10;
        box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
    }

    .full-width-booking-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 15px;
    }

    .booking-form-highlight {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        padding: 20px;
        border: 2px solid transparent;
        background-clip: padding-box;
        position: relative;
        transition: var(--transition);
    }

    .booking-form-highlight::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 14px;
        z-index: -1;
        opacity: 0.8;
        transition: var(--transition);
    }

    .booking-form-highlight:hover::before {
        opacity: 1;
    }

    .form-title {
        text-align: center;
        margin-bottom: 15px;
        color: var(--primary);
        font-weight: 700;
        font-size: 1.3rem;
        position: relative;
    }

    .form-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 3px;
        background: var(--secondary);
        border-radius: 2px;
    }

    /* Mobile booking form adjustments */
    @media (max-width: 767.98px) {
        .booking-form-highlight {
            padding: 15px;
        }
        
        .form-title {
            font-size: 1.1rem;
            margin-bottom: 12px;
        }
        
        .form-control, .form-select {
            padding: 10px 12px;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .btn {
            padding: 10px 15px;
            font-size: 0.9rem;
        }
    }

    /* ===== SECTION TITLE STYLES ===== */
    .section-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .subheading {
        display: inline-block;
        color: var(--secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        position: relative;
        font-size: 0.9rem;
    }

    .subheading::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 35px;
        height: 2px;
        background: var(--secondary);
    }

    /* FIXED: Section title bold and subtitle normal with reduced gap */
    .section-title h2 {
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 8px;
        font-size: 1.8rem;
    }

    .section-title p {
        color: black;
        font-weight: 400;
        max-width: 600px;
        margin: 0 auto;
        font-size: 0.95rem;
    }

    /* ===== TOP ROUTES SECTION STYLES ===== */
    .top-routes-section {
        padding: 50px 0;
        position: relative;
        background: 
            linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.6)),
            url('images/cars image.png') center center/cover no-repeat fixed;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .route-card {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        transition: var(--transition);
        overflow: hidden;
        height: 100%;
        margin-bottom: 20px;
    }

    .route-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .top-route-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: var(--warning);
        color: white;
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 500;
        z-index: 1;
    }

    .route-badge {
        font-size: 0.75rem;
    }

    .route-title {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 12px;
        font-size: 1.1rem;
    }

    .route-info {
        margin-bottom: 12px;
    }

    .route-info-item {
        display: flex;
        align-items: center;
        margin-bottom: 6px;
        color: #6c757d;
        font-size: 0.85rem;
    }

    .route-info-item i {
        margin-right: 6px;
        width: 14px;
        color: var(--accent);
        font-size: 0.8rem;
    }

    .pricing-box {
        background: var(--light);
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 12px;
    }

    .price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
    }

    .price-label {
        font-size: 0.75rem;
        color: #6c757d;
    }

    .availability-badge {
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 0.75rem;
    }

    .route-actions {
        margin-top: 12px;
    }

    .btn-view-cabs {
        background: var(--primary);
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        transition: var(--transition);
        font-size: 0.85rem;
    }

    .btn-view-cabs:hover {
        background: #1a252f;
        color: white;
    }

    .btn-whatsapp {
        background: #25D366;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        font-size: 0.85rem;
    }

    .btn-whatsapp:hover {
        background: #128C7E;
        color: white;
    }

    .btn-view-all {
        background: var(--primary);
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .btn-view-all:hover {
        background: #1a252f;
        color: white;
        transform: translateY(-3px);
    }

    .filter-tabs .btn {
        border-radius: 25px;
        margin: 0 3px 5px;
        padding: 8px 15px;
        font-size: 0.85rem;
    }

    .filter-tabs .btn.active {
        background: var(--primary);
        color: white;
    }

    .no-routes-container {
        text-align: center;
        padding: 40px 15px;
    }

    .no-routes-icon {
        font-size: 3rem;
        color: #ddd;
        margin-bottom: 15px;
    }

    /* ===== CAR ANIMATION SECTION STYLES ===== */
    .main-container {
        display: flex;
        flex: 1;
        padding: 30px 15px;
        gap: 30px;
        max-width: 1400px;
        margin: 0 auto;
        width: 100%;
    }

    .image-section {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .content-section {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 15px;
    }

    .image-container {
        position: relative;
        width: 100%;
        height: 300px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .car-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        animation: zoom-in-out 8s infinite alternate;
    }

    .road {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 25%;
        background: #333;
        z-index: 1;
    }

    .road-line {
        position: absolute;
        top: 50%;
        left: 0;
        width: 100%;
        height: 8px;
        background: repeating-linear-gradient(
            90deg,
            yellow,
            yellow 15px,
            transparent 15px,
            transparent 30px
        );
        animation: road-move 2s linear infinite;
    }

    .car {
        position: absolute;
        bottom: 12%;
        left: -80px;
        width: 100px;
        height: 50px;
        background: linear-gradient(to right, #ff416c, #ff4b2b);
        border-radius: 8px 15px 4px 4px;
        z-index: 2;
        animation: car-drive 10s linear infinite;
    }

    .car::before {
        content: '';
        position: absolute;
        top: -12px;
        left: 8px;
        width: 35px;
        height: 16px;
        background: linear-gradient(to right, #ff416c, #ff4b2b);
        border-radius: 4px 4px 0 0;
    }

    .car-window {
        position: absolute;
        top: -8px;
        left: 12px;
        width: 25px;
        height: 12px;
        background: #87CEEB;
        border-radius: 2px;
    }

    .wheel {
        position: absolute;
        bottom: -8px;
        width: 16px;
        height: 16px;
        background: #222;
        border-radius: 50%;
        animation: wheel-spin 1s linear infinite;
    }

    .wheel-front {
        left: 12px;
    }

    .wheel-back {
        right: 12px;
    }

    .wheel::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 6px;
        height: 6px;
        background: #fff;
        border-radius: 50%;
    }

    .content-section h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 15px;
        line-height: 1.2;
    }

    .content-section p {
        font-size: 0.95rem;
        color: #6c757d;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .feature-icon {
        width: 45px;
        height: 45px;
        background: var(--gradient);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .feature-text h3 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 4px;
    }

    .feature-text p {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 0;
        line-height: 1.4;
    }

    .cta-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-book-now {
        background: var(--gradient);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .btn-book-now:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        color: white;
    }

    .btn-learn-more {
        background: transparent;
        color: var(--primary);
        border: 2px solid var(--primary);
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .btn-learn-more:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-3px);
    }

    /* ===== PACKAGES SECTION STYLES ===== */
    .packages-section {
        padding: 50px 0;
        position: relative;
        background: 
            linear-gradient(rgba(255, 255, 255, 0.4), rgba(255, 255, 255, 0.5)),
            url('images/cars image.png') center center/cover no-repeat;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .package-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        height: 100%;
        margin-bottom: 20px;
    }

    .package-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }

    .package-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 200px;
    }

    .package-img {
        height: 100%;
        background-size: cover;
        background-position: center;
        transition: var(--transition);
    }

    .package-card:hover .package-img {
        transform: scale(1.1);
    }

    .package-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
    }

    .package-duration {
        position: absolute;
        bottom: 12px;
        left: 12px;
        background: var(--secondary);
        color: white;
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .package-body {
        padding: 15px;
    }

    .package-title {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 12px;
        font-size: 1.1rem;
    }

    .btn-view-details {
        background: transparent;
        border: 1px solid var(--primary);
        color: var(--primary);
        padding: 6px 15px;
        border-radius: 25px;
        font-weight: 500;
        transition: var(--transition);
        text-decoration: none;
        display: inline-block;
        font-size: 0.85rem;
    }

    .btn-view-details:hover {
        background: var(--primary);
        color: white;
    }

    .btn-enquire {
        background: var(--secondary);
        color: white;
        padding: 6px 15px;
        border-radius: 25px;
        font-weight: 500;
        transition: var(--transition);
        text-decoration: none;
        display: inline-block;
        font-size: 0.85rem;
    }

    .btn-enquire:hover {
        background: #c0392b;
        color: white;
        transform: translateY(-2px);
    }

    /* ===== ABOUT SECTION STYLES ===== */
    .about-section {
        padding: 50px 0;
        position: relative;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    .about-img {
        height: 100%;
        min-height: 400px;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .about-content {
        padding: 20px;
    }

    .about-content h3 {
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 15px;
        font-size: 1.5rem;
    }

    .about-content p {
        color: #6c757d;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }

    .feature-box {
        background: var(--light);
        padding: 15px;
        border-radius: var(--border-radius);
        margin-bottom: 15px;
        transition: var(--transition);
        border-left: 4px solid var(--accent);
    }

    .feature-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
        background-color: white;
    }

    .feature-icon {
        font-size: 1.8rem;
        color: var(--accent);
        margin-bottom: 12px;
    }

    /* ===== SERVICE CARDS STYLES ===== */
    .service-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        height: 100%;
        margin-bottom: 20px;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }

    .card-image {
        height: 160px;
        overflow: hidden;
    }

    .card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .service-card:hover .card-image img {
        transform: scale(1.1);
    }

    .card-header {
        padding: 15px 15px 0;
    }

    .card-header h2 {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 0;
    }

    .card-body {
        padding: 15px;
    }

    .card-body p {
        color: #6c757d;
        margin-bottom: 12px;
        font-size: 0.9rem;
    }

    .card-body ul {
        padding-left: 18px;
        margin-bottom: 12px;
    }

    .card-body li {
        color: #6c757d;
        margin-bottom: 4px;
        font-size: 0.85rem;
    }

    .features {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .features span {
        background: var(--light);
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 0.8rem;
        color: var(--primary);
    }

    /* ===== VEHICLE SECTION STYLES ===== */
    .vehicle-section {
        padding: 50px 0;
        background: var(--light);
    }

    .vehicle-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        margin-bottom: 20px;
    }

    .vehicle-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }

    .vehicle-image {
        height: 250px;
        background-size: cover;
        background-position: center;
        transition: var(--transition);
        cursor: pointer;
    }

    .vehicle-card:hover .vehicle-image {
        transform: scale(1.05);
    }

    .vehicle-info {
        padding: 15px;
    }

    .vehicle-info h3 {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 8px;
        font-size: 1.1rem;
    }

    .vehicle-details {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .passenger-info {
        color: #6c757d;
        font-size: 0.85rem;
    }

    .btn-book {
        background: var(--gradient);
        color: white;
        padding: 8px 15px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .btn-book:hover {
        color: white;
        transform: translateY(-3px);
        box-shadow: var(--shadow);
    }

    .btn-book .arrow {
        margin-left: 5px;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .btn-book:hover .arrow {
        transform: translateX(5px);
    }

    /* ===== TESTIMONIALS STYLES ===== */
    .testimonial-section {
        padding: 50px 0;
        position: relative;
        overflow: hidden;
        background: var(--light);
    }

    .testimonial-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
        background-size: cover;
        background-position: center;
        opacity: 0.1;
        z-index: -1;
    }

    .testimonial-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .testimonial-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(to bottom, var(--primary), var(--secondary));
    }

    .testimonial-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .testimonial-card .stars {
        color: #ffc107;
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .testimonial-card p {
        font-style: italic;
        line-height: 1.6;
        margin-bottom: 20px;
        position: relative;
        color: var(--dark);
        font-size: 0.9rem;
    }

    .testimonial-card p::before {
        content: '"';
        font-size: 3rem;
        color: rgba(44, 62, 80, 0.1);
        position: absolute;
        top: -15px;
        left: -8px;
        font-family: Georgia, serif;
    }

    .user-info {
        display: flex;
        align-items: center;
    }

    .user-img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-size: cover;
        background-position: center;
        border: 2px solid var(--primary);
        margin-right: 12px;
        flex-shrink: 0;
    }

    .user-details .name {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 3px;
        font-size: 0.95rem;
    }

    .user-details .position {
        color: var(--primary);
        font-size: 0.8rem;
    }

    .testimonial-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--accent);
        color: white;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* ===== CONTACT SECTION STYLES ===== */
    .contact-section {
        padding: 50px 0;
    }

    .contact-info-box {
        text-align: center;
        padding: 20px 15px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        transition: var(--transition);
        height: 100%;
    }

    .contact-info-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .contact-icon {
        font-size: 2.2rem;
        color: var(--accent);
        margin-bottom: 15px;
    }

    .contact-info-box h3 {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 12px;
        font-size: 1.1rem;
    }

    .contact-info-box p {
        color: #6c757d;
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .contact-info-box a {
        color: #6c757d;
        text-decoration: none;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .contact-info-box a:hover {
        color: var(--accent);
    }

   

    /* ===== FLOATING CONTACT STYLES ===== */
    .contact-sidebar {
        position: fixed;
        right: 15px;
        bottom: 15px;
        z-index: 1000;
    }

    .contact-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        color: white;
        font-size: 1.1rem;
        margin-bottom: 8px;
        box-shadow: var(--shadow);
        transition: var(--transition);
        text-decoration: none;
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

    /* ===== FULLSCREEN MODAL STYLES ===== */
    .fullscreen-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 1100;
        align-items: center;
        justify-content: center;
    }

    .fullscreen-image {
        max-width: 90%;
        max-height: 90%;
        border-radius: 8px;
    }

    .close-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        color: white;
        font-size: 35px;
        cursor: pointer;
        transition: var(--transition);
    }

    .close-btn:hover {
        color: var(--secondary);
    }

    /* ===== ANIMATION CLASSES ===== */
    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .fade-in.appear {
        opacity: 1;
        transform: translateY(0);
    }

    .fade-in-left {
        opacity: 0;
        transform: translateX(-50px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .fade-in-left.appear {
        opacity: 1;
        transform: translateX(0);
    }

    .fade-in-right {
        opacity: 0;
        transform: translateX(50px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .fade-in-right.appear {
        opacity: 1;
        transform: translateX(0);
    }

    .fade-in-up {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .fade-in-up.appear {
        opacity: 1;
        transform: translateY(0);
    }

    .zoom-in {
        opacity: 0;
        transform: scale(0.9);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .zoom-in.appear {
        opacity: 1;
        transform: scale(1);
    }

    /* ===== VISITOR COUNTER STYLES ===== */
    .visitor-counter {
        background: rgba(255, 255, 255, 0.1);
        padding: 8px 12px;
        border-radius: 6px;
        border-left: 4px solid var(--accent);
    }

    .visitor-counter i {
        color: var(--accent);
        font-size: 1.1rem;
    }

    #visitor-count {
        color: var(--accent);
        font-size: 1rem;
        font-weight: 600;
    }

    /* ===== REVIEW FORM STYLES ===== */
    .add-review-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        margin-top: 30px;
    }

    .add-review-section h3 {
        color: var(--dark);
        margin-bottom: 15px;
        font-weight: 700;
        font-size: 1.3rem;
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 12px;
        font-size: 0.9rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
    }

    .rating-stars {
        display: flex;
        margin-bottom: 12px;
        justify-content: center;
    }

    .rating-stars .star {
        font-size: 1.3rem;
        color: #ddd;
        cursor: pointer;
        margin-right: 3px;
        transition: color 0.2s;
    }

    .rating-stars .star.active {
        color: #ffc107;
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

    /* ===== MOBILE RESPONSIVE STYLES ===== */
    @media (max-width: 991.98px) {
        .main-container {
            flex-direction: column;
            padding: 20px 15px;
            gap: 25px;
        }
        
        .image-section, .content-section {
            width: 100%;
        }
        
        .content-section h1 {
            font-size: 1.5rem;
            text-align: center;
        }
        
        .features-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .cta-buttons {
            justify-content: center;
        }
        
        .hero-title {
            font-size: 1.8rem;
        }
        
        .section-title h2 {
            font-size: 1.5rem;
        }

        /* Topbar mobile fixes */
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

        /* Brand links mobile */
        .brand-links-mobile {
            flex-direction: column;
            gap: 8px !important;
            text-align: center;
        }

        /* Filter tabs mobile */
        .filter-tabs .btn {
            margin-bottom: 8px;
            width: 100%;
        }

        /* Route actions mobile */
        .route-actions {
            flex-direction: column;
        }
        
        .btn-view-cabs, .btn-whatsapp {
            width: 100%;
            margin-bottom: 8px;
        }

        /* Mobile menu close fix */
        .navbar-collapse.show {
            display: block !important;
        }
    }

    @media (max-width: 767.98px) {
        .hero-title {
            font-size: 1.6rem;
        }
        
        .section-title h2 {
            font-size: 1.3rem;
        }
        
        .content-section h1 {
            font-size: 1.4rem;
        }
        
        .cta-buttons {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-book-now, .btn-learn-more {
            width: 100%;
            justify-content: center;
            text-align: center;
        }

        .hero-section {
            padding: 30px 0 0;
        }

        .image-container {
            height: 250px;
        }

        .car {
            width: 80px;
            height: 40px;
            bottom: 10%;
        }

        .car::before {
            top: -10px;
            left: 6px;
            width: 30px;
            height: 12px;
        }

        .car-window {
            top: -6px;
            left: 10px;
            width: 20px;
            height: 10px;
        }

        .wheel {
            width: 14px;
            height: 14px;
            bottom: -6px;
        }

        .wheel-front {
            left: 10px;
        }

        .wheel-back {
            right: 10px;
        }

        .road-line {
            height: 6px;
        }

        /* Footer mobile adjustments */
        .footer-widget {
            margin-bottom: 25px;
        }

        .footer-bottom {
            text-align: center;
        }

        .footer-bottom .row > div {
            margin-bottom: 10px;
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
            font-size: 1rem;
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
                        <a href="mailto:intercitycabtaxi@gmail.com" class="topbar-link">
                            <i class="fas fa-envelope me-1"></i> touristscab@gmail.com
                        </a>
                        <span class="topbar-divider d-none d-md-inline">|</span>
                        <a href="tel:+919763177055" class="topbar-link">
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
                        <a href="panchgani.php" class="text-decoration-none small fw-semibold">Panchgani</a>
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
                    <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button"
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
                                                 alt="Sightseeing" class="service-image">
                                            <div class="service-overlay">
                                                <div class="service-title">
                                                    <i class="fas fa-binoculars me-2"></i>Sightseeing
                                                </div>
                                                <div class="service-desc">Explore popular attractions with our guided sightseeing tours</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <!-- Service 2 -->
                                <div class="col-lg-6 col-md-6 mb-3">
                                    <a href="accommodation.php" class="service-link">
                                        <div class="service-card">
                                            <img src="https://img.freepik.com/free-photo/hotel-room-interior-with-bedroom-area-living-space-kitchen_1262-12288.jpg?semt=ais_hybrid&w=740&q=80" 
                                                 alt="Accommodation" class="service-image">
                                            <div class="service-overlay">
                                                <div class="service-title">
                                                    <i class="fas fa-hotel me-2"></i>Accommodation
                                                </div>
                                                <div class="service-desc">Comfortable stays with our accommodation services</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <!-- Service 3 -->
                                <div class="col-lg-6 col-md-6 mb-3">
                                    <!-- <a href="services.php" class="service-link">
                                        <div class="service-card">
                                            <img src="images/cars image.png" 
                                                 alt="Intercity Travel" class="service-image">
                                            <div class="service-overlay">
                                                <div class="service-title">
                                                    <i class="fas fa-route me-2"></i>Intercity Travel
                                                </div>
                                                <div class="service-desc">Comfortable point-to-point cab services between cities</div>
                                            </div>
                                        </div>
                                    </a>
                                </div> -->
                                
                               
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

    <!-- Hero Section with Enhanced Full-Width Booking Form -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="hero-content text-center">
                        <!-- FIXED: Title bold and subtitle normal with reduced gap -->
                        <h1 class="hero-title">Your Journey, Our Priority</h1>
                        <p class="hero-subtitle">Experience premium cab services with safety, comfort and reliability. Book your ride in just a few clicks!</p>
                        <div class="hero-features justify-content-center">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fa fa-shield"></i>
                                </div>
                                <span>Safe & Secure</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fa fa-clock-o"></i>
                                </div>
                                <span>On-Time Service</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fa fa-dollar"></i>
                                </div>
                                <span>Best Prices</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Enhanced Full-Width Booking Form -->
        <div class="full-width-booking-section">
            <div class="full-width-booking-container">
                <div class="booking-form-highlight">
                    <h3 class="form-title">Book Your Ride Now</h3>
                    <?php include 'fragment.php'; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Routes Section -->
    <section class="top-routes-section py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <!-- FIXED: Section title bold and subtitle normal with reduced gap -->
                    <h2 class="section-title fw-bold fade-in"><i class="fas fa-fire me-2 text-warning"></i>Top Routes</h2>
                    <p class="section-subtitle fade-in">Most popular routes with best prices</p>
                </div>
            </div>

            <!-- Trip Type Filter -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="text-center">
                        <div class="btn-group filter-tabs" role="group">
                            <a href="index.php" class="btn btn-outline-primary <?= empty($trip_filter) ? 'active' : '' ?>">
                                <i class="fas fa-road me-1"></i> All Routes
                            </a>
                            <a href="index.php?trip_type=oneway" class="btn btn-outline-primary <?= $trip_filter === 'oneway' ? 'active' : '' ?>">
                                <i class="fas fa-arrow-right me-1"></i> One Way
                            </a>
                            <a href="index.php?trip_type=roundtrip" class="btn btn-outline-primary <?= $trip_filter === 'roundtrip' ? 'active' : '' ?>">
                                <i class="fas fa-exchange-alt me-1"></i> Round Trip
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($top_routes)): ?>
                <div class="row">
                    <?php foreach ($top_routes as $route): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card route-card h-100 <?= $route['trip_type'] === 'roundtrip' ? 'roundtrip' : '' ?> fade-in">
                                <?php if ($route['display_order'] > 0): ?>
                                    <div class="top-route-badge">
                                        <i class="fas fa-crown me-1"></i> #<?= $route['display_order'] ?> Top Route
                                    </div>
                                <?php else: ?>
                                    <div class="top-route-badge">
                                        <i class="fas fa-crown me-1"></i> Top Route
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <span class="badge <?= $route['trip_type'] === 'roundtrip' ? 'bg-success' : 'bg-primary' ?> route-badge">
                                            <i class="fas <?= $route['trip_type'] === 'roundtrip' ? 'fa-exchange-alt' : 'fa-arrow-right' ?> me-1"></i>
                                            <?= ucfirst($route['trip_type']) ?>
                                        </span>
                                    </div>
                                    
                                    <h5 class="route-title">
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                        <?= htmlspecialchars($route['from_name']) ?> 
                                        <i class="fas fa-arrow-right mx-2 text-muted small"></i>
                                        <?= htmlspecialchars($route['to_name']) ?>
                                    </h5>
                                    
                                    <div class="route-info mb-3">
                                        <div class="route-info-item">
                                            <i class="fas fa-road"></i>
                                            <span><?= number_format($route['distance'], 1) ?> km</span>
                                        </div>
                                        <div class="route-info-item">
                                            <i class="fas fa-clock"></i>
                                            <span><?= htmlspecialchars($route['duration']) ?></span>
                                        </div>
                                        
                                        <!-- Pricing Information -->
                                        <div class="pricing-box">
                                            <?php if ($route['cab_count'] > 0 && $route['starting_price'] > 0): ?>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <div>
                                                        <div class="price">₹<?= number_format($route['starting_price'], 2) ?></div>
                                                        <div class="price-label">Starting price</div>
                                                    </div>
                                                    <span class="availability-badge bg-success text-white">
                                                        <i class="fas fa-car me-1"></i> <?= $route['cab_count'] ?> available
                                                    </span>
                                                </div>
                                            <?php else: ?>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <div>
                                                        <div class="price">₹<?= number_format($route['base_intermediate_charge'] ?? 1000, 2) ?></div>
                                                        <div class="price-label">Base price</div>
                                                    </div>
                                                    <span class="availability-badge bg-success text-white">
                                                        <i class="fas fa-car me-1"></i> <?= $route['cab_count'] ?> available
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Route Actions -->
                                    <div class="route-actions d-flex gap-2">
                                        <?php if ($route['cab_count'] > 0): ?>
                                            <a href="available_cabs.php?from_id=<?= $route['from_location_id'] ?>&to_id=<?= $route['to_location_id'] ?>&booking_type=<?= $route['trip_type'] ?>" 
                                               class="btn btn-view-cabs flex-fill">
                                                <i class="fas fa-car me-1"></i> View Cabs
                                            </a>
                                        <?php else: ?>
                                            <a href="available_cabs.php?from_id=<?= $route['from_location_id'] ?>&to_id=<?= $route['to_location_id'] ?>&booking_type=<?= $route['trip_type'] ?>" 
                                               class="btn btn-view-cabs flex-fill">
                                                <i class="fas fa-car me-1"></i> View Cabs
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="https://wa.me/919763177055?text=<?= urlencode("Hi, I want to book a {$route['trip_type']} trip from {$route['from_name']} to {$route['to_name']}. Distance: {$route['distance']}km, Duration: {$route['duration']}") ?>" 
                                           class="btn btn-whatsapp" target="_blank" title="Contact on WhatsApp">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    </div>
                                    
                                    <!-- Route Details -->
                                    <?php if (!empty($route['route_details'])): ?>
                                        <div class="route-details">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                <?= htmlspecialchars(substr($route['route_details'], 0, 100)) ?>
                                                <?= strlen($route['route_details']) > 100 ? '...' : '' ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- View All Button -->
                <div class="text-center mt-4">
                    <a href="top_routes.php<?= !empty($trip_filter) ? '?trip_type=' . $trip_filter : '' ?>" class="btn btn-view-all">
                        <i class="fas fa-list me-1"></i> View All Top Routes
                    </a>
                </div>
                
            <?php else: ?>
                <!-- No Routes Found -->
                <div class="no-routes-container">
                    <i class="fas fa-route no-routes-icon"></i>
                    <h4 class="text-muted">
                        <?php if (!empty($trip_filter)): ?>
                            No <?= $trip_filter ?> top routes found
                        <?php else: ?>
                            No top routes available
                        <?php endif; ?>
                    </h4>
                    <p class="text-muted mb-4">
                        <?php if (!empty($trip_filter)): ?>
                            Try selecting a different trip type or check back later for new routes.
                        <?php else: ?>
                            Popular routes will appear here once marked as top routes in the admin panel.
                        <?php endif; ?>
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="routes.php" class="btn btn-primary">
                            <i class="fas fa-route me-1"></i> Browse All Routes
                        </a>
                        <?php if (!empty($trip_filter)): ?>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Clear Filter
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Experience the Thrill of Driving Section -->
    <section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="main-container">
            <div class="image-section">
                <div class="image-container">
                    <img src="https://images.unsplash.com/photo-1544636331-e26879cd4d9b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" alt="Luxury Car" class="car-image">
                    <div class="road">
                        <div class="road-line"></div>
                    </div>
                    <div class="car">
                        <div class="car-window"></div>
                        <div class="wheel wheel-front"></div>
                        <div class="wheel wheel-back"></div>
                    </div>
                </div>
            </div>
            <div class="content-section">
                <h1>Experience the Thrill of Driving</h1>
                <p>Discover the ultimate driving experience with our premium fleet of vehicles. From luxury sedans to spacious SUVs, we offer the perfect ride for every occasion. Enjoy comfort, safety, and style on every journey.</p>
                
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Safety First</h3>
                            <p>All vehicles regularly maintained and sanitized</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="feature-text">
                            <h3>24/7 Service</h3>
                            <p>Round the clock availability for your convenience</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Any Destination</h3>
                            <p>Travel anywhere across Maharashtra and beyond</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Best Prices</h3>
                            <p>Competitive rates with no hidden charges</p>
                        </div>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="view packages.php" class="btn-book-now">
                        <i class="fas fa-car me-2"></i>Book Your Ride Now
                    </a>
                    <a href="vehicles.php" class="btn-learn-more">
                        <i class="fas fa-arrow-right me-2"></i>View Our Fleet
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Special Tour Packages -->
    <section class="packages-section" id="packages">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <span class="subheading">Special Tours</span>
                        <!-- FIXED: Section title bold and subtitle normal with reduced gap -->
                        <h2 class="fade-in">Our Tour Destinations</h2>
                        <p class="fade-in">Explore the best of Mahabaleshwar with our curated tour packages</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php
                // Query for special tours with is_special = 1
                $sql_special = "SELECT a.id, a.title, a.subtitle, a.duration, a.places_covered, 
                                       a.featured_image, a.whatsapp_number, a.is_special,
                                       a.price_sedan, a.discounted_price
                                FROM tour_packages a
                                WHERE a.status = 1 AND a.is_special = 1 
                                ORDER BY a.created_at DESC 
                                LIMIT 6";

                $result_special = $conn->query($sql_special);

                if ($result_special && $result_special->num_rows > 0) {
                    while($row = $result_special->fetch_assoc()) {
                        $id = $row['id'];
                        $title = $row['title'];
                        $duration = $row['duration'];
                        $places = $row['places_covered'];
                        $whatsapp_number = $row['whatsapp_number'] ?: '919763177055'; // Default number if empty

                        // Fetch FIRST image from package_images for this package
                        $img_sql = "SELECT image_url FROM package_images WHERE package_id = $id LIMIT 1";
                        $img_result = $conn->query($img_sql);

                        // Improved image URL handling with fallbacks
                        if ($img_result->num_rows > 0) {
                            $image_url = $img_result->fetch_assoc()['image_url'];
                           
                            if (preg_match('/^https?:\/\//', $image_url)) {
                                // Keep it as is
                                $image_url = $image_url;
                            } else {
                                // Prepend local path
                                $image_url = './admin/' . $image_url;
                            }
                            if (preg_match('/^https?:\/\//', $image_url)) {   
                                // Check if URL is valid, otherwise use default
                                if (!filter_var($image_url, FILTER_VALIDATE_URL) && !file_exists($image_url)) {
                                    $image_url = 'images/default-package.jpg';
                                }
                            }
                        } else {
                            // Check featured image
                            if (!empty($row['featured_image'])) {
                                $image_url = $row['featured_image'];
                                if (preg_match('/^https?:\/\//', $image_url)) {
                                    // Keep it as is
                                    $image_url = $image_url;
                                } else {
                                    // Prepend local path
                                    $image_url = './admin/' . $image_url;
                                }
                                if (preg_match('/^https?:\/\//', $image_url)) {
                                    if (!filter_var($image_url, FILTER_VALIDATE_URL) && !file_exists($image_url)) {
                                        $image_url = 'images/default-package.jpg';
                                    }
                                }
                            } else {
                                $image_url = 'images/default-package.jpg';
                            }
                        }
                ?>
                <div class="col-md-4 mb-4">
                    <div class="package-card fade-in">
                        <div class="package-img-wrapper">
                            <div class="package-img" style="background-image: url('<?php echo $image_url; ?>');" 
                                onerror="this.style.backgroundImage='url(images/default-package.jpg)'" loading="lazy">
                                <div class="package-overlay"></div>
                                <div class="package-duration">
                                    <i class="far fa-clock me-1"></i> <?php echo $duration; ?>
                                </div>
                            </div>
                        </div>
                        <div class="package-body">
                            <h3 class="package-title"><?php echo $title; ?></h3>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="packages.php?id=<?php echo $id; ?>" class="btn btn-view-details">
                                    View Details
                                </a>
                                <a href="https://wa.me/<?php echo $whatsapp_number; ?>?text=<?php echo urlencode("I'm interested in your tour package: " . $title); ?>" 
                                    target="_blank" 
                                    class="btn btn-enquire">
                                    <i class="fab fa-whatsapp me-2"></i> Enquire Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    }
                } else {
                    echo '<div class="col-12 text-center"><p class="text-muted">No packages found at the moment. Please check back later.</p></div>';
                }
                ?>
            </div>

            <div class="text-center mt-5">
                <a href="view packages.php" class="btn btn-primary">
                    <i class="fas fa-eye me-2"></i> View All Packages
                </a>
            </div>
        </div>
    </section>

<!-- About Section -->
<section class="about-section" id="about" aria-labelledby="about-heading">
    <div class="container">
        <div class="row g-0 overflow-hidden rounded-4 shadow-lg">
            <!-- Image Column with Carousel -->
            <div class="col-lg-6 position-relative">
                <div id="aboutCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    </div>
                    <div class="carousel-inner h-100">
                        <div class="carousel-item active h-100" style="min-height: 500px; background-size: cover; background-position: center; background-image: url('images/about1.png')">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
                        </div>
                        <div class="carousel-item h-100" style="min-height: 500px; background-size: cover; background-position: center; background-image: url('images/about2.png')">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
                        </div>
                        <div class="carousel-item h-100" style="min-height: 500px; background-size: cover; background-position: center; background-image: url('images/about3.png')">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
                        </div>
                        <div class="carousel-item h-100" style="min-height: 500px; background-size: cover; background-position: center; background-image: url('images/about4.png')">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#aboutCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#aboutCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <div class="position-absolute bottom-0 start-0 p-4 p-lg-5 text-white">
                    <h2 class="display-5 fw-bold mb-3">Discover India's Beauty With Us</h2>
                    <div class="d-flex align-items-center">
                        <div class="border border-3 border-white me-3"></div>
                        <span class="text-uppercase fw-semibold small">Trusted Travel Partner Since 2010</span>
                    </div>
                </div>
            </div>

            <!-- Content Column -->
            <div class="col-lg-6 bg-white p-4 p-lg-5">
                <span class="badge bg-primary text-uppercase rounded-pill mb-3">About Tourist Cab</span>
                <h3 id="about-heading" class="mb-4 fade-in">Your Premier Choice for Comfortable & Safe Travel Experiences</h3>
                
                <div class="about-content">
                    <p class="lead fade-in">At Tourist Cab, we specialize in creating memorable journeys through India's most beautiful destinations with our reliable, comfortable, and affordable cab services.</p>
                    
                    <p class="fade-in">As a leading tourist transportation service, we offer comprehensive travel solutions including intercity transfers, local sightseeing tours, airport transfers, and customized tour packages. Our extensive fleet of well-maintained vehicles and professional, experienced drivers ensure your travel experience is safe, comfortable, and hassle-free.</p>
                    
                    <div class="row g-4 mt-3">
                        <div class="col-md-6">
                            <div class="feature-box fade-in">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt" aria-hidden="true"></i>
                                </div>
                                <h5 class="mb-2">Safety First</h5>
                                <p class="small mb-0">GPS-enabled vehicles with trained drivers and 24/7 trip monitoring</p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="feature-box fade-in">
                                <div class="feature-icon">
                                    <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                                </div>
                                <h5 class="mb-2">Expert Guidance</h5>
                                <p class="small mb-0">Knowledgeable drivers who know the best routes and hidden gems</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 fade-in">
                        <p>Whether you're planning a family vacation, a solo adventure, or a corporate trip, Tourist Cab provides personalized services tailored to your specific needs. Our commitment to excellence has made us the preferred choice for travelers exploring Maharashtra and beyond.</p>
                    </div>
                    
                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <a href="about.php" class="btn btn-primary px-4 py-2">Our Story</a>
                        <a href="view-packages.php" class="btn btn-outline-primary px-4 py-2">Tour Packages</a>
                        <a href="contact.php" class="btn btn-outline-secondary px-4 py-2">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Service Cards Section -->
<section class="py-5 bg-light" id="services">
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="subheading">Our Services</span>
            <!-- FIXED: Section title bold and subtitle normal with reduced gap -->
            <h2 class="fade-in">Comprehensive Travel Solutions</h2>
            <p class="lead">Choose from our range of specialized services designed for every type of traveler</p>
        </div>
        
        <div class="row">
            <!-- Sightseeing Tours -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card zoom-in h-100">
                    <div class="card-image">
                        <img src="images/sightseeing.jpeg" alt="Sightseeing Tours">
                    </div>
                    <div class="card-header">
                        <h2><i class="fas fa-binoculars"></i> Sightseeing Tours</h2>
                    </div>
                    <div class="card-body">
                        <p>Explore popular attractions with our guided sightseeing tours. Perfect for tourists wanting to experience local culture and landmarks.</p>
                        <ul>
                            <li>Expert local guides available</li>
                            <li>Flexible itinerary planning</li>
                            <li>Photo stops at scenic locations</li>
                            <li>Historical & cultural insights</li>
                        </ul>
                        <div class="features">
                            <span><i class="fas fa-camera"></i> Photo Stops</span>
                            <span><i class="fas fa-history"></i> Historical Sites</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Intercity Travel -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card zoom-in h-100">
                    <div class="card-image">
                        <img src="images/cars image.png" alt="Tourist Cab Travel">
                    </div>
                    <div class="card-header">
                        <h2><i class="fas fa-route"></i> Tourist Cab Travel</h2>
                    </div>
                    <div class="card-body">
                        <p>Comfortable point-to-point cab services between cities with flexible pickup and drop locations.</p>
                        <ul>
                            <li>One-way & round-trip options</li>
                            <li>Multiple vehicle categories</li>
                            <li>24/7 availability</li>
                            <li>Transparent pricing</li>
                        </ul>
                        <div class="features">
                            <span><i class="fas fa-city"></i> City-to-City</span>
                            <span><i class="fas fa-rupee-sign"></i> Best Rates</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Airport Transfers -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card zoom-in h-100">
                    <div class="card-image">
                        <img src="images/airport image.jpg" alt="Airport Transfers">
                    </div>
                    <div class="card-header">
                        <h2><i class="fas fa-plane"></i> Airport Transfers</h2>
                    </div>
                    <div class="card-body">
                        <p>Punctual airport pickups and drops with flight tracking for seamless travel experiences.</p>
                        <ul>
                            <li>Flight monitoring service</li>
                            <li>Meet & greet options</li>
                            <li>Fixed pricing (no surge)</li>
                            <li>24/7 service</li>
                        </ul>
                        <div class="features">
                            <span><i class="fas fa-clock"></i> On-Time Guarantee</span>
                            <span><i class="fas fa-suitcase"></i> Luggage Assistance</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Custom Tour Packages -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="service-card zoom-in h-100">
                    <div class="card-image">
                        <img src="images/custome tour.jpg" alt="Custom Tour Packages">
                    </div>
                    <div class="card-header">
                        <h2><i class="fas fa-map-pin"></i> Custom Tours</h2>
                    </div>
                    <div class="card-body">
                        <p>Tailor-made itineraries designed specifically for your interests, schedule, and budget.</p>
                        <ul>
                            <li>Personalized planning</li>
                            <li>Flexible duration</li>
                            <li>Multiple destination options</li>
                            <li>Expert recommendations</li>
                        </ul>
                        <div class="features">
                            <span><i class="fas fa-user-edit"></i> Personalized</span>
                            <span><i class="fas fa-calendar-alt"></i> Flexible Dates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="all-services.php" class="btn btn-primary btn-lg px-5">View All Services</a>
        </div>
    </div>
</section>

    <!-- Vehicle Selection -->
    <section class="vehicle-section" id="vehicles">
        <div class="container">
            <div class="section-title text-center">
                <span class="subheading">Our Fleet</span>
                <!-- FIXED: Section title bold and subtitle normal with reduced gap -->
                <h2 class="fade-in">Select Your Vehicle</h2>
                <p class="fade-in">Choose from our well-maintained fleet of vehicles for your comfortable journey</p>
            </div>

            <div class="row">
                <!-- Vehicle 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/ertiga.avif');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Maruti Ertiga</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 7 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Maruti Ertiga for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/swift.jpg');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Swift Dzire</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 4 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Swift Dzire for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/innova crysta.png');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Innova Crysta</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 7 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Innova Crysta for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/innova hycross.png');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Toyota Innova Hycross</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 7 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Toyota Innova Hycross for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/kia carens.avif');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Kia Carens</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 7 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Kia Carens for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/honda city.webp');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Honda City</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 4 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Honda City for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 7 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/aura.webp');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Aura</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 5 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Aura for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 8 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/wagnor.webp');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Wagnor</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 4 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Wagnor for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Vehicle 9 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card zoom-in">
                        <div class="vehicle-image" style="background-image: url('images/tempo traveller1.avif');" onclick="openFullscreen(this)"></div>
                        <div class="vehicle-info">
                            <h3>Tempo Traveller</h3>
                            <div class="vehicle-details">
                                <div class="passenger-info">
                                    <i class="fas fa-users"></i> 12 Passengers
                                </div>
                            </div>
                            <a href="https://wa.me/919270066700?text=Hi! I want to book Tempo Traveller for my journey." class="btn-book" target="_blank">
                                <span>Book Now</span>
                                <span class="arrow">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Fullscreen Image Modal -->
            <div id="fullscreen-modal" class="fullscreen-modal" onclick="closeFullscreen()">
                <span class="close-btn" onclick="closeFullscreen(event)">&times;</span>
                <img class="fullscreen-image" id="fullscreen-image">
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonial-section" id="testimonials">
        <div class="container">
            <div class="section-title text-center">
                <span class="subheading">Testimonials</span>
                <!-- FIXED: Section title bold and subtitle normal with reduced gap -->
                <h2 class="fade-in">What Our Customers Say</h2>
            </div>
            
            <div class="row">
                <!-- Testimonial 1 -->
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card fade-in-up">
                        <div class="testimonial-badge">Verified</div>
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4">"Excellent service! The driver was very professional and knew all the best spots in Mahabaleshwar. Highly recommended!"</p>
                        <div class="user-info">
                            <div class="user-img" style="background-image: url('https://randomuser.me/api/portraits/men/32.jpg');"></div>
                            <div class="user-details">
                                <p class="name mb-0">Rahul Sharma</p>
                                <span class="position">Mumbai</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card fade-in-up">
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4">"Comfortable cars and punctual service. Made our family trip to Mahabaleshwar very enjoyable."</p>
                        <div class="user-info">
                            <div class="user-img" style="background-image: url('https://randomuser.me/api/portraits/women/44.jpg');"></div>
                            <div class="user-details">
                                <p class="name mb-0">Siya Joshi</p>
                                <span class="position">Pune</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card fade-in-up">
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="mb-4">"The customized tour package was perfect for our group. The driver was knowledgeable and made sure we saw all the highlights."</p>
                        <div class="user-info">
                            <div class="user-img" style="background-image: url('https://randomuser.me/api/portraits/men/75.jpg');"></div>
                            <div class="user-details">
                                <p class="name mb-0">Amit Desai</p>
                                <span class="position">Bangalore</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- New Testimonial 4 - Added directly in HTML -->
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card fade-in-up">
                        <div class="testimonial-badge">New</div>
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4">"Absolutely loved the experience! The car was clean, driver was courteous, and the entire trip was well-organized. Will definitely book again!"</p>
                        <div class="user-info">
                            <div class="user-img" style="background-image: url('https://randomuser.me/api/portraits/women/68.jpg');"></div>
                            <div class="user-details">
                                <p class="name mb-0">Neha Gupta</p>
                                <span class="position">Delhi</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- New Testimonial 5 - Added directly in HTML -->
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card fade-in-up">
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <p class="mb-4">"Good service overall. The driver was punctual and the vehicle was comfortable. Would have given 5 stars if the AC was a bit cooler."</p>
                        <div class="user-info">
                            <div class="user-img" style="background-image: url('https://randomuser.me/api/portraits/men/55.jpg');"></div>
                            <div class="user-details">
                                <p class="name mb-0">Vikram Singh</p>
                                <span class="position">Hyderabad</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- New Testimonial 6 - Added directly in HTML -->
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card fade-in-up">
                        <div class="testimonial-badge">Top Reviewer</div>
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4">"Outstanding service from start to finish! The booking process was smooth, and the driver went above and beyond to make our trip memorable."</p>
                        <div class="user-info">
                            <div class="user-img" style="background-image: url('https://randomuser.me/api/portraits/women/26.jpg');"></div>
                            <div class="user-details">
                                <p class="name mb-0">Anjali Mehta</p>
                                <span class="position">Chennai</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Add Review Form -->
            <div class="add-review-section fade-in-up">
                <h3 class="text-center">Share Your Experience</h3>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <form id="reviewForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Your City" required>
                                </div>
                            </div>
                            <div class="rating-stars" id="ratingStars">
                                <span class="star" data-rating="1"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="2"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="3"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="4"><i class="far fa-star"></i></span>
                                <span class="star" data-rating="5"><i class="far fa-star"></i></span>
                            </div>
                            <textarea class="form-control" rows="4" placeholder="Your Review" required></textarea>
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary">Submit Review</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="section-title text-center">
                <span class="subheading">Get In Touch</span>
                <!-- FIXED: Section title bold and subtitle normal with reduced gap -->
                <h2 class="fade-in">Contact Us</h2>
            </div>
            
            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="contact-info-box fade-in-up">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>Address</h3>
                        <p>Mahabaleshwar, Maharashtra, India</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="contact-info-box fade-in-up">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h3>Phone</h3>
                        <p><a href="tel:+919763177055">+91  9270066700</a>
                        
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="contact-info-box fade-in-up">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>Email</h3>
                        <p><a href="mailto:touristscab@gmail.com">touristscab@gmail.com</a></p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="bg-light p-5 h-100 rounded">
                        <h3 class="mb-4">Send Us a Message</h3>
                        <form action="#" method="post">
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Subject">
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="5" placeholder="Message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="h-100 rounded overflow-hidden">
                       <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3795.6986812069604!2d73.87665989999999!3d17.9462026!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc25d5e31697e79%3A0xa4adeb72a3b7c018!2sTourist%20cab!5e0!3m2!1sen!2sin!4v1761665318490!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
      
        
        .site-footer {
            background: var(--dark-color);
            color: var(--light-color);
            padding: 40px 0 10px;
            position: relative;
            overflow: hidden;
            border-top:#e74c3c 4px solid;
        }

        .footer-logo {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
            border: 2px solid var(--primary-color);
        }

        .footer-logo:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
        }

        .footer-title {
            color: var(--secondary-color);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        .footer-about {
            line-height: 1.6;
            color: var(--text-color);
        }

        .visitor-counter {
            background: var(--card-bg);
            padding: 10px 15px;
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--card-bg);
            color: var(--light-color);
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid #333;
        }

        .social-link:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
            border-color: var(--primary-color);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 8px;
            white-space: nowrap; /* Prevents text wrapping */
        }

        .footer-links a {
            color: var(--text-color);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            padding-left: 15px;
            display: inline-block;
            width: 100%;
        }

        .footer-links a::before {
            content: '➤';
            position: absolute;
            left: 0;
            color: var(--primary-color);
            font-size: 0.8rem;
            transition: transform 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--secondary-color);
            padding-left: 20px;
        }

        .footer-links a:hover::before {
            transform: translateX(5px);
        }

        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
        }

        .footer-contact i {
            color: var(--primary-color);
            margin-top: 3px;
        }

        .footer-contact a {
            color: var(--text-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-contact a:hover {
            color: var(--secondary-color);
        }

        /* Gallery Styles */
        .footer-gallery {
            margin-top: 20px;
        }

        .gallery-title {
            font-size: 1.2rem;
            color: var(--secondary-color);
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 8px;
        }

        .gallery-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 2px;
            background: var(--primary-color);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .gallery-item {
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            aspect-ratio: 1;
            border: 1px solid #333;
        }

        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
            border-color: var(--primary-color);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        /* Footer Bottom */
        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 15px;
            margin-top: 20px;
        }

        .copyright {
            color: #95a5a6;
        }

        .credits a {
            color: var(--secondary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .credits a:hover {
            color: var(--primary-color);
        }

        /* Footer Widget Enhancement */
        .footer-widget {
            padding: 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .footer-widget:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Improved Mobile View Alignment */
        @media (max-width: 767px) {
            .footer-widget {
                text-align: center;
                padding: 20px 10px;
            }
            
            .footer-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .footer-links a {
                padding-left: 0;
                display: inline-block;
                padding: 5px 0;
            }
            
            .footer-links a::before {
                display: none;
            }
            
            .footer-contact li {
                justify-content: center;
                text-align: center;
            }
            
            .social-links {
                justify-content: center;
            }
            
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                max-width: 300px;
                margin: 0 auto;
            }
            
            .footer-logo {
                margin: 0 auto 20px;
                display: block;
            }
            
            /* Adjust font size for mobile to prevent wrapping */
            .footer-links a {
                font-size: 0.9rem;
            }
        }

        /* Medium screen adjustments */
        @media (max-width: 991px) and (min-width: 768px) {
            .footer-links a {
                font-size: 0.85rem; /* Smaller font for medium screens */
            }
        }

        /* Improved Desktop View Spacing */
        @media (min-width: 992px) {
            .footer-widget {
                padding: 20px 25px;
            }
            
            .footer-links li {
                margin-bottom: 12px;
            }
            
            .footer-contact li {
                margin-bottom: 15px;
            }
            
            .footer-title {
                margin-bottom: 20px;
            }
        }

        /* Animation for elements */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer-widget {
            animation: fadeInUp 0.6s ease-out;
        }

        .footer-widget:nth-child(2) {
            animation-delay: 0.1s;
        }

        .footer-widget:nth-child(3) {
            animation-delay: 0.2s;
        }

        .footer-widget:nth-child(4) {
            animation-delay: 0.3s;
        }
    </style>


    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo Column -->
                <div class="col-lg-2 col-md-3 mb-4 mb-md-0">
                    <img src="images/logo cab1.jpg" alt="Tourist Cab Logo" width="200" class="img-fluid footer-logo">
                </div>
                
                <!-- Content Column -->
                <div class="col-lg-10 col-md-9">
                    <div class="row">
                        <div class="col-lg-4 mb-4 mb-lg-0">
                            <div class="footer-widget">
                                <div class="footer-logo mb-4">
                                    <div class="d-flex align-items-center">
                                        <h3 class="footer-title m-0">Tourist Cab</h3> 
                                    </div>
                                </div>
                                <p class="footer-about mb-4">Travel with ease, explore with joy! From city lights to scenic mountain roads, our cabs are ready to take you wherever your heart desires. With trusted service, affordable fares, and 24/7 support, we make sure every ride becomes a memory worth cherishing. Book your next journey today and let's hit the road together!</p>
                                <!-- Visitor Counter -->
                              
                                 <div class="visitor-counter mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-users me-2"></i>
                                        <span>Visitors: </span>
                                        <span id="visitor-count" class="fw-bold ms-1"><?php echo $total_visitors; ?></span>
                                    </div>
                                </div> 
                                <div class="social-links mt-4">
                                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                            <div class="footer-widget">
                                <h3 class="footer-title">Quick Links</h3>
                                <ul class="footer-links">
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="services.php">Services</a></li>
                                    <li><a href="vehicles.php">Our Fleet</a></li>
                                    <li><a href="view packages.php">Tour Packages</a></li>
                                    <li><a href="view packages.php">Sightseeing</a></li>
                                    <li><a href="view packages.php">Accomodation</a></li>
                                    <li><a href="privacy.php">Privacy Policy</a></li>
                                    <li><a href="contact.php">Contact</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                            <div class="footer-widget">
                                <h3 class="footer-title">Routes</h3>
                                <ul class="footer-links">
                                    <li><a href="mahabaleshwar to mumbai.php">Mahabaleshwar to Mumbai</a></li>
                                    <li><a href="mahabaleshwar to pune.php">Mahabaleshwar to Pune</a></li>
                                    <li><a href="mahabaleshwar to goa.php">Mahabaleshwar to Goa</a></li>
                                    <li><a href="mahabaleshwar bhimashankar.php">Mahabaleshwar to Bhimashankar</a></li>
                                    <li><a href="mumbai to mahabaleshwar.php">Mumbai to Mahabaleshwar </a></li>
                                    <li><a href="pune to mahabaleshwar.php">Pune to Mahabaleshwar</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="footer-widget">
                                <h3 class="footer-title">Contact Info</h3>
                                <ul class="footer-contact">
                                    <li><i class="fas fa-map-marker-alt me-2"></i> Mahabaleshwar, Maharashtra, India</li>
                                    <li><i class="fas fa-phone-alt me-2"></i> <a href="tel:+919270066700">+91 9270066700</a></li>
                                    <li><i class="fas fa-envelope me-2"></i> <a href="mailto:touristscab@gmail.com">touristscab@gmail.com</a></li>
                                </ul>
                                
                                <!-- Image Gallery Section -->
                                <div class="footer-gallery mt-4">
                                    <h4 class="gallery-title">Gallery</h4>
                                    <div class="gallery-grid">
                                        <div class="gallery-item">
                                            <img src="images/about1.png" alt="Scenic view" class="img-fluid">
                                        </div>
                                        <div class="gallery-item">
                                            <img src="images/about2.png" alt="Comfortable cab" class="img-fluid">
                                        </div>
                                        <div class="gallery-item">
                                            <img src="images/about3.png" alt="Mountain road" class="img-fluid">
                                        </div>
                                        <div class="gallery-item">
                                            <img src="images/about4.png" alt="Happy customers" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom pt-4 mt-4">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <div class="copyright">
                            &copy; <span id="current-year">2024</span> Tourist Cab. All rights reserved.
                        </div>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="credits">
                            Designed by <a href="https://absoftwaresolution.co.in/" target="_blank">AB Software Solution</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    
   

    <!-- Floating Contact Button -->
    <div class="contact-sidebar">
        <a href="tel:+919270066700" class="contact-btn phone" title="Call Us">
            <i class="fas fa-phone-alt"></i>
        </a>
        <a href="https://wa.me/919270066700" target="_blank" class="contact-btn whatsapp" title="WhatsApp">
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

        // Animation Observer
        const animationObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('appear');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Initialize animations when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Observe all elements with animation classes
            const animatedElements = document.querySelectorAll(
                '.fade-in, .fade-in-left, .fade-in-right, .fade-in-up, .zoom-in'
            );
            
            animatedElements.forEach(element => {
                animationObserver.observe(element);
            });
            
            // Set current year in footer
            document.getElementById('current-year').textContent = new Date().getFullYear();
            
            // Initialize navbar scroll effect
            initializeNavbarScroll();
        });

        // Fullscreen image functions
        function openFullscreen(element) {
            const modal = document.getElementById('fullscreen-modal');
            const fullscreenImg = document.getElementById('fullscreen-image');
            
            // Get the background image URL
            const bgImage = element.style.backgroundImage;
            const imageUrl = bgImage.replace('url("', '').replace('")', '');
            
            // Set the image source and show modal
            fullscreenImg.src = imageUrl;
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeFullscreen(event) {
            if (event) {
                event.stopPropagation();
            }
            
            const modal = document.getElementById('fullscreen-modal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Fix for mobile navigation - close menu when a link is clicked
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const navbarToggler = document.querySelector('.navbar-toggler');
            const navbarCollapse = document.querySelector('.navbar-collapse');
            
            navLinks.forEach(function(navLink) {
                navLink.addEventListener('click', function() {
                    if (window.innerWidth < 992) { // Only for mobile view
                        // Close the navbar
                        navbarToggler.classList.add('collapsed');
                        navbarCollapse.classList.remove('show');
                    }
                });
            });
            
            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
        
        // Star rating functionality
        document.querySelectorAll('.star').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                const stars = document.querySelectorAll('.star');
                
                stars.forEach((s, index) => {
                    if (index < rating) {
                        s.innerHTML = '<i class="fas fa-star"></i>';
                        s.classList.add('active');
                    } else {
                        s.innerHTML = '<i class="far fa-star"></i>';
                        s.classList.remove('active');
                    }
                });
            });
        });
        
        // Form submission (for demo purposes)
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your review! It has been submitted successfully.');
            this.reset();
            
            // Reset stars
            document.querySelectorAll('.star').forEach(star => {
                star.innerHTML = '<i class="far fa-star"></i>';
                star.classList.remove('active');
            });
        });
        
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