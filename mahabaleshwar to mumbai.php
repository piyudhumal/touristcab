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

     .hero {
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://clubmahindra.gumlet.io/blog/media/section_images/shuttersto-862f394cbeab5dc.jpg?w=800&dpr=1.0') center/cover no-repeat;
      height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
      position: relative;
    }
    
    .hero-content {
      max-width: 800px;
      padding: 2rem;
      animation: fadeIn 1.5s ease;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    }
    
    .hero p {
      font-size: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .btn-primary {
      background-color: var(--secondary);
      border-color: var(--secondary);
      padding: 12px 30px;
      font-weight: 600;
      border-radius: 50px;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background-color: #c0392b;
      border-color: #c0392b;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    
    .btn-warning {
      background-color: #f39c12;
      border-color: #f39c12;
      padding: 12px 30px;
      font-weight: 600;
      border-radius: 50px;
      transition: all 0.3s ease;
    }
    
    .btn-warning:hover {
      background-color: #e67e22;
      border-color: #e67e22;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    
    .section-title {
      position: relative;
      margin-bottom: 3rem;
      text-align: center;
      color: var(--primary);
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background-color: var(--secondary);
      border-radius: 2px;
    }
    
    .card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      height: 100%;
    }
    
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    
    .card img {
      height: 220px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .card:hover img {
      transform: scale(1.05);
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    .pricing-table {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .pricing-table th {
      background-color: var(--primary);
      color: white;
      padding: 1.2rem;
      font-weight: 600;
    }
    
    .pricing-table td {
      padding: 1.2rem;
      vertical-align: middle;
    }
    
    .pricing-table tr:nth-child(even) {
      background-color: #f8f9fa;
    }
    
    .highlight {
      color: var(--secondary);
      font-weight: bold;
    }
    
    .feature-box {
      text-align: center;
      padding: 2rem 1rem;
      border-radius: 15px;
      transition: all 0.3s ease;
      height: 100%;
    }
    
    .feature-box:hover {
      background-color: var(--light);
      transform: translateY(-5px);
    }
    
    .feature-icon {
      font-size: 3rem;
      margin-bottom: 1.5rem;
      color: var(--accent);
    }
    
    .accordion-button {
      font-weight: 600;
      padding: 1.2rem 1.5rem;
    }
    
    .accordion-button:not(.collapsed) {
      background-color: var(--light);
      color: var(--primary);
    }
    
    .booking-section {
      background: linear-gradient(135deg, var(--primary) 0%, #34495e 100%);
      color: white;
      padding: 4rem 0;
    }
    
    .contact-info {
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }
    
    .contact-info i {
      margin-right: 10px;
      color: var(--secondary);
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

  <!-- Hero -->
  <section class="hero">
    <div class="hero-content">
      <h1 class="fw-bold">Mahabaleshwar to Mumbai Cab Service</h1>
      <p class="lead">Experience Comfortable & Safe Travel at Best Fares</p>
      <a href="#book" class="btn btn-warning btn-lg mt-3">Book Your Cab Now</a>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="container py-5">
    <h2 class="section-title">Best Cab Service From Mahabaleshwar to Mumbai</h2>
    <div class="row align-items-center">
      <div class="col-lg-6">
        <p class="fs-5">
          Mahabaleshwar, famous for its strawberries, lush valleys, and viewpoints, is one of Maharashtra's top hill stations. 
          When your holiday ends, you need a safe and comfortable <span class="highlight">Mahabaleshwar to Mumbai cab</span>. 
         Tourist Cabs ensures your journey back is smooth, affordable, and stress-free with experienced drivers and clean, well-maintained cars.
        </p>
        <div class="mt-4">
          <div class="d-flex mb-3">
            <i class="fas fa-check-circle text-success me-3 fs-5"></i>
            <span>Professional & Experienced Drivers</span>
          </div>
          <div class="d-flex mb-3">
            <i class="fas fa-check-circle text-success me-3 fs-5"></i>
            <span>Well-Maintained & Clean Vehicles</span>
          </div>
          <div class="d-flex mb-3">
            <i class="fas fa-check-circle text-success me-3 fs-5"></i>
            <span>24/7 Customer Support</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
             alt="Comfortable Cab Interior" class="img-fluid rounded shadow">
      </div>
    </div>
  </section>

  <!-- Tourist Spots -->
  <section id="spots" class="container py-5 bg-light">
    <h3 class="section-title">Popular Places While Travelling Mahabaleshwar to Mumbai</h3>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHLa1RORomsIg1pyFH11liEfue9YNqxrlBPA&s" class="card-img-top" alt="Pratapgad Fort">
          <div class="card-body">
            <h5 class="card-title">Pratapgad Fort</h5>
            <p class="card-text">Historic Maratha fort near Mahabaleshwar offering stunning valley views and rich history.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxMSEhUTExMWFhUXFxobFxgYGB4YGhcXGBcaGBcdGxobICggGholHRgWITEhJSkrLi4uFyAzODMtNyguLisBCgoKDg0OGhAQGy0lHyUtLS8tLS0uLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIAK0BIwMBIgACEQEDEQH/xAAbAAACAgMBAAAAAAAAAAAAAAADBAIFAAEGB//EAEQQAAECBAMFBQYDBgUCBwAAAAECEQADITEEEkEiUWFxgQUGE5GhMkKxwdHwUmLhBxQjcpLxFjOCorIkQxUXNFNzwtL/xAAaAQADAQEBAQAAAAAAAAAAAAAAAQIDBAUG/8QAMBEAAgIBAwQBAAkEAwAAAAAAAAECEQMEEiETMUFRFCJhgZGhscHR8BVx4fEFMkL/2gAMAwEAAhEDEQA/APY43GCMgA3GRkbEAG2jIyMgAyMjcbaGBGNtG2jcFiNNGmibRtoLCgbRtokRGNDJogRGiII0aaAVEGjWWCZY0RATQPLESmCkRpoqyWgWWIFEHIjWWGQ4i6kRAohgiIkRVmbiLFECUiGymIFMUmQ4CikQMohwiBqRFpmUoCRRA1IhxSYGtMWpGTxiSkQNSIcUmBKTGikZSxiK5cCMuHlpgSkRqpGMsQkqXAlyosCiBqlcItSMZYL8FcZUZD3h8I1FdQz+L9R2wiUeO4DvljJbCXNM0Gv8QBZqM1GrrvIppA+0e/naADpXQFyRKYAaC1U0eu89PnYZoydH2DdHs4iQjyfsf9qk5SgJklK6VyODS519bRdSP2nIIU+GmAgBtoMTxJAYNXU8ItyS7iUkd9EmjlOw+/uFn7Kz4K60WdktuXQE1tSL8dsYch0z5R3NMSX9YdoodaNxU4nvNhJacysRLP8AKoK0cClieLRSYn9ocgECXLXMvaharHKHPm1Il5ILuwOyaMaOHP7Q0hAUcOQSWqvKl9alIPpA1ftBW9MOnUVmajjlpfWI68PYUd7GR54r9pC3pJQeAWVK6UAaFV/tPW+UIlFTszrvag96u79S+tH+IR6c0aIjzFHf3GEhIloCllgFILJDXNQwfWr2FYLiO/GKCsifBJFFEAbO8kZz5RHy8a4A9JjUeWYnvpi0hSjOCQPyJAY1BGYP/bzUkftEnbP/AFCSdQUJaj3OV604w46qEuyf3CaPXo1HkZ7045SnTP8AaqkjJkAYuwy5mtViIhN7fxq1ZROUskaLyhqv7IDmhhPVQQbbPXJ01KA6lBI3kgD1iqxveXCynzTkkjRLrPkl48lxE+dUzVgaBS1qIY7n3u9KUvE0pC3f2UmrkqAo42VZXvuZ3jKetrshrGeiT+/uETYrWN6Uhv8AcRX6wKf39w4DhEw1qCAC28VL6eceeYvESZfs5lvRkS6tSjhikuoC9WiMjGJJzq2Qp/bIQBdwkkA0CSHc33xD1mSrSDpxPRZnf3DAOETidRlTR/8AVFfiv2ioAOWQsqqwd2AuVMCzbo89nGcmWUjJWjAKU1gNoUBY1qerwaS3hHZUlZSymBemrE1DvU77UMD1mRK2LpxZ1h/aRNA/9KFqGiVKDnhQjo7xpP7QJ4bNhkh3o6iX4s4Z6fSOMROmbCUGaoGhDJsfaOZJDi41tD02QkADbWwTs+yQU2KiKi5BBJu8KWryLyCwxfg6H/zFmqVlTh0c8ylPyAHA9AYWmftGnKJCJclw1MxUa9R6PHPplzVA8A1DlZJUWG0RqLtpcwslQDiWJYrVkuCWq6kudaJpzhrWZPYdCPotJ3ffGlQUNfcSgAM/53L0iS++uPKTspBNaIDjcBcfGK3DT0kKOZWZyFAJ3gBmIoH1FLQvOJBqtKUlTBgGahq5BO7S0C1c7/2V0Yeixl96+0VFNSKXyywOu+kQm96Maoq/jpBD1ZKUeqQ5DaRUzpUtbkzcwerJqmjgOSTwaN9oIQJYKDLlu4GaUpa1AVcApp8Km7RT1GRvu/xF0oekMr75YoOk4gAgVJCD5BnPONjvTiSSlOIUS24fR24xTysGAcxzFIS+YSsocmtVEFV93SHJmIkoloGcihyAMokkuX2aOaNe3ONZaiXFN/iLox9IJiu2MQfbnTAn/wCQ8w4oLVvFevtZaiUpUo02nUo6cKXo8LzsRJMxpmYJY0SoguzNub6w6Vy1oCEOlKqAABaqlwCTY8K9IznOSrdf6FKC8UBQqYQ6ShI3G4alY3ApuCQSSQonU5h/9aeUZE70Oi7TjJSEKJUlRJOUFqJeoYOkeyk77QmZspSs4MzNdgxS/HZsQCa8Yr5eLQxBSHapJLm1t1tIGjF5cxDB2sWsCPgT5mOhaerJu1ydDhJqAFeHLRkUACo7LF6ubn+UejRmJ8MpASkzCPzZRUVAdRN3jlRMsKkvS7iuja13RZ/uGfIkgpIfMkABXu//AKF/w+UywKLtsSdjuDKVFsxlosDdKX5hXHV6Re4vKhssmaspDBwQRsvmU1TQihbVoo5ExGGmJSEFqAqVM2mJ2mD5U+TgExnbnbKPFXlAKXoUL9rc6qv+prV45skJzyKk6GpbUPYntBMoJSpJKyzhIykAE02nGawNNAIscOpK0EpTNBN/EDnNdyzAcG63jjJeKZaVTEqKXBdyC1CCDf8ASOk7Kxc3FLZCAQPaIdIToS5LA1uaxpPTKMbfHsFkbLFWEUuWxOQsKqbKKswqa/WNS+xZcsFIIzKSHL6vRiRT1vwg0+VLMpQXPDpAASmqQz0elWbzihmkFalKmkpQHCQ6hMBcMnlT4xzq5JqMq+wvhFhM7BXUrnFhYJU6iGFTUgPWt6dIseyES5Cf84ZlEAAh20qoJBe1+kcSvtHNm8N0cqAbqPwA6RDDdtLBDueZNT0No6ZabNONNkboo7oqkIE1PirVmO2UuWBtaiU0tW/GKRE/D+IkIllkhkl6q0JPBtBCWI7y5gQlIS/tMwJb2doB2FYSRi5oSpQnAJo4JNX90b+NoiGjcbtjcl4OsxMxEvNmUlgMuRIK2JoHLC9QDWhN2ig7TyTSJi/4Z5ZtkDZ2aMOsIYXtshbqSFJrQEhnZyCXqGoeAiyxneGUohpKTlAdR9qiWfacqIu5B6xUNPkxSJ37lQ/hAlPhj96WlBqEigBH81gWtW53QpLkoObwVJXMCyok7OdFA1CSzuW3RT4rtJznCho6Dv3uL1D6dYnge2SGCkjKS5JF+or5bor486bQJnQ4PCYkHxZ+ITLKQrZ2FFIbmAgmwy15Qn2r2d7Zlz1sokpC2TnJYEvmdrByOEVuP7VQuiwVOXcLU4YMHCqGlNKROXIw83KlBINcwc5iWJpRq0FN8ZLHOL3Pj+yVDq+C3m9nr/dZaZRFGzqCvamasrVtzUZor5XZs5KQTOZJ3VcatmYGpNIaXgUES0NNlpFdkipCrqLe3Q2J0jO1sSJYBmnMNJYJDpFGUoE311tW8ZpyXC8v0aba7jfZWFwvhlCl+IskPlTlAT7oOW96lzaF8d2of8nwxMDbKJea3u5mG05YFz0jXdbFIU5TIKEB6hKmVzWosSnRL13Uh/GdrokpUlXiVLgqAGVB8zmJzdTraMZRfUaab/n1FLmJTYpeKLqVh1jKjMVJUQzHe+2QDatYbk921S8qzOmIchSwVpSCHzMTSrG7X9azGdrTDLSmVLzIQ7e81HLtssHszRW4TE4iaRldb0IJYVqwc8NI6OnlceKiifonbS8RLJElHhEkEgJc1Ll9ylUDk69Iqz3fl+LmmFUqrDKWcimyliaMXJIHCB9mSBKOcNU5VZQCoEA5whSjsirP+YXoClje0TMfwwkqFCEgqIAPtPrZNXrwjnhhnGT2Ph+TR1Vsthh8PmKc5Jc0USnaNPaKeJ1gYwgUQwlpYnacKypzCxOoSd/GlRFAO0TMmS5WaZlCgCGc7R2jFj2jP/iJTLly2lhsu1lI91lu6veLtp0jR4Zri+SXJeCf71MQsvLK2UyWQ2guwqo8mvEJuAxExRUSJZSCcwZRLsGodAT/AHiWJx0/KyETCFBqJIeuiiHDekUGL7SWHSolwbOaNv0MaY8c5dqv7yXSH1415bCa5SmuaWwDswSkvarl9QWhFPakoF0yEqIAzKL3AAcAUSCfk8DwmIQ5VMDg1AsAd/G+6E/ELgptUWuH0eOqOFK1/j8idzOn7KWnGTFNLloQlO0pQdqett+/fDKxIkoKpUozDtOQAhgBUumyWLWN+kc9P7aKQUCWJYr7IAJBZgRawA6Q5K7RCsNlIyvcpDhQagJDNXQPHLkwSu/Hqy9xGd27LWSolaSbgFTDSjKtGRRn+b/d+kZHStPjItjIMTAG8/doemYXQX3UB+Lf3gYwqnbJ99KR3JpkbWgElRSsLSraBcU1hmVOUz7Q33IJH28RThST7JfcKnyEN4bBkB8rF9cwPk0DURqLK/ErUpn+dfOJ9lygZicyigCoUz1FRfWLIJRUzAvnevxaBJTLOim1LPXg2nNoKVUPaD7QngnMnMVFy5Lm9H+vGB4PtCZLBSFMgqzKDAuWZ9oGsMnC3CHLXoX++ECVhyz7914WyLjtfInF3ZNXamxk1apHvGz2GXZYUvrFYqYd5hs4f7YxrwNGrwgjijHsS0xFL1q0YYd8Fr/OMKBGqiJoSaMKodyCNZYGgoRL6RhURWHwkRopEKgor4wrixSlG+NlCNDBtCivConLm8BDKkJ5dRAzKewp58olodEk9qTEBkLLbrjq8Rn9pKWGWX+DcN3SNJQnfEilPCI6au6K57Fn+/ply0S1zMwAzJQAwGZjtEVtpwinx+OKyRoa9TdgNIZTgM1spP8AMH8iXg57CmGpSADrmSOOpjKOOMeSuWIf+KkSkyqMkkvqXL1ifZ5KwVONkuakUDXbSpHGGV9iMrKVB+RiH/ghY7SasG16gbQ6iG1GuA2slM7TXiFBOVKEIcsAyQ/EVJck9eEVmJnJAISFEuxJoCOA+ZMWJ7Amh2Y8lD4O46wFfYM78HkQedHhRjFdgabJoQ0tJCggsXUHCsugcXd26Rs9qIRkWgFMwEOoFyaNR30apN4VX2VMGyZanHD71gZ7NWzlBgeOL7j5LLtztSXO20KUGHsq53aw0oKRQrU+rwc4dtI2MM9hDx44wVIkVzlmekETPADANBThuFIj+7PaLCmLrmOYLLxagd9XMTOHEa8AQNJhTIHEPUoDxuN+APsxkLahnpX+FFpLpIBbQqtzeBf4Rmfld959eJj0NJHC/KNukfpr9tHodKB53Ul7PP090VhhQX1NN0Yruio1v1NvIx6FnS+kbzJ4QulD0Cyz9nnh7nKP6l3HUQI9zZgN6W5x6aMvCJTSgAk0AqeAES8USupP2eY/4UnAUJamrRBXdGfw+lDHpUjEyZjZVpU4CgAQ5SqxY1r8xDCZCYXRgV1J+zyab3Vn3ygnWAnsXEAMxbmG+Metz5ctIdZCRQOosHJYVO9x5wJGFQahiOkJYIkvJM8qHYU80KS3T6xNHdacoOw6sPnHqQwaRpGzhA1vvjFrDEl5J+zylXdKf/7Y8x9Y0nulP/B6j6x6ocMIiZAh9CP1i6kzy890J34PvziUruavVJ6N849LMmMTKilggLqzPO09ylmyVHkH82gknuQt6gjmGj0HGygJJWHKwbAA5g1aEjlRWscgjtvHIMtkLYO4ZvEGVtogliKHzvpnUbpI1UZNJ7hRfcwjRJjUru3NQlaUApzFJJSSk7IWGpoc9jujpu7ePnTpZM9Ks2YgFRLkE8QGAoOkWuXhGqxpqzKUpJ1Z51/g1f2H0ga+6swGih/R849KMskWMDVJ4GF0IB1Znn/+FFke0n+kD5QGb3TnB2KG8vgI9DVJ4wJUgw/j42LrTR52vuzOGo6KI+Ubl9251q8gp470yDuieGkIJOfMBlNUNmBajPSJlpsai3QRzZHJKzgVd3Z4uV/1frCc3sjED3l/1E/OO0xk8yxNCcTiC9EvKbIzD8e1YnmYRwGOmzZsxK8y0BilRBS9BTKeZ10jHHjxzaW1o6cryQi2pJ/acuey59ipe65+toGrsub+JXrHefu5/CfKBKkH8MdPwsZxvWZfZwU/syYPeJ8zCyuz1m5JjuZ8n8vpCa8ON0WtDjMpa/KjlUYBYsojkWia8JMIqsnmXjpDJERMmL+DiM/6hm9nLHs08YErs5tTHULkCF5kmIegh4LX/I5PJzYwPD1P1jIvThxGRPwEaf1GR7ZlT+FPkPpE8qdw6gU0hZKd5HTXl9PrEAzttA2sG8rxmdCHRl0+AMYQNWPz3wuAKk2PTfYNXrGAh3LgcyHHmBAML4SNyX5DrxEDWhLEhCSGZqsRpsikSSQ2jC7fppCsvE+KNgqQ7pCijKoPQEIUMxa9QHHnEvsNcujl+1OwZryxh5EkhCAEqmTJhWgFQUE7JSkJSUhmFAkaiOukpXlGdSM2UZmch2YtUU8o5btfu7jcOqdiBPTPyolqzIUEqCZRJXmlkMkFOcUf2lRW9z+8yzMKJuZ5iiUpKaJUpalEOLJZVz+HSMsWSPaKOjLhaVuVln33w+LVSVtS8u2Bskl/wlwQzVikw2D7SlYeYkgrQsVzTBnSMxJKBlYF1Evy3R3eBx4mZgUh0mhSStx1SD0IhgLSzim4MUjTcI6bXo5FfhlB2HjZ0tExeLQmTLBUoKdUwupRUp2BZIJpRuMbnd68JlUUz0KYUDsVaUdqxb4vDS5yTLmMUmrMW1uxr5RXI7sYRNpEu9SU182gTQpWyh7G76JK8s5Q2mCSGNSpZAJTfZ8NLsKvQWjsMzh2LecVeC7Bw8kqIkyy9agaAsQ9r6esOqxqQsIzbag4D1IBY82pxh2vAPnkMSX+/vSJyk0r/eFMTjkpIBIBJoCoVqAGfUkpFPxQYTCSzE9B82PpBYg65YIgBkpNWHn1rBEzHf5VHnpugZca0LngeHxgsDQQBTLED5dPONqHTpr6vYxrKSKP8Lmgu0OxA1K49GD6xBat33ygpS5p5/rY/oYhNl1uGB890VZLQPxmLP616xoza87Rpcqwa96N6QGdLUDod1fthDETViGv9YlLnfbfXhCsuWsUJArucdXjPDc+1Wuhr6QybGFqGoHl8fvSE8RiUIIBYP62fycRMyjT+J8T8Y5/vmZhMoSkkFKVZiklLjYcci1fsRMm0uCo039IvfGS4Aup24swLHhmRT80R8R6vyrwjhk4XFlIcOBLUA6nZJyBQqkhyyN3sxf9mTp4SEzES0oShIRkDGgrmLEk+jvpaoSk3ygyRgo2mWU07z8PruhVYb7+/tomuf6/erRZ4LAyZqR/1KZaty0EAU/EKEc2jVzUVbOdQc3wUhmDc0LrA3R1f+Epq6ypuHm/yTHPwitxvdXGIvh1nill/wDFzBHUY35Jnpsi/wDJQLI3QvMSIaxclaCy0qSdygQfUfbwssjhGylZyyg0AaMggMah2TR6iCWq5HPnWlomVC7k9HYdaqPEmAlGYXarvuGjGlGaEO2jOMiYJLKnlJCZeYAqptKDlJLCrBy5S0eU2ke6u5YfvISRmKQVFkuwJNwLXodmCGY1XOjMzHnHlXbWIxSpcoL8WUqXKcpZaVFQKQqYoKsRl5sX1MFxPeWarwpwNZSMpDJqon+IVODskpTubeM1HFSkrSLlBRdNnqEyeS7n5X5C1xAUSEA7EsdNTrW328CweLzIStBCswFQAoJ3upIBblWml4MjFB8qnd6i+zcOQzitucIgD2nJWqWpBcJUMqq0Y0LZ976RUdhd0ZEqcJiku1U6sQXv9isXcmalwnMGIJFVEnqRuBpaCTClwS3C2Z73dw7A0D001SSKcm/I5+4S1CgZJL0VT76xBUgpPtU0CrUG+w3wAYnXMklt7MGdyXL0MGOJSzhQJIf6UGl4ZPBCWol61qXFuWpeIhixAI3uOld5+MHM4lNSAaszlyOlvt4DMZqKPAn6mGI85xve+elcxPiISyiAAmgyqapZ1ecVs7vHNVPlzhMlFaJZTUkJqokqCaV2gL+6I9Fm9jSblGZyakby9zSKxXYSDOAZk3KLAkC5TZ2Jq2+0S8du1+putRUacV+H7HDdodvzJ4HirlFnZtkVu4qTUA3FtWBDyu+k6hzyr1CUqD/7o6DtHuvJzIyij0Fw3NtfrB5ndfD0ZB50DdCX8hDWJXf7kfI4rai07FUVykKmLBUQ5ygMl7BzU6B3vFiqtiB/a2jV+EVuAwolSwhGZk6WpuqzfCHPEHHi4qWYX69Y0Mbs3OO8kcm8q/fGBeKWd6A0DU4VIgniJGyQHGhZJa2gpz9YWnBJ168QbuL+dHhiJmcNX4f3aNGZdy308rwEly713ZvrAVFzagGnLjXygJG5asxCXZyzmwcs5hPtXFKkTRJmS1oWqiCQ6VKJZLLGzU7yLxtJqAcwGragXNYsO3+15gSEhOdADNMAOjByk151djHPqMk4/wDQ7NJjxyvqdjmuze30TUJJKXIDgEe0CQdk1ZwWeCntdOdKQXcKJIIPshJqAXqlYIGoBjn+05mGmKUThClx/wBtQYVJA2hUuTrrrFDOxKfFM0eMlQdjs7IqzMRZyBWJ+RkVWjT4uCVtSO+k9rIWUhCicwJSzswIFjpX0NdzAmhTa03cnvHmn72UMpExSixA2CCAS9Kkaq847PCzpikAqQspIG0ClRI3kA846MM5Svcceoxwg1sZcKVQO1H1tpf7tAJqxoa8fhueEf3kk1EwU96WqvkC/npETiEk5XHCgv5AvHQjkYys0ppr9/SLo93jPlSlYedLlzSnalzQSFKFilQNHFbG8c14xdnqONnuwCmh2b2kvKAlWVTVo5Lg6j2ddTaMNSpyitnDOvRThCTcuRed3fxiMTLXOQfBbLNMoZ0pZVWNSTV6ijNxhGT2tjZWIWAvES5RJKQSoFDWDBsyWr0jU/H4hyPEKUuSwU1CGqU10EK4TvDiZeb+KqgZ/ao/53bqDHmvrxkeupaacbap/VwTPfnGKJlzsSsBk0dnLbQIHFrk1N4Euc71rz+MUWNnzMRPVNWraUrMXAqwF2AGm4RYg65iOYFOseppLUOfyo8PXKMp/RCqXy9PrGQE5vxD76RqOq0cWw9UmKNXIU13UHGrs1CeQsIVWhftJzOknQB3SQfZqb3oYlmZNQUkuwLiu+ifXLTnAlYckuaMK3NG12jsXoR848/uemc93r7RnqkKwoOZCspqASFJIL53dWoq944sdgzqEGp8vQcvOPSJ8lKiaoagGVg7Esb1fiRyjP3QBXshLaMAol3oM9L7ocIqPYUpSZYd25GXDSkvmKUDexIpQEFrcOkWoJAIdiCSyaH/AFEW0tFXKw9SVA8lWa1GZ23N9IMme5yBmFgCw6hJbp6Q2CCKXU7R5gg14F/vjGgxfaN7gq32YZQ9PxawWZiCmqsrAe8ehNKHkTyTEQpNCA/HMQK7qsHbruhDsxZSoM7oG7aVStQoEtbfWNJm1JY0HtWobvRh6n4RDOBoH3uNPiY0oE1dOjN6e6T1FoBBULADGjcat0AIvuLQULJFCa0FG8rEj1gCUkkM9XcsVDlmIDfrEVJVcDhRz5sljugAZTPB1D61atN9a7tIGsAlwa/zBx5O1LQvOmEgllM3uoUW6CsaRiWLbTbgMo6uSfSGhWSJcvmZhQDaPIhjesMImEhgBxcgZd9AOOrQqqaFDKpINKkJJHUlLHkWiZWWDClxow4CzwxG5z+7tWf2UjoWbdA51AGTWgYKduNmPprGYmUdGcVLXfiUl+hEDRPVWg/3X1Z6+Q182BPI1QKtokOXGlafdYAQoXNd+rtYvThEkqB9kBIrU7b8rVga1EHZA/mJYDV2FT13wyWzaDQ1NmoAW1vp0a0DM1xdw9g2/U/qYGVOSolRHEsK3AoC1o1MIJ2WPBTkAakOOGsMVjMuYcwNAN2v09YjjJqCAlxXVwoFnJA+vCFpZNxzBCQLb2JfoBaITF0NADqSCfTfW5OmkKuSlKkLnDgUZLh6EhuVYq8R2Yl1Gz6bqWpzi2Eze9uJ9CfVvnC8xQIFCT0pvNQH5VijMqMN2alJciw3b+F4t5CykMKcLP8AWMQsn3QaEvoOVx8LwGYAaX5B2pVgAfu8NcdiXz3GkYhYoGqHY1N+OvUwJeIzPmpqLUblo5hYKpqCx0KSehNrVga3qSQQNAHr0PxpF2Sw6VIJNA35WB9DBVykGoKg41IU1N3laK8Lq/pcvyES8Z9zjlX1qb6boLBcG14Ue6tjxDndyEVszCkagtdjX4ND0yc1q8BXXefn5wDxGpbczH4H7eCkVuZXeCxsYIqmp+HxgpNiWPpyvGlTAQKA+X0hpIybYLLw9HjIiQN48oyADv5MzMSCFAMQT/DZzQpZs4trB5swAEkJbTOGNRoxau5wIq5c9KfZmSkVsACrkrwiHIrsq3w2maEjPkUHpUJSkg190sx33rHEd9+wviqKmUslRDJyJCQkHjmL/wBRjJs0Jp4qRucOrk9H5CsDmTFGpIlp1zLUFWunKHen44BKmpSAXdqZ2ykXDOpRJ0GvBzDsQz4pAPtMTeksKpQNsmnPpBpmJIrnGjJSVLPkCAa6l/nC0maC5Ksoq20sqL09jw0hVd7m8aGOam2BUDZAKuiUM/AqEADOHWUlTFRJNXPhMW3S05iflrEziSMxIArdKQBzzLLqPKEZaFpDhI2tomYhiBxyAh7XVTdA8M6lCil7inKEh6/jzHmCOsArLPIle0M8yjU2EDe5SHPnrEVTgkhKkykBiaK1/kYE+t4SWvOWoqw2Fu9A7sACaW2o3g5GV2TLFa5VB3exyIS6uFeUMQ2vEozAulRsnOAhKQfwuXfkIF4ydojKN5QgdNuZfSwaCTZtNosfwEKNywIoHIe1YXQsJSdoDVmCOTjM+6zQwGUYlVWSaa6+akhO6iXjUqeCKEE1cZH8nYvavG8KqxClmgpqVAlLmlElYfqC/rE/ENvEqHoBlHoCW4lQgsQyueo0Iy8ScpAsWYHXj1gYxqA4QCotVkN5qVcdfOKxE8VIy012ZjgGrhL1PEweauYsEAkhqkjImvFDrfgIaYrH0zEi7A/hzUfi2z1EamYjRkkUFyX190F4SVOSkMlNXZ8pA6KWC9d8YqaX2nJ6KA5qUoAdILCxoKJ/MdzNbiSD5+kDnTCXcgGxDC1nNz8IWE8FhtKJerlXL2tluvQRpZILqACR7OZ1Kf8AKEsAOTxRIRU1rO7V0SkDmzD75ADPtU0et9KEtEZuKZJckcCQDfV2Jv8AiAtcxFGIoWp5EnfUU6PAKyaphJ2STXWhPlpx4wVagKFRpcVo1vaUW8oSSsVclRVVmL0p7t41MW9NoDeaU83H3vhhYeYQXS+zf22JPEf2hZSda0urXk7mkQM2jJroSGb6eukCRMyByptzX46tq1Bvhkk5ihpmO4k5a9alniJDAEu9t46PEUzHBcqL7q1NaA62rUXiEwJJp1arHU7Ib13wxMkFU1LGjCm6rawJShS3LMEkdP0gMyY6mYAaXD9A3GpgcxdwB5104MB5wWIIpfLg1a9PjETM0zHlY/VoGuadSNGvEFq6DmW32Arzh2FEvEp+n3xgRX6Wq/313xFagzWHAkP6wOYvpCsdElq3EUPWBiY+/wBYF4gPXy+AiKjuHL7rC3D2hPE4p6kfOMgVN3wjINzHR38uaMhCV7PEIFOKGz9c2jxAKH/bSkvQlJ2sv85Sqj6ZrQNZTMynNR7lSQCdAlNRvrewaBzCSRllKUGuuYEgXrUiutE6Rgbth1Klyyyggk6ApzA65lE+mWNpnlw+wKBhtEjTbJylO990LzP4eUzFrAZ8oCUgcQopBJ4saNEMPNCnIBOp/iLAF21Kj1y1hisdulwmYpL0AAKSeJQXIrvFNIMFTEV9hqAJFX5lL9ONzeERMSo0zKO5KWD1upSVKPl0hedJUk+4K++taz1skcso6wmFlmtLDMP4bn2mKc2rZU0JtRRPKMmzc9VeJMAB3S5YcNV17Wmh6wnLnpSMypqZihRIBSUpJv7NOiXgipi11yTA9siMtC9SHcasaQBaGRMKUlCCAWqEryhI1OYNThGS8SVsAtKyKUWB5rYv0EJBmKVtl1G2VE7yMxzMN7wT97QWSha23eGkB/8AWAfWBMBzIlNcrEah1ea1jKByEbUskCiSm5ospH9aSF+Y4FoSQpJdkqU1gEhSwfIAdCLQGa9zLClfnmJBBozhD8NXiiWPTFg2mcWCTTqk5QeABNIFMmISAHWra0zDX8JOUnmBe0ATODHMEZU7jsg6OpZKiRSgTu1jSJxWpglRGqnUgNdsyi4F65QIBDKZxUXV/DayQQlTbhtfLnGpuJW4dJAFioio4b/u8CzZL5EsKD2QH0JVU+UCM5SiSAA5Z/CUo0/OwpRqE87wCDLnpCmU6i1qv5MG3UBjSsSpmokPpx4FKa83iElUxIOVszn2sqX5ML8Sp4HiMSwSlUyaORCS/wDyb/XSGIYVOSaZpi7OkbIYb3+NIguewoDwAU9dKgqUfhCfjlT5XKXG0talKURuuQKXjSZoUSEbRBuorpvYH2takjWAB8qUsuQQwq5UAf8AeGA5eUBXN2iPEBO5NAkUurNx31hQqcsVhh7ShmNd3tFvIwOVM/ChXOhqRRkkj/j5w7AdzhVAomuiRYWuq3MwArA/FXi7/wBKW4QvMWc20pQbQFQ9AQBTdGjPCQAiW24qJ+ZL+XlDsQbEYg2OyGcZmoOA1MCQUk0Kv5m/SkCAZ1KVyAY8NE+lYEuabl0vxr5EvBYqGp8w0uacXOm9wLWhZ3oUqIGmg6E1PSBKV+IOzO5b5jygaZj2T6npUKaCxDBxLAXro7BvOvKAmabAfG3lGlzMgqoFR0AsN+sBCs1TlbyI9IbY0glB+oJPyiCWuA3kB5RGarQaa1vzFIAFcfvWFZSQdRO9vXnAVHT5H5D6wNak38oilbly/G3xaJ3FKITO27naBv8AY+xGlLJNNN7ffpGyv7v8AILQUY32/wCsZAn4+o+kZC3Ie07efNnEE55COOcrUBqHNvMGAFsu0uat7nMJaDxGWrW1DtEsYEpUAoFZp7Sj0tUjrCOMx6kLAARtAMwIA1q5Kj/UPlEF0MYOUS4RMShNyQg0/wBalAk9bwz4ydVCYqlwVj+jKAOZfnCGInFTGYVKcOyVFID0YO7ROTPSV+GEkAN71VG7qU2Y8nEADvizFl3ZL1ZISkeaniGGSgF0grUPeyhuWY51dQ0KYdInTfeBBy7SipNC1BRvPzgeOxqhN8FBWkg+0V5tSKBQpbfDsVFqvFK95RT+YCrflzZlf0pHSAT8QkMAhZt/mzFJc7whVNRW/KFT/CRnKlrtsqU6S5aob4NBZImZg0wIdIIEtAQkcGqT1MKxDYmskMORVMJQ99zHpugZxKXIVNUr8iC48w3qfONDBkBZKyohIJegL6bLervGkyluEpmZEkOQlCQK6Hf1hiCz5wSku8tB/GEqJ09lNoCnHZ28MLSkD28mUDfUqoOsRxf8MUKid5U4dyPZZtIVxS1haErWtWY0Y5QOgr6wmMsDOlp9kTJyjZnIHEkkpNeG+NNPm18VSBQkDMSG4BYA6JELZkfgrcV1bzN98AmYkrV4RdgW9okaWFhD5XcXDHV5EUSlaiNS4HMk5QBzBja/ENSgS0H8xc8mAzano8CODRLqEgqYVU6mfcCco8orxi85UspDhgXq/SgA4NAmKSobVNRmyJDuRoA4HIGnAwxmILIlgsLhCi3V29IBNxaksgFiRmJDNWrAM/mTApYK05lEkPYks++jCKJGZ000zJci2cXPVmHBjEFzFJAE2YlL2CRlPJ6fOFUzleKAMudTALOZRTyClM8DmqKZgSSSS9aJFC1khz5wtwUNOpYyuCE2GVVT/pO0YirZFyW9zw/i5JbhW8BxM1iE5UkkGtbbqkluojWKQtIDrcbgMoA3X4w7AmpSstigWGVQSN9BRzXQawNRBs1NVqKibboGp2TUsoWGy1Wq17PEMfMKUJJcu7AEixAq7vv0g8AgkxbO5J3BCQEj5xCXNPupLcQG+DnnAZEtOUqIfViekRm4w1yjL5Gm61oV0rH3dB1LFTmHFkkgdXHzgapgNzlHAufQQtLJVmf3Rbf9IIku3925EwKVjao2FA+zQDXf1pGKJLCrfzH6UiGIoLk8zvAhcFy1Lav9YTdDSsOtaRVvL6mIGYo2BbdQ+piCJQNRRzu/tE1DiQ26kFuh8eCKiQPnGgvi/wBYXVPrbzrGImldLffBoneXsCExF+caKwkW9Y3LD1MHcOyN5eXkPpGREpEZBYUf/9k=" class="card-img-top" alt="Venna Lake">
          <div class="card-body">
            <h5 class="card-title">Venna Lake</h5>
            <p class="card-text">Popular boating and horse riding spot – ideal for families before heading to Mumbai.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e4/Mapro_Garden_10.jpg/250px-Mapro_Garden_10.jpg" class="card-img-top" alt="Mapro Garden">
          <div class="card-body">
            <h5 class="card-title">Mapro Garden</h5>
            <p class="card-text">Taste fresh strawberry products and relax amidst beautiful greenery and plantations.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Fare Table -->
  <section id="pricing" class="container py-5">
    <h3 class="section-title">Mahabaleshwar to Mumbai Cab Fare</h3>
    <p class="text-center mb-4">Transparent pricing with no hidden charges. Minimum 300km per day average. Toll, Parking & Driver Allowance extra.</p>
    <div class="table-responsive">
      <table class="table table-bordered pricing-table">
        <thead>
          <tr>
            <th>Car Name</th>
            <th>Vehicle Type</th>
            <th>Rate</th>
            <th>Book</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Swift Dzire / Honda Amaze / Etios</td>
            <td>Sedan (4+1)</td>
            <td>₹12/KM</td>
            <td><a href="#book" class="btn btn-primary btn-sm">Book Now</a></td>
          </tr>
          <tr>
            <td>Ertiga / Rumion</td>
            <td>SUV (6+1)</td>
            <td>₹15/KM</td>
            <td><a href="#book" class="btn btn-primary btn-sm">Book Now</a></td>
          </tr>
          <tr>
            <td>Innova / Crysta</td>
            <td>Premium SUV (7+1)</td>
            <td>₹18-22/KM</td>
            <td><a href="#book" class="btn btn-primary btn-sm">Book Now</a></td>
          </tr>
          <tr>
            <td>Bus (AC/Non-AC)</td>
            <td>17-60 Seater</td>
            <td>On Call</td>
            <td><a href="#book" class="btn btn-primary btn-sm">Book Now</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Why Choose -->
  <section id="why" class="container py-5 bg-light">
    <h3 class="section-title">Why Choose Tourist Cabs?</h3>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="feature-box">
          <div class="feature-icon">
            <i class="fas fa-car"></i>
          </div>
          <h5>Comfortable Journey</h5>
          <p>Spacious cabs ideal for long trips from Mahabaleshwar to Mumbai with AC and comfortable seating.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-box">
          <div class="feature-icon">
            <i class="fas fa-rupee-sign"></i>
          </div>
          <h5>Affordable Rates</h5>
          <p>Competitive <b>Mahabaleshwar to Mumbai cab fares</b> with transparent billing and no hidden costs.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-box">
          <div class="feature-icon">
            <i class="fas fa-clock"></i>
          </div>
          <h5>On-Time Pickup</h5>
          <p>Our drivers ensure punctual service so you never miss your flight or train connections.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-box">
          <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h5>Safe Travel</h5>
          <p>Trained drivers and sanitized cars for a worry-free ride with GPS tracking for added safety.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQs -->
  <section id="faq" class="container py-5">
    <h3 class="section-title">FAQs - Mahabaleshwar to Mumbai Taxi</h3>
    <div class="accordion" id="faq">
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
            How can I book a Mahabaleshwar to Mumbai cab?
          </button>
        </h2>
        <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faq">
          <div class="accordion-body">
            You can easily book online through our website or call our helpline numbers. We also accept bookings via WhatsApp for your convenience.
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
            What is the travel time from Mahabaleshwar to Mumbai?
          </button>
        </h2>
        <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faq">
          <div class="accordion-body">
            The average travel time is 5 to 6 hours depending on traffic and route. We recommend adding an extra hour during peak traffic times.
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
            Are tolls and parking included in the fare?
          </button>
        </h2>
        <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faq">
          <div class="accordion-body">
            Tolls, parking and driver allowance are extra as per actuals. These charges will be clearly mentioned in your final bill.
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4">
            Can I make stops during the journey?
          </button>
        </h2>
        <div id="q4" class="accordion-collapse collapse" data-bs-parent="#faq">
          <div class="accordion-body">
            Yes, you can make reasonable stops during the journey. For extended stops beyond 30 minutes, a nominal waiting charge may apply.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Booking -->
  <section id="book" class="booking-section">
    <div class="container text-center">
      <h3 class="section-title text-white">Book Your Mahabaleshwar to Mumbai Cab</h3>
      <p class="lead mb-5">Call us or mail us for booking & details. We're available 24/7.</p>
      
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="contact-info">
            <p><i class="fas fa-phone-alt"></i>+91 9270066700</p>
            <p><i class="fas fa-envelope"></i>touristscab@gmail.com</p>
            <p><i class="fas fa-map-marker-alt"></i>Mahabaleshwar, Maharashtra</p>
          </div>
          
          <a href="tel:+917741086777" class="btn btn-warning btn-lg mt-2 me-3">
            <i class="fas fa-phone me-2"></i>Call Now
          </a>
          <a href="mailto:booking@ashwinicab.com" class="btn btn-outline-light btn-lg mt-2">
            <i class="fas fa-envelope me-2"></i>Email Us
          </a>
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
    })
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