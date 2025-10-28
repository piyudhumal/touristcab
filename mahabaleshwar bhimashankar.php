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

        /* Breadcrumb */
        .breadcrumb {
            background-color: #f8f9fa;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .breadcrumb a {
            color: #3498db;
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        
        .breadcrumb .active {
            color: #6c757d;
        }

        /* Typography */
        h1, h2, h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        h1 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 30px;
            color: #2980b9;
            position: relative;
        }
        
        h1:after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, #3498db, #2c3e50);
            margin: 10px auto;
            border-radius: 2px;
        }
        
        h2 {
            font-size: 1.8rem;
            color: #3498db;
            border-left: 4px solid #3498db;
            padding-left: 10px;
            margin-top: 30px;
        }
        
        h3 {
            font-size: 1.4rem;
            color: #2c3e50;
        }
        
        p {
            margin-bottom: 15px;
            font-size: 1.05rem;
        }
        
        /* Section Styles */
        .intro-section {
            background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), url('https://images.unsplash.com/photo-1589559703993-8c8c44d355a0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            padding: 40px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .highlight {
            color: #e74c3c;
            font-weight: 600;
        }
        
        /* Card Styles */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background: #3498db;
            color: white;
            padding: 15px;
            text-align: center;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        /* Pricing Table */
        .pricing-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .pricing-table th {
            background: #2c3e50;
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        .pricing-table tr:nth-child(even) {
            background: #f2f2f2;
        }
        
        .pricing-table tr:hover {
            background: #e3f2fd;
        }
        
        .pricing-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        
        .book-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .book-btn:hover {
            background: #c0392b;
        }
        
        /* Features Section */
        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin: 30px 0;
        }
        
        .feature {
            flex: 0 0 48%;
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .feature-icon {
            font-size: 2rem;
            color: #3498db;
            margin-bottom: 10px;
        }
        
        /* Testimonials */
        .testimonials {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        
        .testimonial {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
        }
        
        .testimonial:before {
            content: """;
            font-size: 4rem;
            color: #3498db;
            opacity: 0.2;
            position: absolute;
            top: 10px;
            left: 10px;
        }
        
        .testimonial-author {
            font-weight: 600;
            margin-top: 15px;
            color: #2c3e50;
        }
        
        /* FAQ Section */
        .faq-item {
            margin-bottom: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .faq-question {
            background: #3498db;
            color: white;
            padding: 15px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .faq-answer {
            padding: 15px;
            display: none;
        }
        
        .faq-item.active .faq-answer {
            display: block;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(to right, #3498db, #2c3e50);
            color: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            margin: 40px 0;
        }
        
        .cta-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .cta-btn:hover {
            background: #c0392b;
        }
        
        /* SEO Section */
        .seo-section {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .seo-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .seo-section ul {
            padding-left: 20px;
        }
        
        .seo-section li {
            margin-bottom: 10px;
        }
        
        .seo-highlight {
            background-color: #e3f2fd;
            padding: 15px;
            border-left: 4px solid #3498db;
            margin: 15px 0;
        }
        
        /* Journey Info */
        .journey-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin: 30px 0;
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
        }
        
        .journey-item {
            flex: 0 0 48%;
            margin-bottom: 15px;
        }
        
        .journey-item strong {
            color: #3498db;
        }
        
        /* Image Gallery */
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin: 30px 0;
        }
        
        .gallery-item {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
        }
        
        .gallery-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        
        /* Spiritual Package Styles */
        .spiritual-package {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .package-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .package-feature {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        
        /* Temple Info Section */
        .temple-info {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .temple-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .temple-highlight {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .temple-highlight i {
            font-size: 2rem;
            color: #3498db;
            margin-bottom: 10px;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .card-container, .testimonials, .image-gallery, .temple-highlights {
                grid-template-columns: 1fr;
            }
            
            .feature, .journey-item {
                flex: 0 0 100%;
            }
            
            .pricing-table {
                display: block;
                overflow-x: auto;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            .intro-section {
                padding: 25px;
            }
            
            .journey-info {
                padding: 15px;
            }
            
            .package-features {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .cta-section {
                padding: 25px;
            }
            
            .spiritual-package {
                padding: 20px;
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

  <div class="container my-5">
        <!-- Breadcrumb for better SEO -->
        <nav aria-label="breadcrumb" class="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="routes.php">Routes</a></li>
                <li class="breadcrumb-item active" aria-current="page">Mahabaleshwar to Bhimashankar Cab Service</li>
            </ol>
        </nav>
        
        <h1>Mahabaleshwar to Bhimashankar Cab Service | Spiritual Journey Taxi | Tourist Cab</h1>
        
        <section class="intro-section">
            <p>Embark on a spiritual journey from the beautiful hill station of Mahabaleshwar to the sacred Jyotirlinga of Bhimashankar with our reliable <span class="highlight">Mahabaleshwar to Bhimashankar cab service</span>. This pilgrimage route takes you through some of Maharashtra's most scenic landscapes, connecting two spiritually significant destinations.</p>
            
            <p>The distance from Mahabaleshwar to Bhimashankar is approximately <span class="highlight">180 km</span>, which typically takes around <span class="highlight">5-6 hours</span> by road. This journey through the Western Ghats offers breathtaking views and a peaceful transition from one spiritual destination to another.</p>
        </section>
        
        <!-- Journey Information -->
        <div class="journey-info">
            <div class="journey-item">
                <strong>Distance:</strong> 180 km
            </div>
            <div class="journey-item">
                <strong>Travel Time:</strong> 5-6 hours
            </div>
            <div class="journey-item">
                <strong>Best Time to Travel:</strong> October to March
            </div>
            <div class="journey-item">
                <strong>Route:</strong> Mahabaleshwar → Satara → Pune → Bhimashankar
            </div>
            <div class="journey-item">
                <strong>Road Type:</strong> Mix of highway and ghat roads
            </div>
            <div class="journey-item">
                <strong>Spiritual Significance:</strong> One of the 12 Jyotirlingas
            </div>
        </div>
        
        <!-- Spiritual Package -->
        <div class="spiritual-package">
            <h2 style="color: white; border-left: none; text-align: center;">Spiritual Journey Package</h2>
            <p style="text-align: center; font-size: 1.1rem;">Complete 2-day pilgrimage package from Mahabaleshwar to Bhimashankar</p>
            <div class="package-features">
                <div class="package-feature">
                    <i class="fas fa-car" style="color: white; font-size: 1.5rem;"></i>
                    <h4>AC Cab Service</h4>
                    <p>Comfortable journey both ways</p>
                </div>
                <div class="package-feature">
                    <i class="fas fa-hotel" style="color: white; font-size: 1.5rem;"></i>
                    <h4>Temple Stay</h4>
                    <p>Basic accommodation near temple</p>
                </div>
                <div class="package-feature">
                    <i class="fas fa-utensils" style="color: white; font-size: 1.5rem;"></i>
                    <h4>Prasad Meals</h4>
                    <p>Simple vegetarian meals</p>
                </div>
                <div class="package-feature">
                    <i class="fas fa-hands-praying" style="color: white; font-size: 1.5rem;"></i>
                    <h4>Puja Arrangement</h4>
                    <p>Basic temple rituals included</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <button class="cta-btn" style="background: #e74c3c; color: white;">Book Spiritual Package</button>
            </div>
        </div>
        
        <!-- Temple Information -->
        <div class="temple-info">
            <h2>About Bhimashankar Temple</h2>
            <p>Bhimashankar Temple is one of the 12 Jyotirlinga shrines of Lord Shiva in India. Located in the Sahyadri hills of Pune district, this ancient temple holds immense spiritual significance and is surrounded by the beautiful Bhimashankar Wildlife Sanctuary.</p>
            
            <div class="temple-highlights">
                <div class="temple-highlight">
                    <i class="fas fa-history"></i>
                    <h4>Historical Significance</h4>
                    <p>Dating back to 13th century, built by Nana Phadnavis</p>
                </div>
                <div class="temple-highlight">
                    <i class="fas fa-mountain"></i>
                    <h4>Location</h4>
                    <p>Situated at 3,250 feet in Sahyadri hills</p>
                </div>
                <div class="temple-highlight">
                    <i class="fas fa-tree"></i>
                    <h4>Wildlife Sanctuary</h4>
                    <p>Home to diverse flora and fauna</p>
                </div>
                <div class="temple-highlight">
                    <i class="fas fa-water"></i>
                    <h4>River Origin</h4>
                    <p>Source of Bhima river</p>
                </div>
            </div>
        </div>
        
        <!-- Image Gallery -->
        <h2>Journey Highlights</h2>
        <div class="image-gallery">
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1594736797933-d0b64c9c53f8?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Mahabaleshwar Hill Station - Starting Point for Bhimashankar Trip">
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1589559703993-8c8c44d355a0?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Western Ghats - Scenic Route to Bhimashankar">
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1548013147-b861efabdef3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Bhimashankar Temple - Spiritual Destination">
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1589559703993-8c8c44d355a0?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Bhimashankar Wildlife Sanctuary - Natural Beauty">
            </div>
        </div>
        
        <h2>Popular Stops En Route to Bhimashankar</h2>
        <div class="card-container">
            <div class="card">
                <img src="https://images.unsplash.com/photo-1594736797933-d0b64c9c53f8?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="Satara City - Historical Stop between Mahabaleshwar and Bhimashankar">
                <div class="card-header">
                    <h3>Satara</h3>
                </div>
                <div class="card-body">
                    <p>The historical city of Satara offers a glimpse into Maratha history. Visit the Satara Fort or enjoy local snacks at one of the many eateries along the highway.</p>
                </div>
            </div>
            
            <div class="card">
                <img src="https://images.unsplash.com/photo-1582142306909-19569da7b6f3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="Pune City - Major City Stop">
                <div class="card-header">
                    <h3>Pune</h3>
                </div>
                <div class="card-body">
                    <p>Break your journey in Pune for lunch and visit to famous temples like Dagdusheth Halwai Ganpati or Parvati Hill Temple for additional spiritual blessings.</p>
                </div>
            </div>
            
            <div class="card">
                <img src="https://images.unsplash.com/photo-1589559703993-8c8c44d355a0?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="Ghat Section - Scenic Mountain Roads">
                <div class="card-header">
                    <h3>Ghat Section</h3>
                </div>
                <div class="card-body">
                    <p>The final approach to Bhimashankar involves driving through beautiful ghat roads with lush green forests, waterfalls, and panoramic views of the Western Ghats.</p>
                </div>
            </div>
        </div>
        
        <h2>Cab Fare from Mahabaleshwar to Bhimashankar</h2>
        <table class="pricing-table">
            <thead>
                <tr>
                    <th>Car Name</th>
                    <th>Vehicle Type</th>
                    <th>One Way</th>
                    <th>Round Trip</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Swift Dzire, Etios</td>
                    <td>Sedan (4 + 1)</td>
                    <td>Rs.13/KM</td>
                    <td>Rs.12/KM</td>
                    <td><button class="book-btn">Book Now</button></td>
                </tr>
                <tr>
                    <td>Maruti Ertiga, XL6</td>
                    <td>SUV (6 + 1)</td>
                    <td>Rs.15/KM</td>
                    <td>Rs.14/KM</td>
                    <td><button class="book-btn">Book Now</button></td>
                </tr>
                <tr>
                    <td>Kiya Carens</td>
                    <td>Premium SUV (6 + 1)</td>
                    <td>Rs.17/KM</td>
                    <td>Rs.16/KM</td>
                    <td><button class="book-btn">Book Now</button></td>
                </tr>
                <tr>
                    <td>Toyota Innova</td>
                    <td>Premium SUV (7 + 1)</td>
                    <td>Rs.18/KM</td>
                    <td>Rs.17/KM</td>
                    <td><button class="book-btn">Book Now</button></td>
                </tr>
                <tr>
                    <td>Toyota Innova Crysta</td>
                    <td>Premium SUV (6 + 1)</td>
                    <td>Rs.20/KM</td>
                    <td>Rs.19/KM</td>
                    <td><button class="book-btn">Book Now</button></td>
                </tr>
                <tr>
                    <td>Toyota Innova Crysta</td>
                    <td>Premium SUV (7 + 1)</td>
                    <td>Rs.22/KM</td>
                    <td>Rs.21/KM</td>
                    <td><button class="book-btn">Book Now</button></td>
                </tr>
            </tbody>
        </table>
        
        <div class="note">
            <p><strong>Note:</strong></p>
            <ul>
                <li>Minimum 300km Daily Average for round trips</li>
                <li>Toll, Driver Allowance, Parking Extra</li>
                <li>KM Calculate Office to Office</li>
                <li>Night charges applicable after 10 PM</li>
                <li>Extra charges for temple entry vehicle permit</li>
            </ul>
        </div>
        
        <h2>Why Choose Tourist Cab for Mahabaleshwar to Bhimashankar Trip?</h2>
        <div class="features">
            <div class="feature">
                <div class="feature-icon">🛕</div>
                <h3>Pilgrimage Specialists</h3>
                <p>We understand the unique needs of spiritual travelers and provide services tailored for pilgrimage journeys.</p>
            </div>
            
            <div class="feature">
                <div class="feature-icon">🚗</div>
                <h3>Ghat Road Experts</h3>
                <p>Our drivers are experienced in navigating the challenging ghat roads leading to Bhimashankar.</p>
            </div>
            
            <div class="feature">
                <div class="feature-icon">⏰</div>
                <h3>Flexible Darshan Timing</h3>
                <p>We coordinate with temple timings to ensure you get the best darshan experience.</p>
            </div>
            
            <div class="feature">
                <div class="feature-icon">💰</div>
                <h3>Transparent Pricing</h3>
                <p>No hidden charges. Clear breakdown of all costs including temple-related expenses.</p>
            </div>
        </div>
        
        <!-- SEO Section -->
        <div class="seo-section">
            <h2>Mahabaleshwar to Bhimashankar Cab Service - Spiritual Journey Made Easy</h2>
            <p>Planning a spiritual journey from the beautiful hill station of Mahabaleshwar to the sacred Jyotirlinga of Bhimashankar? Our <span class="highlight">Mahabaleshwar to Bhimashankar cab service</span> offers the perfect combination of comfort, reliability, and spiritual convenience for your pilgrimage. This journey connects two of Maharashtra's most significant destinations through the scenic Western Ghats.</p>
            
            <div class="seo-highlight">
                <h3>Benefits of Choosing Our Bhimashankar Cab Service</h3>
                <ul>
                    <li><strong>Spiritual Guidance:</strong> Drivers familiar with temple rituals and timings</li>
                    <li><strong>Comfortable Vehicles:</strong> AC cars perfect for long spiritual journeys</li>
                    <li><strong>Route Expertise:</strong> Knowledge of best routes and stops for pilgrimage</li>
                    <li><strong>Flexible Packages:</strong> Options for one-day darshan or extended spiritual retreats</li>
                    <li><strong>Safe Journey:</strong> Experienced drivers for ghat road navigation</li>
                </ul>
            </div>
            
            <p>The journey from Mahabaleshwar to Bhimashankar takes you through diverse landscapes - from the cool climate of Mahabaleshwar to the spiritual ambiance of Bhimashankar. This route is particularly beautiful during monsoon when the Western Ghats are lush green and waterfalls are in full flow. Our cab service ensures you can focus on your spiritual experience while we handle the travel logistics.</p>
            
            <h3>Ideal for Various Spiritual Needs</h3>
            <p>Our Mahabaleshwar to Bhimashankar cab service is perfect for:</p>
            <ul>
                <li><strong>Individual Pilgrimage:</strong> Personal spiritual journeys</li>
                <li><strong>Family Yatra:</strong> Family trips for religious purposes</li>
                <li><strong>Special Occasions:</strong> Mahashivratri, Shravan month special trips</li>
                <li><strong>Spiritual Tourism:</strong> Combining devotion with sightseeing</li>
                <li><strong>Group Pilgrimage:</strong> Organized trips for religious groups</li>
            </ul>
        </div>
        
        <h2>2-Day Spiritual Package</h2>
        <div class="card">
            <div class="card-header">
                <h3>Complete Pilgrimage Experience</h3>
            </div>
            <div class="card-body">
                <p><strong>Day 1:</strong> Morning departure from Mahabaleshwar. Scenic drive through Western Ghats with stops at Satara and Pune for lunch. Evening arrival at Bhimashankar. Check into accommodation and evening darshan at the temple.</p>
                <p><strong>Day 2:</strong> Early morning special darshan and puja at Bhimashankar Temple. After breakfast, explore the surrounding areas and wildlife sanctuary. After lunch, departure from Bhimashankar with drop back in Mahabaleshwar by evening.</p>
                <p>This spiritual package includes AC cab, basic accommodation, meals, and assistance with temple rituals.</p>
            </div>
        </div>
        
        <h2>What Our Pilgrims Say</h2>
        <div class="testimonials">
            <div class="testimonial">
                <p>"We booked the spiritual package for our family pilgrimage to Bhimashankar. The driver was very respectful and understood our religious needs. The accommodation arranged was basic but clean and close to the temple."</p>
                <div class="testimonial-author">- Sunil Patil, Devotee</div>
            </div>
            
            <div class="testimonial">
                <p>"The journey from Mahabaleshwar to Bhimashankar was smooth and comfortable. The driver knew the best routes and temple timings. We got excellent darshan without any hassle."</p>
                <div class="testimonial-author">- Meera Deshpande, Spiritual Traveler</div>
            </div>
            
            <div class="testimonial">
                <p>"As senior citizens, we were worried about the ghat roads to Bhimashankar. But the driver was extremely careful and the vehicle was comfortable. The spiritual package was good value for money."</p>
                <div class="testimonial-author">- Ramesh Joshi, Senior Pilgrim</div>
            </div>
        </div>
        
        <h2>Frequently Asked Questions</h2>
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    What is the best time to visit Bhimashankar from Mahabaleshwar?
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>October to March is ideal with pleasant weather. Monsoon (June-September) is beautiful but roads can be challenging. Summer (April-May) is manageable but can be warm.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    Are there any special arrangements for senior citizens?
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>Yes, we provide extra assistance for senior citizens including help with temple stairs, priority darshan arrangements, and comfortable vehicles with easy entry/exit.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    Can we visit other nearby temples during the journey?
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>Absolutely! We can include visits to other significant temples along the route like Ozar Ganpati, Lenyadri, or Morgaon with prior planning.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    Is photography allowed in Bhimashankar Temple?
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>Photography inside the main temple sanctum is generally not allowed. However, you can take photos of the temple architecture from outside and in the premises.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    What should we carry for the Bhimashankar trip?
                    <span>+</span>
                </div>
                <div class="faq-answer">
                    <p>Carry light woolens (even in summer), comfortable walking shoes, basic medicines, cash for donations, and traditional attire for temple visit. Also carry water and snacks for the journey.</p>
                </div>
            </div>
        </div>
        
        <div class="cta-section">
            <h2>Ready for Your Spiritual Journey?</h2>
            <p>Embark on a divine journey from Mahabaleshwar to Bhimashankar with our reliable cab service. Experience comfort, convenience, and spiritual fulfillment in one package!</p>
            <button class="cta-btn">Book Your Spiritual Journey Now</button>
            <p class="mt-3">For instant booking and spiritual package details, call us: <a href="tel:+919763177055" style="color: white; text-decoration: underline;">+91 9763177055</a></p>
            <p><small>Special discounts for group pilgrimages and senior citizens!</small></p>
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
    })
});
</script>

 <script>
        // FAQ Toggle Functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                faqItem.classList.toggle('active');
                
                // Toggle the plus/minus icon
                const icon = question.querySelector('span');
                icon.textContent = faqItem.classList.contains('active') ? '-' : '+';
            });
        });
        
        // Simple booking button functionality
        document.querySelectorAll('.book-btn, .cta-btn').forEach(button => {
            button.addEventListener('click', () => {
                alert('Thank you for your interest in our Mahabaleshwar to Bhimashankar spiritual journey! Please contact us at +91 9763177055 to complete your booking.');
            });
        });
        
        // Set current year in footer if needed
        if(document.getElementById('current-year')) {
            document.getElementById('current-year').textContent = new Date().getFullYear();
        }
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