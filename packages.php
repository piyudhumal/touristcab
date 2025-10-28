<?php 
include 'db.php';

// Get package ID from URL or default to 1
$package_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Fetch package data
$query = "SELECT * FROM tour_packages WHERE id = $package_id";
$result = mysqli_query($conn, $query);
$package = mysqli_fetch_assoc($result);

// If package not found, redirect or show error
if(!$package) {
    header("Location: packages.php");
    exit();
}

// Fetch package images from separate table if available
$images_query = "SELECT * FROM package_images WHERE package_id = $package_id ORDER BY sort_order ASC";
$images_result = mysqli_query($conn, $images_query);
$package_images = [];
while($row = mysqli_fetch_assoc($images_result)) {
    $package_images[] = $row;
}

// Process itinerary if stored as text with newlines
$itinerary_string = $package['itinerary'] ?? '';
$itinerary_string = str_replace('\n', "\n", $itinerary_string);
$itinerary_items = explode("\n", $itinerary_string);

if (!empty($package['featured_image'])) {
    if (preg_match('/^https?:\/\//', $package['featured_image'])) {
        $bgImage = $package['featured_image']; // already full URL
    } else {
        $bgImage = './admin/' . $package['featured_image']; // prepend admin path
    }
} else {
    // fallback image
    $bgImage = 'https://i.pinimg.com/736x/40/1a/0f/401a0fa7a0599fbf4a419d79974119cc.jpg';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<title>InterCity Tours</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Experience premium cab services and tour packages in Mahabaleshwar with InterCity Cab Taxi. Comfortable rides, expert drivers, and customized tours.">
 <title><?= htmlspecialchars($package['title']) ?> Intercitycabtaxi Travel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    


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
  
  <style>

      :root {
            --primary: #4a6bff;
            --primary-light: #6c8cff;
            --secondary: #6c757d;
            --accent: #ff6b6b;
            --light: #f8f9fa;
            --dark: #343a40;
            --success: #28a745;
            --warning: #ffc107;
            --info: #17a2b8;
            --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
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
   .section {
            padding: 40px 0 20px; /* Reduced padding to minimize space */
        }

        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 20px; /* Reduced margin */
            text-align: center;
            font-size: 1.8rem; /* Slightly smaller on mobile */
            color: var(--primary);
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--gradient);
            border-radius: 3px;
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 1.5rem;
                margin-bottom: 15px;
            }
        }

    /* Hero Section */
        .hero-wrap {
            height: 40vh; /* Reduced height to minimize space */
            min-height: 300px;
            position: relative;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            overflow: hidden;
            margin-bottom: 20px; /* Reduced margin */
        }

        .hero-wrap .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1;
        }

        /* Enhanced Image Grid with Masonry Layout */
        .image-grid-section {
            padding: 40px 0; /* Reduced padding */
            background: var(--light);
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            grid-auto-rows: 200px;
            grid-gap: 15px;
            margin: 0 auto;
            max-width: 1400px;
        }

        @media (max-width: 768px) {
            .image-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                grid-auto-rows: 150px;
                grid-gap: 10px;
            }
        }

        .grid-item {
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            overflow: hidden;
            position: relative;
            background-size: cover;
            background-position: center;
            transform: translateY(0);
        }

        .grid-item.large {
            grid-row: span 2;
            grid-column: span 2;
        }

        .grid-item:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            z-index: 2;
        }

        .grid-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.5), transparent 50%);
            z-index: 1;
            transition: all 0.5s ease;
        }

        .grid-item:hover::before {
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent 60%);
        }

        .load-more-container {
            text-align: center;
            margin-top: 30px;
        }

        .load-more-btn {
            padding: 12px 25px;
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .load-more-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        /* Package Header */
        .package-header {
            background: var(--gradient);
            color: white;
            padding: 30px 20px; /* Reduced padding */
            text-align: center;
            margin-bottom: 20px; /* Reduced margin */
            border-radius: 0 0 15px 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .package-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 1;
        }

        .package-header h1 {
            font-size: 2rem; /* Slightly smaller */
            margin-bottom: 10px; /* Reduced margin */
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
            color: white;
        }

        @media (max-width: 768px) {
            .package-header h1 {
                font-size: 1.6rem;
            }
        }

        .package-subtitle {
            font-size: 1.1rem; /* Slightly smaller */
            font-weight: 300;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            color: rgba(255,255,255,0.9);
        }

        @media (max-width: 768px) {
            .package-subtitle {
                font-size: 1rem;
            }
        }

        /* Modern Dropdowns */
        .dropdown {
            margin-bottom: 15px; /* Reduced margin */
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: white;
        }

        .dropdown:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .dropdown-btn {
            width: 100%;
            padding: 14px 18px; /* Slightly reduced padding */
            background: var(--gradient);
            color: white;
            border: none;
            text-align: left;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .dropdown-btn:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, #5a6c7d 100%);
        }

        .dropdown-btn::after {
            content: '+';
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .dropdown-btn.active::after {
            content: '-';
            transform: rotate(180deg);
        }

        .dropdown-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-out, padding 0.3s ease;
        }

        .dropdown-content.show {
            max-height: 2000px;
            padding: 15px; /* Reduced padding */
            transition: max-height 0.8s ease-in, padding 0.3s ease;
        }

        /* Enhanced Itinerary Table */
        .itinerary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin: 15px 0; /* Reduced margin */
            transition: transform 0.3s ease;
            background: white;
        }

        .itinerary-table thead {
            background: var(--gradient);
            color: white;
        }

        .itinerary-table th {
            padding: 12px 14px; /* Reduced padding */
            font-weight: 600;
            text-align: left;
        }

        .itinerary-table td {
            padding: 10px 14px; /* Reduced padding */
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }

        .itinerary-table tr:last-child td {
            border-bottom: none;
        }

        .itinerary-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .itinerary-table tr:hover td {
            background-color: #f0f4ff;
        }
/* Fixed Pricing Table - Maintain desktop layout on mobile */
.pricing-table-container {
    width: 100%;
    overflow-x: auto; /* Allow horizontal scrolling if needed */
    -webkit-overflow-scrolling: touch; /* Smooth scrolling on iOS */
}

.pricing-table {
    width: 100%;
    min-width: 600px; /* Ensure table doesn't get too narrow */
    border-collapse: collapse;
    margin: 15px 0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-radius: 12px;
    overflow: hidden;
    background: white;
    font-size: 0.95rem; /* Slightly smaller font for better fit */
}

.pricing-table th, 
.pricing-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
    white-space: normal;
    word-wrap: break-word;
    line-height: 1.4;
}

.pricing-table th {
    background: var(--gradient);
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
}

.pricing-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.pricing-table tr:hover {
    background-color: #f0f4ff;
}

.pricing-table tbody tr:last-child td {
    border-bottom: none;
}

/* Remove mobile-specific stacked layout */
@media (max-width: 768px) {
    .pricing-table {
        min-width: 100%; /* Allow table to be responsive */
        font-size: 0.9rem; /* Slightly smaller font on mobile */
        display: table; /* Ensure table layout is maintained */
        border: 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        background: white;
    }
    
    /* Keep table header visible */
    .pricing-table thead {
        display: table-header-group;
    }
    
    /* Maintain table row structure */
    .pricing-table tr {
        display: table-row;
        margin-bottom: 0;
        background: transparent;
        border-radius: 0;
        box-shadow: none;
        padding: 0;
    }
    
    /* Maintain table cell structure */
    .pricing-table td {
        display: table-cell;
        text-align: left;
        padding: 10px 12px;
        border-bottom: 1px solid #f0f0f0;
        position: static;
        padding-left: 12px; /* Reset mobile-specific padding */
    }
    
    /* Remove mobile-specific pseudo-elements */
    .pricing-table td:before {
        display: none;
    }
    
    /* Ensure proper spacing */
    .pricing-table tr:nth-child(even) {
        background: #f9f9f9;
    }
    
    /* Adjust container for better scrolling */
    .pricing-table-container {
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        background: white;
        margin: 10px 0;
    }
}

/* Ensure table fits within container on all screens */
@media (max-width: 480px) {
    .pricing-table {
        font-size: 0.85rem;
    }
    
    .pricing-table th, 
    .pricing-table td {
        padding: 8px 10px;
    }
}

/* Additional mobile adjustments to maintain desktop layout */
@media (max-width: 768px) {
    .container {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    /* Ensure content doesn't overflow on mobile */
    .content-wrapper {
        overflow-x: auto;
        width: 100%;
    }
    
    /* Adjust section spacing for mobile */
    .section {
        padding: 30px 0 15px;
    }
    
    /* Maintain desktop-style dropdowns */
    .dropdown {
        margin-bottom: 15px;
    }
    
    .dropdown-btn {
        padding: 12px 16px;
        font-size: 15px;
    }
    
    .dropdown-content {
        padding: 12px;
    }
    
    /* Maintain gallery layout */
    .gallery {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 10px;
    }
}

/* Fix for very small screens */
@media (max-width: 480px) {
    .package-header h1 {
        font-size: 1.4rem;
    }
    
    .section-title {
        font-size: 1.3rem;
    }
    
    .cta-title {
        font-size: 1.2rem;
    }
    
    .cta-button {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
    
    /* Ensure pricing table is readable on very small screens */
    .pricing-table-container {
        font-size: 0.8rem;
    }
}

        /* Gallery Styles */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); /* Adjusted for mobile */
            gap: 12px; /* Reduced gap */
            margin: 20px 0; /* Reduced margin */
        }

        @media (max-width: 768px) {
            .gallery {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 10px;
            }
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.5s ease;
            aspect-ratio: 4/3;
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

        .gallery-caption {
            position: absolute;
            bottom: -100%;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 10px; /* Reduced padding */
            transition: all 0.5s ease;
            font-size: 13px; /* Smaller font */
        }

        .gallery-item:hover .gallery-caption {
            bottom: 0;
        }

        /* CTA Section */
        .cta-section {
            background: var(--gradient);
            padding: 40px 15px; /* Reduced padding */
            border-radius: 15px;
            margin: 30px 0; /* Reduced margin */
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .cta-title {
            font-size: 1.5rem; /* Smaller on mobile */
            color: white;
            margin-bottom: 15px; /* Reduced margin */
            position: relative;
            z-index: 2;
        }

        @media (max-width: 768px) {
            .cta-title {
                font-size: 1.3rem;
            }
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 12px; /* Reduced gap */
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
            margin-top: 20px; /* Reduced margin */
        }

        .cta-button {
            padding: 10px 20px; /* Reduced padding */
            background: white;
            color: var(--primary);
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 2px solid white;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 6px; /* Reduced gap */
            font-size: 0.9rem; /* Smaller font */
        }

        .cta-button:hover {
            background: transparent;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .cta-button i {
            font-size: 1em; /* Adjusted size */
        }

        /* Utility Classes */
        .highlight-box {
            background: rgba(255,255,255,0.2);
            padding: 10px; /* Reduced padding */
            border-radius: 8px;
            margin: 10px 0; /* Reduced margin */
            border-left: 4px solid white;
        }

        .duration-content {
            display: flex;
            align-items: center;
            gap: 10px; /* Reduced gap */
        }

        .duration-icon {
            font-size: 1.5rem; /* Smaller icon */
            color: var(--primary);
        }

        .duration-details h3 {
            margin-bottom: 5px;
            color: var(--primary);
            font-size: 1.1rem; /* Smaller font */
        }

        .duration-details p {
            color: var(--secondary);
            font-size: 0.85rem; /* Smaller font */
        }

        .place-card {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px; /* Reduced margin */
            padding-bottom: 12px; /* Reduced padding */
            border-bottom: 1px solid #f1f1f1;
        }
        
        .place-card:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .place-icon {
            font-size: 18px; /* Smaller icon */
            margin-right: 10px; /* Reduced margin */
            width: 40px; /* Smaller size */
            height: 40px; /* Smaller size */
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            flex-shrink: 0;
        }
        
        .place-content {
            flex: 1;
        }
        
        .place-content h3 {
            font-size: 15px; /* Smaller font */
            margin-bottom: 5px; /* Reduced margin */
            color: #333;
            display: flex;
            align-items: center;
        }
        
        .place-content h3:before {
            content: "•";
            color: #6a11cb;
            font-size: 18px; /* Smaller size */
            margin-right: 5px; /* Reduced margin */
        }
        
        .place-content p {
            color: #666;
            line-height: 1.5;
            font-size: 13px; /* Smaller font */
            margin-left: 22px; /* Reduced margin */
        }
/* Footer */
.site-footer {
  background-color: var(--secondary-color);
  color: white;
  padding: 40px 0 0; /* Reduced padding */
}

.footer-title {
  color: white;
  margin-bottom: 15px; /* Reduced margin */
  font-size: 1.1rem; /* Smaller font */
  position: relative;
  padding-bottom: 8px; /* Reduced padding */
}

.footer-title:after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  width: 40px; /* Smaller width */
  height: 2px;
  background: var(--primary-color);
}

.footer-links li {
  margin-bottom: 8px; /* Reduced margin */
}

.footer-links a {
  color: #bbb;
  transition: var(--transition);
  text-decoration: none;
}

.footer-links a:hover {
  color: white;
  padding-left: 5px;
}

.footer-contact {
  list-style: none;
  padding: 0;
}

.footer-contact li {
  margin-bottom: 10px; /* Reduced margin */
  display: flex;
  align-items: flex-start;
}

.footer-contact i {
  margin-right: 8px; /* Reduced margin */
  margin-top: 3px;
  min-width: 14px; /* Smaller size */
  color: var(--primary-color);
}

.footer-contact a {
  color: white;
  text-decoration: none;
  transition: var(--transition);
}

.footer-contact a:hover {
  color: var(--primary-color);
}

.social-links a {
  display: inline-block;
  width: 35px; /* Smaller size */
  height: 35px; /* Smaller size */
  background: rgba(255,255,255,0.1);
  border-radius: 50%;
  text-align: center;
  line-height: 35px; /* Adjusted line height */
  margin-right: 8px; /* Reduced margin */
  color: white;
  transition: var(--transition);
}

.social-links a:hover {
  background: var(--primary-color);
  transform: translateY(-3px);
}

.footer-bottom {
  border-top: 1px solid rgba(255,255,255,0.1);
  padding: 15px 0; /* Reduced padding */
  margin-top: 30px; /* Reduced margin */
}

/* Fix for contact info alignment in footer */
@media (min-width: 992px) {
  .footer-contact li {
    align-items: center;
  }
}

/* Contact Sidebar */
.contact-sidebar {
  position: fixed;
  bottom: 15px; /* Adjusted position */
  right: 15px; /* Adjusted position */
  display: flex;
  flex-direction: column;
  gap: 10px; /* Reduced gap */
  z-index: 9999;
}

.contact-btn {
  width: 45px; /* Smaller size */
  height: 45px; /* Smaller size */
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
  font-size: 20px; /* Smaller icon */
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  transition: all 0.3s ease-in-out;
  text-decoration: none;
}

.contact-btn:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 12px rgba(0,0,0,0.3);
}

/* Individual Colors */
.contact-btn.phone {
  background-color: #007bff; /* Blue */
}

.contact-btn.whatsapp {
  background-color: #25d366; /* WhatsApp Green */
}

.contact-btn.email {
  background-color: #ff4d4d; /* Red */
}

/* Responsive adjustments */
@media (max-width: 576px) {
  .contact-sidebar {
    bottom: 10px;
    right: 10px;
  }
  
  .contact-btn {
    width: 40px; /* Even smaller on very small screens */
    height: 40px; /* Even smaller on very small screens */
    font-size: 18px; /* Smaller icon */
  }
}

/* Fix for touch devices */
@media (hover: none) {
  .about-feature-box:hover {
    transform: none;
  }
  
  .gallery-item:hover img {
    transform: none;
  }
  
  .gallery-item:hover::after {
    opacity: 0;
  }
  
  .gallery-item:hover .gallery-caption {
    transform: translateY(100%);
  }
}

/* Prevent horizontal scroll */
html, body {
  max-width: 100%;
  overflow-x: hidden;
}

/* Additional responsive fixes */
@media (max-width: 768px) {
  .container {
    padding-left: 15px;
    padding-right: 15px;
  }
  
  /* Ensure content doesn't overflow on mobile */
  .content-wrapper {
    overflow-x: hidden;
  }
  
  /* Make sure pricing table is scrollable on mobile */
  .pricing-table-container {
    overflow-x: auto;
    width: 100%;
    -webkit-overflow-scrolling: touch;
  }
  
  /* Adjust spacing for mobile */
  .section {
    padding: 30px 0 15px;
  }
}

/* Fix for very small screens */
@media (max-width: 480px) {
  .package-header h1 {
    font-size: 1.4rem;
  }
  
  .section-title {
    font-size: 1.3rem;
  }
  
  .cta-title {
    font-size: 1.2rem;
  }
  
  .cta-button {
    padding: 8px 16px;
    font-size: 0.85rem;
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

    <!-- Hero Section -->
 <div class="hero-wrap js-fullheight" style="background-image: url('<?= htmlspecialchars($bgImage) ?>');">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-center" data-scrollax-parent="true">
                <!-- Hero content if needed -->
            </div>
        </div>
    </div>

    <!-- Image Grid Section -->
    <section class="image-grid-section">
        <div class="container">
            <div class="image-grid">
                <?php if(!empty($package_images)): ?>
                    <?php foreach($package_images as $index => $image): 
                        if (!empty($image['image_url'])) {
    if (preg_match('/^https?:\/\//', $image['image_url'])) {
        $bgsImage = $image['image_url']; // already full URL
    } else {
        $bgsImage = './admin/' . $image['image_url']; // prepend admin path
    }
} else {
    // fallback image
    $bgsImage = 'https://i.pinimg.com/736x/40/1a/0f/401a0fa7a0599fbf4a419d79974119cc.jpg';
}
                        ?>

                        <div class="grid-item <?= $index % 5 == 0 ? 'large' : '' ?> <?= $index > 4 ? 'extra' : '' ?>" 
                             style="background-image: url('<?= htmlspecialchars($bgsImage) ?>');">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default images if none in database -->
                    <div class="grid-item large" style="background-image: url('https://discoveringtemples.com/wp-content/uploads/wai-ganpati-ghat-wai-ganesh-mandir--1024x683.jpg');"></div>
                    <div class="grid-item" style="background-image: url('https://media.assettype.com/saamtv/2022-01/2c324274-417c-4836-bc37-6d61fa85468f/Saam_Templet_Banner_new___2022_01_17T101520_913.jpg');"></div>
                <?php endif; ?>
            </div>

            <?php if(count($package_images) > 5): ?>
                <div class="load-more-container">
                    <button class="load-more-btn">Show More</button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="container">
        <div class="package-header">
            <h1><?= htmlspecialchars($package['title']) ?></h1>
            <div class="package-subtitle"><?= htmlspecialchars($package['subtitle']) ?></div>
        </div>

        <div class="content-wrapper">
            <!-- Overview Section -->
            <div id="tour-details" class="section">
                <h2 class="section-title">🌸 Overview</h2>
                <p><?= nl2br(htmlspecialchars($package['overview'])) ?></p>

                <!-- Temple Gallery -->
                <div class="gallery">
                    <?php for($i = 0; $i < 3; $i++): ?>
                        <?php if(isset($package_images[$i])): 
                           
    if (preg_match('/^https?:\/\//',$package_images[$i]['image_url'])) {
        $pkImage =$package_images[$i]['image_url']; // already full URL
    } else {
        $pkImage = './admin/' . $package_images[$i]['image_url']; // prepend admin path
    }

  
                            ?>
                            <div class="gallery-item">
                                <img src="<?= htmlspecialchars($pkImage) ?>" 
                                     alt="<?= htmlspecialchars($package_images[$i]['caption'] ?: $package['title']) ?>" 
                                     class="gallery-image">
                                <div class="gallery-caption"><?= htmlspecialchars($package_images[$i]['caption'] ?: 'Tour Image') ?></div>
                            </div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Tour Type Section -->
            <div class="section">
                <h1 class="section-title">🌟 <?= htmlspecialchars($package['tour_type'] ?: 'Spiritual Tour') ?> Package 🌟</h1>
                <p style="font-size: 18px; margin-bottom: 20px;"><?= htmlspecialchars($package['short_description'] ?: '') ?></p>

                <div class="gallery">
                    <?php for($i = 3; $i < 6; $i++): ?>
                        <?php if(isset($package_images[$i])): ?>
                            <div class="gallery-item">
                                <img src="<?= htmlspecialchars($package_images[$i]['image_url']) ?>"
                                     alt="<?= htmlspecialchars($package_images[$i]['caption'] ?: $package['title']) ?>">
                                <div class="gallery-caption"><?= htmlspecialchars($package_images[$i]['caption'] ?: 'Tour Image') ?></div>
                            </div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Tour Route Dropdown -->
            <div class="dropdown">
                <button class="dropdown-btn">🛣 Tour Route</button>
                <div class="dropdown-content">
                    <div class="highlight-box">
                        <strong><?= htmlspecialchars($package['route'] ?: '') ?></strong>
                    </div>
                    <p style="margin-top: 15px; text-align: center;"><?= htmlspecialchars($package['route_description'] ?: 'A spiritually enriching journey through Maharashtra\'s sacred sites') ?></p>
                </div>
            </div>

            <!-- Duration Dropdown -->
            <div class="dropdown">
                <button class="dropdown-btn">⏳ Duration</button>
                <div class="dropdown-content">
                    <div class="duration-content">
                        <div class="duration-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="duration-details">
                            <h3><?= htmlspecialchars($package['duration'] ?: 'Full Day Tour') ?></h3>
                            <p>Total duration includes travel time between locations</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itinerary Dropdown -->
            <div class="dropdown">
                <button class="dropdown-btn">📅 Daily Itinerary</button>
                <div class="dropdown-content">
                    <div class="itinerary-container">
                        <table class="itinerary-table">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Activity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($itinerary_items as $item): ?>
                                    <?php
                                        $item = trim($item);
                                        if ($item === '') continue;
                                        
                                        // Improved parsing logic
                                        $time = '';
                                        $activity = $item;
                                        
                                        // Look for time patterns like "5:00 AM", "9:30 AM", etc.
                                        if (preg_match('/^(\d{1,2}:\d{2}\s*(?:AM|PM|am|pm)?)/', $item, $matches)) {
                                            $time = trim($matches[0]);
                                            $activity = trim(substr($item, strlen($time)));
                                            
                                            // Remove any leading dash or colon with spaces
                                            $activity = preg_replace('/^[\s\-:]+/', '', $activity);
                                        }
                                    ?>
                                    <tr>
                                        <td style="white-space: nowrap; font-weight: 500;"><?= htmlspecialchars($time) ?></td>
                                        <td><?= htmlspecialchars($activity) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="itinerary-notes">
                            <h4><i class="fas fa-info-circle"></i> Important Notes:</h4>
                            <ul>
                                <li>Timings are approximate and may vary depending on traffic and weather conditions</li>
                                <li>Please be ready at pickup location 10 minutes before scheduled time</li>
                                <li>Dress modestly for temple visits</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pickup & Drop Locations Dropdown -->
            <div class="dropdown">
                <button class="dropdown-btn">🚗 Pickup & Drop Locations</button>
                <div class="dropdown-content">
                    <div style="display: flex; flex-wrap: wrap; justify-content: center;">
                        <div style="margin: 10px; padding: 15px; background: #f0f4ff; border-radius: 5px; min-width: 200px;">
                            <h4 style="color: var(--primary); margin-bottom: 10px;">Standard Pickup</h4>
                            <ul style="list-style-type: none;">
                                <?php 
                                $standard_pickups = $package['standard_pickups'] ? explode(",", $package['standard_pickups']) : [];
                                foreach($standard_pickups as $location): ?>
                                    <li>• <?= htmlspecialchars(trim($location)) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div style="margin: 10px; padding: 15px; background: #f0f4ff; border-radius: 5px; min-width: 200px;">
                            <h4 style="color: var(--accent); margin-bottom: 10px;">Premium Pickup</h4>
                            <ul style="list-style-type: none;">
                                <?php 
                                $premium_pickups = $package['premium_pickups'] ? explode(",", $package['premium_pickups']) : [];
                                foreach($premium_pickups as $location): ?>
                                    <li>• <?= htmlspecialchars(trim($location)) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 15px; font-style: italic;"><?= htmlspecialchars($package['pickup_note'] ?: 'Custom pickup locations available on request') ?></p>
                </div>
            </div>

            <!-- Sacred Places Covered Dropdown -->
            <div class="dropdown">
                <button class="dropdown-btn">📍 Places Covered</button>
                <div class="dropdown-content">
                    <?php 
                    $places = $package['places_covered'] ? explode(",", $package['places_covered']) : [];
                    $icons = ['📍'];
                    $i = 0;
                    foreach($places as $place): ?>
                        <div class="place-card">
                            <div class="place-icon"><?= $icons[$i++] ?? '📍' ?></div>
                            <div class="place-content">
                                <h3><?= htmlspecialchars(trim($place)) ?></h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

           <!-- Pricing & Packages Dropdown -->
<div class="dropdown">
    <button class="dropdown-btn">💰 Pricing & Packages</button>
    <div class="dropdown-content">
        <div class="pricing-table-container">
             <div class="scroll-hint" style="text-align: center; font-size: 0.8rem; color: #666; padding: 5px;">
        <i class="fas fa-arrows-alt-h"></i> Scroll horizontally to view full table
    </div>
            <table class="pricing-table">
                <thead>
                    <tr>
                         <th>From</th>
                          <th>KM Limit</th>
                        <th>Vehicle Type</th>
                        <th>Capacity</th>
                        <th>Base Price</th>
                        <th>Discount Price</th>
                    </tr>
                </thead>
                <tbody>
                    <tr> 
                        <td data-label="From"><?= !empty($package['from_sedan']) ? htmlspecialchars($package['from_sedan']) : 'N/A'; ?></td>
                        <td data-label="KM Limit"><?= !empty($package['km_limit_sedan']) ? htmlspecialchars($package['km_limit_sedan']) : 'N/A'; ?></td>
                        <td data-label="Vehicle Type">Sedan</td>
                        <td data-label="Capacity">4 persons</td>
                        <td data-label="Base Price">
                            ₹<?= !empty($package['price_sedan']) && $package['price_sedan'] > 0 
                                ? number_format($package['price_sedan']) 
                                : 'N/A'; ?>
                        </td>
                        <td data-label="Discount Price">
                            ₹<?= !empty($package['discounted_price_sedan']) && $package['discounted_price_sedan'] > 0 
                                ? number_format($package['discounted_price_sedan']) 
                                : 'N/A'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="From"><?= !empty($package['from_suv']) ? htmlspecialchars($package['from_suv']) : 'N/A'; ?></td>
                        <td data-label="KM Limit"><?= !empty($package['km_limit_suv']) ? htmlspecialchars($package['km_limit_suv']) : 'N/A'; ?></td>
                        <td data-label="Vehicle Type">SUV</td>
                        <td data-label="Capacity">6 persons</td>
                        <td data-label="Base Price">
                            ₹<?= !empty($package['price_suv']) && $package['price_suv'] > 0 
                                ? number_format($package['price_suv']) 
                                : 'N/A'; ?>
                        </td>
                        <td data-label="Discount Price">
                            ₹<?= !empty($package['discounted_price_suv']) && $package['discounted_price_suv'] > 0 
                                ? number_format($package['discounted_price_suv']) 
                                : 'N/A'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="From"><?= !empty($package['from_traveller']) ? htmlspecialchars($package['from_traveller']) : 'N/A'; ?></td>
                        <td data-label="KM Limit"><?= !empty($package['km_limit_traveller']) ? htmlspecialchars($package['km_limit_traveller']) : 'N/A'; ?></td>
                        <td data-label="Vehicle Type">Tempo Traveller</td>
                        <td data-label="Capacity">10-12 persons</td>
                        <td data-label="Base Price">
                            ₹<?= !empty($package['price_traveller']) && $package['price_traveller'] > 0 
                                ? number_format($package['price_traveller']) 
                                : 'N/A'; ?>
                        </td>
                        <td data-label="Discount Price">
                            ₹<?= !empty($package['discounted_price_traveller']) && $package['discounted_price_traveller'] > 0 
                                ? number_format($package['discounted_price_traveller']) 
                                : 'N/A'; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
            <!-- Package Inclusions Dropdown -->
            <div class="dropdown">
                <button class="dropdown-btn">✅ Package Inclusions</button>
                <div class="dropdown-content">
                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin: 15px 0;">
                        <div style="flex: 1; min-width: 250px; background: #f0f4ff; padding: 15px; border-radius: 5px;">
                            <h4 style="color: var(--primary); margin-bottom: 10px;">Included Services</h4>
                            <ul>
                                <?php 
                                $inclusions = $package['includes'] ? explode(",", $package['includes']) : [];
                                foreach($inclusions as $item): ?>
                                    <li><?= htmlspecialchars(trim($item)) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div style="flex: 1; min-width: 250px; background: #fff8f8; padding: 15px; border-radius: 5px;">
                            <h4 style="color: var(--accent); margin-bottom: 10px;">Optional Add-ons</h4>
                            <ul>
                                <?php 
                                $addons = $package['optional_addons'] ? explode(",", $package['optional_addons']) : [];
                                foreach($addons as $item): ?>
                                    <li><?= htmlspecialchars(trim($item)) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tour Highlights Section -->
            <div class="section">
                <h2 class="section-title">📷 Tour Highlights</h2>
                <div class="gallery">
                    <?php for($i = 6; $i < 10; $i++): ?>
                        <?php if(isset($package_images[$i])): ?>
                            <div class="gallery-item">
                                <img src="<?= htmlspecialchars($package_images[$i]['image_url']) ?>" 
                                     alt="<?= htmlspecialchars($package_images[$i]['caption'] ?: $package['title']) ?>">
                                <div class="gallery-caption"><?= htmlspecialchars($package_images[$i]['caption'] ?: 'Tour Highlight') ?></div>
                            </div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="cta-section">
                <div class="cta-title">📞 Book Your <?= htmlspecialchars($package['tour_type'] ?: 'Spiritual') ?> Journey Today!</div>
                <p style="font-size: 18px; margin-bottom: 25px;">🌐 Website: <a href="<?= htmlspecialchars($package['website_url'] ?: '#') ?>" 
                       style="color: white; font-weight: bold; text-decoration: underline;"><?= htmlspecialchars(parse_url($package['website_url'] ?: 'mahabaleshwartour.com', PHP_URL_HOST)) ?></a>
                </p>
                <div class="cta-buttons">
                    <a href="tel:<?= htmlspecialchars($package['contact_number'] ?: '919004776037') ?>" class="cta-button">📞 <?= htmlspecialchars($package['contact_number'] ?: '9004776037') ?></a>
                   <a href="https://wa.me/91<?= preg_replace('/[^0-9]/', '', $package['whatsapp_number'] ?: $package['contact_number'] ?: '9763177055') ?>?text=<?= urlencode('Hello, I am interested in your tour package: ' . $package['title'] . '. Please share more details.') ?>" 
   target="_blank" 
   class="cta-button">💬 WhatsApp</a>

                </div>

                <div style="margin-top: 30px;">
                    <h3 style="font-size: 22px; margin-bottom: 15px;">⭐ Why Book With Us?</h3>
                    <div style="display: flex; justify-content: center; flex-wrap: wrap;">
                        <?php 
                        $benefits = $package['benefits'] ? explode(",", $package['benefits']) : [
                            'Local expert drivers',
                            'Flexible itinerary',
                            'Senior-citizen-friendly',
                            'No hidden charges',
                            'Customizable plans'
                        ];
                        foreach($benefits as $benefit): ?>
                            <div style="margin: 8px; padding: 12px; background: rgba(169, 167, 167, 0.2); border-radius: 5px; min-width: 200px; font-size: 14px;">
                                • <?= htmlspecialchars(trim($benefit)) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


<!-- Footer -->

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
// Fix for mobile scrolling issues
document.addEventListener('DOMContentLoaded', function() {
  // Prevent horizontal scroll
  document.body.style.overflowX = 'hidden';
  
  // Fix for touch devices
  if ('ontouchstart' in window) {
    document.documentElement.classList.add('touch-device');
  }
  
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;
      
      const targetElement = document.querySelector(targetId);
      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop - 70,
          behavior: 'smooth'
        });
        
        // Close mobile menu if open
        const navbarCollapse = document.querySelector('.navbar-collapse');
        if (navbarCollapse.classList.contains('show')) {
          const navbarToggler = document.querySelector('.navbar-toggler');
          navbarToggler.click();
        }
      }
    });
  });
  
  // Update current year in footer
  document.getElementById('current-year').textContent = new Date().getFullYear();
});


</script>

  
    <script>
        document.getElementById('current-year').textContent = new Date().getFullYear();
        
        // Dropdown functionality
        const dropdowns = document.querySelectorAll('.dropdown-btn');

        dropdowns.forEach(btn => {
            btn.addEventListener('click', function () {
                this.classList.toggle('active');
                const content = this.nextElementSibling;
                if (content.classList.contains('show')) {
                    content.classList.remove('show');
                } else {
                    // Close other open dropdowns
                    document.querySelectorAll('.dropdown-content').forEach(item => {
                        item.classList.remove('show');
                    });
                    document.querySelectorAll('.dropdown-btn').forEach(item => {
                        item.classList.remove('active');
                    });

                    this.classList.add('active');
                    content.classList.add('show');
                }
            });
        });

        // Close dropdowns when clicking outside
        window.addEventListener('click', function (e) {
            if (!e.target.matches('.dropdown-btn')) {
                document.querySelectorAll('.dropdown-content').forEach(item => {
                    item.classList.remove('show');
                });
                document.querySelectorAll('.dropdown-btn').forEach(item => {
                    item.classList.remove('active');
                });
            }
        });

        // Load More functionality for images
        const loadMoreBtn = document.querySelector('.load-more-btn');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function () {
                const extraItems = document.querySelectorAll('.extra');
                let itemsVisible = false;
                
                if (this.textContent === 'Show More') {
                    extraItems.forEach(item => {
                        item.style.display = 'block';
                    });
                    this.textContent = 'Show Less';
                    itemsVisible = true;
                } else {
                    extraItems.forEach(item => {
                        item.style.display = 'none';
                    });
                    this.textContent = 'Show More';
                    itemsVisible = false;
                }
            });
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

    <!-- Additional scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery-migrate-3.0.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.stellar.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/jquery.animateNumber.min.js"></script>
    <script src="js/bootstrap-datepicker.js"></script>
    <script src="js/scrollax.min.js"></script>
    
        <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
        <script src="js/google-map.js"></script>
        <script src="js/main.js"></script>
  
        <script>
// JavaScript to handle modal functionality
function openModal() {
    document.getElementById('enquiryModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('enquiryModal').style.display = 'none';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    const modal = document.getElementById('enquiryModal');
    if (event.target == modal) {
        closeModal();
    }
}

// Form submission handling
document.getElementById('enquiryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    // Here you would typically send the form data to your server
    alert('Thank you for your enquiry! We will contact you soon.');
    closeModal();
    this.reset();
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