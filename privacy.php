<!DOCTYPE html>
<html lang="en">

<head>
    <title>Privacy Policy | Tourist Cab - Premium Cab Services in Mahabaleshwar</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Read our privacy policy to understand how Tourist Cab protects your personal information and data security practices.">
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

    /* ===== PRIVACY POLICY STYLES ===== */
    .privacy-policy {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        color: #333;
    }

    .policy-header {
        text-align: center;
        margin-bottom: 3rem;
        padding: 2rem 0;
        border-bottom: 2px solid #e0e0e0;
    }

    .policy-header h1 {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .subtitle {
        font-size: 1.2rem;
        color: #666;
    }

    .quick-nav {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 3rem;
        flex-wrap: wrap;
    }

   

    .nav-item:hover {
        background: #e9ecef;
        transform: translateY(-2px);
    }

    .nav-item.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .policy-section {
        display: none;
        margin-bottom: 3rem;
        animation: fadeIn 0.5s ease;
    }

    .policy-section.active {
        display: block;
    }

    .policy-section h2 {
        color: var(--primary);
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
        border-bottom: 2px solid var(--light);
        padding-bottom: 0.5rem;
    }

    /* Information Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin: 2rem 0;
    }

    .info-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s ease;
        border: 1px solid #e9ecef;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .info-card .icon {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: var(--primary);
    }

    .info-card h3 {
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    /* Usage List */
    .usage-list {
        margin: 2rem 0;
    }

    .usage-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .usage-item .check {
        color: var(--success);
        font-weight: bold;
        font-size: 1.2rem;
    }

    .consent-notice {
        background: #e8f5e8;
        padding: 1.5rem;
        border-radius: 8px;
        margin: 2rem 0;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        border-left: 4px solid var(--success);
    }

    .consent-notice .icon {
        font-size: 1.5rem;
        color: var(--success);
    }

    /* Security Features */
    .security-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin: 2rem 0;
    }

    .security-item {
        text-align: center;
        padding: 1.5rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .security-icon {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: var(--primary);
    }

    .security-promise {
        background: #fff3cd;
        padding: 1.5rem;
        border-radius: 8px;
        border-left: 4px solid var(--warning);
        margin: 2rem 0;
    }

    /* Rights Grid */
    .rights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin: 2rem 0;
    }

    .right-card {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-left: 4px solid var(--primary);
        transition: transform 0.3s ease;
    }

    .right-card:hover {
        transform: translateY(-3px);
    }

    .right-card h4 {
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .contact-cta {
        background: var(--primary);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        text-align: center;
        margin: 2rem 0;
    }

    .contact-btn {
        background: white;
        color: var(--primary);
        border: none;
        padding: 1rem 2rem;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 1rem;
        transition: transform 0.3s ease;
    }

    .contact-btn:hover {
        transform: scale(1.05);
    }

    /* Policy Links */
    .policy-links {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .policy-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-radius: 8px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
    }

    .policy-link:hover {
        background: #e9ecef;
        transform: translateY(-2px);
        text-decoration: none;
        color: #333;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .privacy-policy {
            padding: 1rem;
        }
        
        .policy-header h1 {
            font-size: 2rem;
        }
        
        .quick-nav {
            flex-direction: column;
        }
        
        .info-grid,
        .security-features,
        .rights-grid {
            grid-template-columns: 1fr;
        }
        
        .policy-links {
            flex-direction: column;
            align-items: center;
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
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                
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

<!-- Privacy Policy Content -->
<div class="privacy-policy">
    <!-- Header Section -->
    <div class="policy-header">
        <h1>Your Privacy Matters</h1>
        <p class="subtitle">Transparent, Secure, and Always Respectful of Your Data</p>
    </div>

    <!-- Quick Navigation -->
    <div class="quick-nav">
        <div class="nav-item active" data-section="information">Information We Collect</div>
        <div class="nav-item" data-section="usage">How We Use It</div>
        <div class="nav-item" data-section="security">Data Security</div>
        <div class="nav-item" data-section="rights">Your Rights</div>
    </div>

    <!-- Information We Collect Section -->
    <section id="information" class="policy-section active">
        <h2>📋 Information We Collect</h2>
        <p>We only gather what's essential to create your perfect travel experience:</p>
        
        <div class="info-grid">
            <div class="info-card">
                <div class="icon">👤</div>
                <h3>Personal Details</h3>
                <p>Name, contact information, and identification details needed for your travels</p>
            </div>
            
            <div class="info-card">
                <div class="icon">📅</div>
                <h3>Booking Preferences</h3>
                <p>Travel dates, tour choices, accommodation details, and special requirements</p>
            </div>
            
            <div class="info-card">
                <div class="icon">💳</div>
                <h3>Payment Information</h3>
                <p>Billing address and transaction history (we never store full credit card numbers)</p>
            </div>
            
            <div class="info-card">
                <div class="icon">🔧</div>
                <h3>Technical Data</h3>
                <p>Browser type, device information, and website analytics to improve your experience</p>
            </div>
        </div>
    </section>

    <!-- How We Use Information Section -->
    <section id="usage" class="policy-section">
        <h2>🎯 How We Use Your Information</h2>
        <p>Your data helps us deliver exceptional service while respecting your privacy:</p>
        
        <div class="usage-list">
            <div class="usage-item">
                <span class="check">✓</span>
                <div>
                    <strong>Service Delivery</strong>
                    <p>Processing bookings and arranging your travel arrangements</p>
                </div>
            </div>
            
            <div class="usage-item">
                <span class="check">✓</span>
                <div>
                    <strong>Personalized Experience</strong>
                    <p>Tailoring recommendations to match your travel preferences</p>
                </div>
            </div>
            
            <div class="usage-item">
                <span class="check">✓</span>
                <div>
                    <strong>Customer Support</strong>
                    <p>Providing prompt assistance and resolving any issues</p>
                </div>
            </div>
            
            <div class="usage-item">
                <span class="check">✓</span>
                <div>
                    <strong>Service Improvement</strong>
                    <p>Analyzing trends to enhance our tours and offerings</p>
                </div>
            </div>
        </div>
        
        <div class="consent-notice">
            <div class="icon">💌</div>
            <div>
                <h4>Marketing Communications</h4>
                <p>We only send promotional offers and updates with your explicit consent. You can opt-out anytime.</p>
            </div>
        </div>
    </section>

    <!-- Data Security Section -->
    <section id="security" class="policy-section">
        <h2>🛡️ Our Security Commitment</h2>
        <p>We protect your information with enterprise-grade security measures:</p>
        
        <div class="security-features">
            <div class="security-item">
                <div class="security-icon">🔒</div>
                <h4>Encrypted Infrastructure</h4>
                <p>Secure servers with advanced encryption protocols</p>
            </div>
            
            <div class="security-item">
                <div class="security-icon">📊</div>
                <h4>Regular Audits</h4>
                <p>Continuous security assessments and vulnerability testing</p>
            </div>
            
            <div class="security-item">
                <div class="security-icon">👥</div>
                <h4>Limited Access</h4>
                <p>Strict need-to-know basis for all team members</p>
            </div>
            
            <div class="security-item">
                <div class="security-icon">💳</div>
                <h4>Secure Payments</h4>
                <p>PCI-compliant partners for all financial transactions</p>
            </div>
        </div>
        
        <div class="security-promise">
            <h4>Our Promise to You</h4>
            <p>We will <strong>never sell, rent, or trade</strong> your personal information to third parties for marketing purposes without your explicit consent.</p>
        </div>
    </section>

    <!-- Your Rights Section -->
    <section id="rights" class="policy-section">
        <h2>🔍 Your Data Rights</h2>
        <p>You have complete control over your personal information:</p>
        
        <div class="rights-grid">
            <div class="right-card">
                <h4>Access & View</h4>
                <p>Request a copy of all personal data we hold about you</p>
            </div>
            
            <div class="right-card">
                <h4>Correct & Update</h4>
                <p>Fix any inaccurate or incomplete information</p>
            </div>
            
            <div class="right-card">
                <h4>Delete & Remove</h4>
                <p>Request erasure of your data under applicable laws</p>
            </div>
            
            <div class="right-card">
                <h4>Control & Limit</h4>
                <p>Restrict how we process your information</p>
            </div>
            
            <div class="right-card">
                <h4>Object & Opt-out</h4>
                <p>Say no to certain data processing activities</p>
            </div>
            
            <div class="right-card">
                <h4>Transfer & Port</h4>
                <p>Move your data to another service provider</p>
            </div>
        </div>
        
        <div class="contact-cta">
            <h4>Ready to Exercise Your Rights?</h4>
            <p>Contact our Data Protection Team at <strong>touristscab@gmail.com</strong> or use our online portal.</p>
            <button class="contact-btn" onclick="window.location.href='mailto:touristscab@gmail.com'">Contact Privacy Team</button>
        </div>
    </section>

    <!-- Additional Policy Links -->
    <div class="policy-links">
        <a href="terms.php" class="policy-link">
            <span>📄</span>
            <span>Terms of Service</span>
        </a>
        <a href="contact.php" class="policy-link">
            <span>📥</span>
            <span>Contact Us</span>
        </a>
    </div>
</div>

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
        <a href="tel:+919270066700" class="contact-btn phone" title="Call Us">
            <i class="fas fa-phone-alt"></i>
        </a>
        <a href="https://wa.me/919270066700" target="_blank" class="contact-btn whatsapp" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="mailto:touristscab@gmail.com" class="contact-btn email" title="Email">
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

        // Privacy Policy Quick Navigation Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.nav-item');
            const sections = document.querySelectorAll('.policy-section');
            
            navItems.forEach(item => {
                item.addEventListener('click', function() {
                    const targetSection = this.getAttribute('data-section');
                    
                    // Update active nav item
                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show target section
                    sections.forEach(section => {
                        section.classList.remove('active');
                        if (section.id === targetSection) {
                            section.classList.add('active');
                        }
                    });
                    
                    // Smooth scroll to section
                    document.getElementById(targetSection).scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });
            
            // Contact button functionality
            const contactBtn = document.querySelector('.contact-btn');
            if (contactBtn) {
                contactBtn.addEventListener('click', function() {
                    window.location.href = 'mailto:touristscab@gmail.com';
                });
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