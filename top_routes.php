<?php
include "db.php";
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Routes - InterCity Tours</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4e73df;
            --primary-dark: #3a5fdc;
            --secondary: #6c757d;
            --success: #1cc88a;
            --danger: #e74a3b;
            --warning: #f6c23e;
            --info: #36b9cc;
            --light: #f8f9fc;
            --dark: #2c3e50;
            --gradient: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            --gradient-warning: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
        }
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


        
        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark);
        }
        
        .page-header {
            background: var(--gradient);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .page-title {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            opacity: 0.9;
            font-weight: 400;
        }
        
        .trip-filter {
            margin: 25px 0;
        }
        
        .filter-tabs .btn {
            border-radius: 25px;
            padding: 8px 20px;
            margin: 0 5px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .filter-tabs .btn.active {
            background: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
        }
        
        .route-list-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table th {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .table td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .table tbody tr {
            transition: all 0.3s;
        }
        
        .table tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.03);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .top-route-badge {
            background: var(--gradient-warning);
            color: #000;
            font-weight: bold;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .route-title {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .route-subtitle {
            color: var(--secondary);
            font-size: 0.85rem;
            margin-bottom: 0;
        }
        
        .route-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 0.5rem;
        }
        
        .route-info-item {
            display: flex;
            align-items: center;
            color: var(--secondary);
            font-size: 0.85rem;
        }
        
        .route-info-item i {
            margin-right: 5px;
            color: var(--primary);
        }
        
        .pricing-box {
            background: linear-gradient(135deg, #f8f9fc 0%, #e3e6f0 100%);
            border-radius: 10px;
            padding: 12px;
            margin: 10px 0;
        }
        
        .price {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--dark);
            line-height: 1;
        }
        
        .price-label {
            font-size: 0.75rem;
            color: var(--secondary);
        }
        
        .availability-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .route-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-view-cabs {
            background: var(--primary);
            color: white;
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            font-size: 0.85rem;
        }
        
        .btn-view-cabs:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
        }
        
        .btn-whatsapp {
            background: #25D366;
            color: white;
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            font-size: 0.85rem;
        }
        
        .btn-whatsapp:hover {
            background: #1da851;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(37, 211, 102, 0.3);
        }
        
        .btn-call {
            background: var(--danger);
            color: white;
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            font-size: 0.85rem;
        }
        
        .btn-call:hover {
            background: #d52a1a;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(231, 74, 59, 0.3);
        }
        
        .route-details {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #e3e6f0;
            font-size: 0.85rem;
        }
        
        .trip-type-badge {
            text-transform: capitalize;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .whatsapp-float:hover {
            background-color: #128C7E;
            transform: scale(1.1);
        }
        
        .no-routes-container {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .no-routes-icon {
            font-size: 80px;
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .btn-view-all {
            background: var(--gradient);
            color: white;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
        }
        
        .btn-view-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(78, 115, 223, 0.4);
        }
        
        .route-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        
        .display-order {
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8em;
            font-weight: bold;
        }
        
        .table-col-route {
            width: 30%;
        }
        
        .table-col-details {
            width: 25%;
        }
        
        .table-col-price {
            width: 20%;
        }
        
        .table-col-availability {
            width: 15%;
        }
        
        .table-col-actions {
            width: 10%;
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                border-radius: 10px;
            }
            
            .table th, .table td {
                padding: 0.75rem 0.5rem;
            }
            
            .route-info {
                flex-direction: column;
                gap: 5px;
            }
            
            .route-actions {
                flex-direction: column;
            }
            
            .route-actions .btn {
                width: 100%;
                text-align: center;
                font-size: 0.8rem;
                padding: 5px 8px;
            }
            
            .whatsapp-float {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
                font-size: 25px;
            }
            
            .table-col-route,
            .table-col-details,
            .table-col-price,
            .table-col-availability,
            .table-col-actions {
                width: auto;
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

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="page-title">Top Routes</h1>
                    <p class="page-subtitle">Discover our most popular travel routes with the best prices</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="display-6 text-warning">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Trip Type Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="trip-filter text-center">
                    <div class="btn-group filter-tabs" role="group">
                        <a href="top_routes.php" class="btn btn-outline-primary <?= empty($trip_filter) ? 'active' : '' ?>">
                            <i class="fas fa-road me-1"></i> All Routes
                        </a>
                        <a href="top_routes.php?trip_type=oneway" class="btn btn-outline-primary <?= $trip_filter === 'oneway' ? 'active' : '' ?>">
                            <i class="fas fa-arrow-right me-1"></i> One Way
                        </a>
                        <a href="top_routes.php?trip_type=roundtrip" class="btn btn-outline-primary <?= $trip_filter === 'roundtrip' ? 'active' : '' ?>">
                            <i class="fas fa-exchange-alt me-1"></i> Round Trip
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($top_routes)): ?>
            <!-- Routes Table -->
            <div class="route-list-container">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="table-col-route">Route</th>
                                <th class="table-col-details">Details</th>
                                <th class="table-col-price">Price</th>
                                <th class="table-col-availability">Availability</th>
                                <th class="table-col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_routes as $route): ?>
                                <tr>
                                    <td>
                                        <div class="route-meta">
                                            <span class="badge <?= $route['trip_type'] === 'roundtrip' ? 'bg-success' : 'bg-primary' ?> trip-type-badge">
                                                <i class="fas <?= $route['trip_type'] === 'roundtrip' ? 'fa-exchange-alt' : 'fa-arrow-right' ?> me-1"></i>
                                                <?= ucfirst($route['trip_type']) ?>
                                            </span>
                                            <span class="top-route-badge">
                                                <i class="fas fa-crown me-1"></i> #<?= $route['display_order'] ?>
                                            </span>
                                        </div>
                                        <h3 class="route-title">
                                            <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                            <?= htmlspecialchars($route['from_name']) ?> 
                                            <i class="fas fa-arrow-right mx-2 text-muted small"></i>
                                            <?= htmlspecialchars($route['to_name']) ?>
                                        </h3>
                                        <div class="route-subtitle">
                                            Popular route with <?= $route['cab_count'] ?> available cabs
                                        </div>
                                    </td>
                                    <td>
                                        <div class="route-info">
                                            <div class="route-info-item">
                                                <i class="fas fa-road"></i>
                                                <span><?= number_format($route['distance'], 1) ?> km</span>
                                            </div>
                                            <div class="route-info-item">
                                                <i class="fas fa-clock"></i>
                                                <span><?= htmlspecialchars($route['duration']) ?></span>
                                            </div>
                                        </div>
                                        <?php if (!empty($route['route_details'])): ?>
                                            <div class="route-details">
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    <?= htmlspecialchars(substr($route['route_details'], 0, 80)) ?>
                                                    <?= strlen($route['route_details']) > 80 ? '...' : '' ?>
                                                </small>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="pricing-box">
                                            <?php if ($route['cab_count'] > 0 && $route['starting_price'] > 0): ?>
                                                <div class="price">₹<?= number_format($route['starting_price'], 2) ?></div>
                                                <div class="price-label">Starting price</div>
                                            <?php else: ?>
                                                <div class="price">₹<?= number_format($route['base_intermediate_charge'] ?? 1000, 2) ?></div>
                                                <div class="price-label">Base price</div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="availability-badge <?= $route['cab_count'] > 0 ? 'bg-success' : 'bg-warning' ?>">
                                            <i class="fas <?= $route['cab_count'] > 0 ? 'fa-check' : 'fa-clock' ?> me-1"></i> 
                                            <?= $route['cab_count'] > 0 ? $route['cab_count'] . ' available' : 'Check availability' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="route-actions">
                                            <a href="available_cabs.php?from_id=<?= $route['from_location_id'] ?>&to_id=<?= $route['to_location_id'] ?>&booking_type=<?= $route['trip_type'] ?>" 
                                               class="btn btn-view-cabs" title="View Available Cabs">
                                                <i class="fas fa-car"></i>
                                            </a>
                                            
                                            <a href="https://wa.me/919763177055?text=<?= urlencode("Hi, I want to book a {$route['trip_type']} trip from {$route['from_name']} to {$route['to_name']}. Distance: {$route['distance']}km, Duration: {$route['duration']}") ?>" 
                                               class="btn btn-whatsapp" target="_blank" title="Contact on WhatsApp">
                                                <i class="fab fa-whatsapp"></i>
                                            </a>
                                            
                                            <a href="tel:919763177055" class="btn btn-call" title="Call for booking">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- View All Button -->
           
            
        <?php else: ?>
            <!-- No Routes Found -->
            <div class="no-routes-container">
                <i class="fas fa-route no-routes-icon"></i>
                <h4 class="text-muted mb-3">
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

    
   <style>
       :root {
            --primary-color: #e74c3c;
            --secondary-color: #f39c12;
            --dark-color: #000000;
            --light-color: #ecf0f1;
            --text-color: #bdc3c7;
            --accent-color: #3498db;
            --card-bg: #1a1a1a;
        }
        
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
                              
                                 <!-- <div class="visitor-counter mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-users me-2"></i>
                                        <span>Visitors: </span>
                                        <span id="visitor-count" class="fw-bold ms-1"><?php echo $total_visitors; ?></span>
                                    </div>
                                </div>  -->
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

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/919763177055?text=Hi! I'm interested in your top routes. Please provide more information." 
       class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add active class to filter buttons
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-tabs .btn');
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                });
            });
            
            // Add animation to table rows on scroll
            const tableRows = document.querySelectorAll('.table tbody tr');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });
            
            tableRows.forEach(row => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(20px)';
                row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(row);
            });
        });
    </script>
</body>
</html>