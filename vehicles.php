<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Premium Car Rentals | Book Your Ride</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

     <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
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
        font-size: 0.85rem; /* Reduced from 0.9rem */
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
        font-size: 0.9rem; /* Reduced from 1rem */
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
        font-size: 1.2rem; /* Reduced from 1.3rem */
        font-weight: 700;
        color: var(--primary);
        line-height: 1;
    }

    .brand-links a {
        font-size: 0.75rem; /* Reduced from 0.8rem */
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
        font-size: 0.95rem; /* Slightly reduced */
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
        font-size: 1.2rem; /* Reduced from 1.3rem */
        font-weight: 700;
        margin-bottom: 8px;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }

    .service-desc {
        font-size: 0.85rem; /* Reduced from 0.9rem */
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
        font-size: 1.1rem; /* Reduced from 1.2rem */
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
        font-size: 0.95rem; /* Slightly reduced */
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
        font-size: 0.9rem; /* Slightly reduced */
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
        font-size: 0.9rem; /* Slightly reduced */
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
        
    /* ===== HERO SECTION ===== */
    .hero-section {
        background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.9)), url('https://images.unsplash.com/photo-1544636331-e26879cd4d9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0;
        text-align: center;
        margin-bottom: 50px;
    }
    
    .hero-section h1 {
        font-size: 2.8rem; /* Reduced from 3.5rem */
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .hero-section p {
        font-size: 1.1rem; /* Reduced from 1.2rem */
        max-width: 700px;
        margin: 0 auto 30px;
    }
    
    /* ===== VEHICLE SECTION ===== */
    .section-title {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }
    
    .section-title h2 {
        font-size: 2.2rem; /* Reduced from 2.5rem */
        color: var(--primary);
        font-weight: 700;
        display: inline-block;
        padding-bottom: 15px;
    }
    
    .section-title h2:after {
        content: '';
        position: absolute;
        width: 80px;
        height: 4px;
        background: var(--secondary);
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }
    
    /* ===== VEHICLE CARDS ===== */
    .vehicle-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 30px;
        height: 100%;
    }
    
    .vehicle-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
    }
    
    .vehicle-image {
        height: 250px;
        background-size: cover;
        background-position: center;
        position: relative;
        cursor: pointer;
        transition: transform 0.5s ease;
    }
    
    .vehicle-card:hover .vehicle-image {
        transform: scale(1.05);
    }
    
    .vehicle-info {
        padding: 20px;
    }
    
    .vehicle-info h3 {
        font-size: 1.3rem; /* Reduced from 1.5rem */
        margin-bottom: 15px;
        color: var(--primary);
        font-weight: 600;
    }
    
    .vehicle-details {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        font-size: 0.9rem; /* Reduced from 0.95rem */
    }
    
    .passenger-info, .km-info {
        display: flex;
        align-items: center;
        color: #666;
    }
    
    .passenger-info i, .km-info i {
        margin-right: 8px;
        color: var(--secondary);
    }
    
    .btn-book {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--secondary);
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-book:hover {
        background: var(--primary);
        color: white;
        transform: translateX(5px);
    }
    
    .btn-book .arrow {
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }
    
    .btn-book:hover .arrow {
        transform: translateX(5px);
    }
    
    .featured-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--accent);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .price-tag {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.9);
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 600;
        color: var(--primary);
    }
    
    /* ===== FILTER SECTION ===== */
    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 40px;
    }
    
    .filter-title {
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--primary);
    }
    
    .filter-option {
        margin-bottom: 10px;
    }
    
    .filter-option label {
        margin-left: 8px;
        cursor: pointer;
    }
    
    .filter-option input {
        cursor: pointer;
    }
    
    /* ===== ZOOM-IN ANIMATION ===== */
    .zoom-in {
        animation: zoom-in-out 0.5s ease;
    }
    
    @keyframes zoom-in-out {
        0% {
            transform: scale(0.9);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    /* ===== RESPONSIVE STYLES ===== */
    @media (max-width: 768px) {
        .hero-section {
            padding: 60px 0;
        }
        
        .hero-section h1 {
            font-size: 2.2rem; /* Reduced from 2.5rem */
        }
        
        .section-title h2 {
            font-size: 1.8rem; /* Reduced from 2rem */
        }
        
        .vehicle-details {
            flex-direction: column;
            gap: 10px;
        }
        
        .vehicle-image {
            height: 200px;
        }
        
        .vehicle-info h3 {
            font-size: 1.2rem; /* Reduced from 1.3rem */
        }
        
        .service-title {
            font-size: 1.1rem; /* Reduced from 1.1rem */
        }
    }
    
    @media (max-width: 576px) {
        .hero-section h1 {
            font-size: 1.8rem; /* Reduced from 2rem */
        }
        
        .hero-section p {
            font-size: 1rem;
        }
        
        .section-title h2 {
            font-size: 1.6rem; /* Reduced from 1.8rem */
        }
        
        .vehicle-info h3 {
            font-size: 1.1rem; /* Reduced from 1.3rem */
        }
        
        .vehicle-image {
            height: 180px;
        }
        
        .brand-name {
            font-size: 1rem; /* Reduced from 1.1rem */
        }
        
        .footer-title {
            font-size: 1rem; /* Reduced from 1.1rem */
        }
        
        .service-title {
            font-size: 1rem; /* Reduced from 1rem */
        }
        
        .service-desc {
            font-size: 0.8rem; /* Reduced from 0.85rem */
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
    <section class="hero-section">
        <div class="container">
            <h1>Premium Car Rentals</h1>
            <p>Discover our fleet of comfortable and reliable vehicles for your next journey. From compact cars to spacious SUVs, we have the perfect ride for every occasion.</p>
            <a href="#vehicles" class="btn btn-light btn-lg">Explore Our Fleet</a>
        </div>
    </section>

    <!-- Vehicles Section -->
    <section id="vehicles" class="container">
        <div class="section-title">
            <h2>Our Fleet</h2>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-3">
                    <h5 class="filter-title">Passenger Capacity</h5>
                    <div class="filter-option">
                        <input type="checkbox" id="passengers-4" checked>
                        <label for="passengers-4">Up to 4 Passengers</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="passengers-5" checked>
                        <label for="passengers-5">5 Passengers</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="passengers-7" checked>
                        <label for="passengers-7">7 Passengers</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="passengers-12" checked>
                        <label for="passengers-12">12+ Passengers</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <h5 class="filter-title">Vehicle Type</h5>
                    <div class="filter-option">
                        <input type="checkbox" id="type-sedan" checked>
                        <label for="type-sedan">Sedan</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="type-suv" checked>
                        <label for="type-suv">SUV/MPV</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="type-van" checked>
                        <label for="type-van">Van</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <h5 class="filter-title">Price Range</h5>
                    <div class="filter-option">
                        <input type="checkbox" id="price-low" checked>
                        <label for="price-low">Economy (₹10-15/km)</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price-medium" checked>
                        <label for="price-medium">Standard (₹16-20/km)</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price-high" checked>
                        <label for="price-high">Premium (₹21+/km)</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <h5 class="filter-title">Features</h5>
                    <div class="filter-option">
                        <input type="checkbox" id="feature-ac">
                        <label for="feature-ac">Air Conditioning</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="feature-luggage">
                        <label for="feature-luggage">Extra Luggage Space</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Cards -->
        <div class="row">
            <!-- Vehicle 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/ertiga.avif');">
                        <div class="featured-badge">Popular</div>
                        <div class="price-tag">₹18/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Maruti Ertiga</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 7 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 18-20 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Maruti Ertiga for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/swift.jpg');">
                        <div class="price-tag">₹14/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Swift Dzire</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 4 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 22-24 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Swift Dzire for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/innova crysta.png');">
                        <div class="featured-badge">Premium</div>
                        <div class="price-tag">₹22/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Innova Crysta</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 7 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 13-15 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Innova Crysta for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/innova hycross.png');">
                        <div class="featured-badge">Luxury</div>
                        <div class="price-tag">₹25/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Toyota Innova Hycross</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 7 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 16-18 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Toyota Innova Hycross for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/kia carens.avif');">
                        <div class="price-tag">₹19/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Kia Carens</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 7 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 16-18 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Kia Carens for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/honda city.webp');">
                        <div class="price-tag">₹16/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Honda City</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 4 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 17-19 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Honda City for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 7 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/aura.webp');">
                        <div class="price-tag">₹13/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Aura</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 5 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 20-22 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Aura for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 8 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/wagnor.webp');">
                        <div class="price-tag">₹12/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Wagnor</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 4 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 18-20 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Wagnor for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Vehicle 9 -->
            <div class="col-md-6 col-lg-4">
                <div class="vehicle-card zoom-in">
                    <div class="vehicle-image" style="background-image: url('images/tempo traveller1.avif');">
                        <div class="featured-badge">Group Travel</div>
                        <div class="price-tag">₹35/km</div>
                    </div>
                    <div class="vehicle-info">
                        <h3>Tempo Traveller</h3>
                        <div class="vehicle-details">
                            <div class="passenger-info">
                                <i class="fas fa-users"></i> 12 Passengers
                            </div>
                            <div class="km-info">
                                <i class="fas fa-road"></i> 10-12 km/l
                            </div>
                        </div>
                        <a href="https://wa.me/919763177055?text=Hi! I want to book Tempo Traveller for my journey." class="btn-book" target="_blank">
                            <span>Book Now</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
</body>
</html>