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
            flex-shrink: 0;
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
        .service-card {
            position: relative;
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 180px;
        }

        .service-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            background-color: #f8f9fa;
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

        .mega-menu .row {
            margin-left: -10px;
            margin-right: -10px;
        }

        .mega-menu .col-lg-6,
        .mega-menu .col-md-6 {
            padding-left: 10px;
            padding-right: 10px;
        }

        .navbar .dropdown-item-content {
            flex: 1;
            min-width: 0;
        }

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

        .dropdown-menu {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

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

        /* ===== SECTION STYLES ===== */
        section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: #e74c3c;
            margin: 10px auto;
        }

        /* Introduction */
        .intro-content {
            display: flex;
            align-items: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .intro-text {
            flex: 1;
            min-width: 300px;
        }

        .intro-image {
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Attractions Grid */
        .attractions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .attraction-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .attraction-card:hover {
            transform: translateY(-10px);
        }

        .card-image {
            height: 200px;
            overflow: hidden;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .attraction-card:hover .card-image img {
            transform: scale(1.1);
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }

        /* ===== MAIN GALLERY SECTION - FIXED ===== */
        .gallery-section {
            padding: 60px 0;
            background: #f8f9fa;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .gallery-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            aspect-ratio: 4/3;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }

        .gallery-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .gallery-location {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Travel Info */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .info-card i {
            font-size: 2.5rem;
            color: #e74c3c;
            margin-bottom: 15px;
        }

        /* ===== FOOTER STYLES ===== */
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
            white-space: nowrap;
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

        /* ===== FOOTER GALLERY SECTION - FIXED ===== */
        .footer-gallery {
            margin-top: 20px;
        }

        .footer-gallery-title {
            font-size: 1.2rem;
            color: var(--secondary-color);
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 8px;
        }

        .footer-gallery-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 2px;
            background: var(--primary-color);
        }

        .footer-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .footer-gallery-item {
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            aspect-ratio: 1;
            border: 1px solid #333;
        }

        .footer-gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
            border-color: var(--primary-color);
        }

        .footer-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .footer-gallery-item:hover img {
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
                height: 160px;
                margin-bottom: 12px;
            }
            
            .service-title {
                font-size: 1.1rem;
                margin-bottom: 6px;
            }
            
            .service-desc {
                font-size: 0.85rem;
                line-height: 1.3;
            }
            
            .service-overlay {
                padding: 15px;
            }
            
            /* Dropdown items mobile - FIXED HEIGHT 100PX (INCREASED) */
            .navbar .dropdown-item img {
                width: 60px;
                height: 100px !important;
                margin-right: 12px;
                object-fit: cover;
            }
            
            /* Fix dropdown header */
            .dropdown-header {
                font-size: 1.2rem;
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

            /* Gallery mobile adjustments */
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 15px;
            }
            
            .footer-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
        }

        @media (max-width: 767.98px) {
            /* Additional mobile optimizations for dropdown */
            .mega-menu {
                padding: 12px !important;
            }
            
            .service-card {
                height: 150px;
            }
            
            /* Ensure dropdown images maintain 100px height */
            .navbar .dropdown-item img {
                height: 100px !important;
            }

            /* Gallery mobile adjustments */
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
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
                height: 140px;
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
                padding: 12px;
            }
            
            /* Dropdown items on small screens - MAINTAIN 100PX HEIGHT */
            .navbar .dropdown-item img {
                width: 50px;
                height: 100px !important;
                margin-right: 10px;
            }
            
            /* Footer text adjustments */
            .footer-title {
                font-size: 1.1rem;
            }
            
            .footer-about, .footer-links a, .footer-contact li {
                font-size: 0.85rem;
            }

            /* Gallery small screen adjustments */
            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .footer-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }
        }

        /* Extra small devices (phones under 400px) */
        @media (max-width: 400px) {
            .service-card {
                height: 130px;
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

            /* Gallery extra small adjustments */
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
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
            
            .footer-gallery-grid {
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
                font-size: 0.85rem;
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

    <!-- About Section -->
     <section id="about">
        <div class="container">
            <h2 class="section-title">About Panchgani</h2>
            <div class="intro-content">
                <div class="intro-text">
                    <p>Nestled in the majestic Sahyadri mountain ranges of Maharashtra, Panchgani is a picturesque hill station that promises a perfect blend of natural beauty, colonial charm, and thrilling adventures. Perched at an altitude of 1,334 meters, it's famously known as the "Hill Station of Five Hills."</p>
                    <p>Founded during the British Raj as a summer retreat, Panchgani is renowned for its educational institutions, strawberry farms, and year-round pleasant climate. The town offers breathtaking views of the Krishna River Valley and the surrounding hills, making it a perfect getaway from bustling city life.</p>
                    <p>Whether you're seeking adventure, relaxation, or a romantic escape, Panchgani has something special for every traveler.</p>
                </div>
                <div class="intro-image">
                    <img src="data:image/jpeg;base64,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" alt="Panchgani Landscape">
                </div>
            </div>
        </div>
    </section>

    <!-- Attractions Section -->
    <section id="attractions" style="background-color: #f0f5ff;">
        <div class="container">
            <h2 class="section-title">Top Attractions in Panchgani</h2>
            <div class="attractions-grid">
                <!-- Attraction 1 -->
                <div class="attraction-card">
                    <div class="card-image">
                        <img src="data:image/jpeg;base64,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" alt="Table Land">
                    </div>
                    <div class="card-content">
                        <h3>Table Land</h3>
                        <p>Asia's second longest volcanic plateau offering panoramic views. Enjoy horse riding, carting, or simply stroll across this massive flat expanse.</p>
                    </div>
                </div>
                
                <!-- Attraction 2 -->
                <div class="attraction-card">
                    <div class="card-image">
                        <img src="data:image/jpeg;base64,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" alt="Sydney Point">
                    </div>
                    <div class="card-content">
                        <h3>Sydney Point</h3>
                        <p>Named after Sir Sidney Beckwarth, this viewpoint offers stunning views of Krishna Valley, Dhom Dam, and Pandavgad Fort.</p>
                    </div>
                </div>
                
                <!-- Attraction 3 -->
                <div class="attraction-card">
                    <div class="card-image">
                        <img src="data:image/jpeg;base64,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" alt="Parsi Point">
                    </div>
                    <div class="card-content">
                        <h3>Parsi Point</h3>
                        <p>Famous for its scenic valley views, this spot is perfect for photography and enjoying the cool mountain breeze.</p>
                    </div>
                </div>
                
                <!-- Attraction 4 -->
                <div class="attraction-card">
                    <div class="card-image">
                        <img src="data:image/jpeg;base64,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" alt="Mapro Garden">
                    </div>
                    <div class="card-content">
                        <h3>Mapro Garden</h3>
                        <p>A famous food park known for its strawberry-based products, delicious meals, and beautiful flower gardens.</p>
                    </div>
                </div>
                
                <!-- Attraction 5 -->
                <!-- <div class="attraction-card">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1621784563736-54c00a99ae0c?ixlib=rb-4.0.1&auto=format&fit=crop&w=600&q=80" alt="Rajpuri Caves">
                    </div>
                    <div class="card-content">
                        <h3>Rajpuri Caves</h3>
                        <p>Ancient caves with religious significance, featuring a natural water pond that remains full throughout the year.</p>
                    </div>
                </div> -->
                
                <!-- Attraction 6 -->
                <!-- <div class="attraction-card">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1621784564349-5d1c5be0b6b5?ixlib=rb-4.0.1&auto=format&fit=crop&w=600&q=80" alt="Devil's Kitchen">
                    </div>
                    <div class="card-content">
                        <h3>Devil's Kitchen</h3>
                        <p>A fascinating set of caves between two hills with mythological significance from the Mahabharata era.</p>
                    </div>
                </div> -->
            </div>
        </div>
    </section>

    <!-- Gallery Section - FIXED -->
    <!-- <section class="gallery-section">
        <div class="container">
            <h2 class="section-title">Panchgani Gallery</h2>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1597829844885-5c0c4c7c14d4?ixlib=rb-4.0.1&auto=format&fit=crop&w=500&q=80" alt="Panchgani Landscape 1">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Table Land</div>
                        <div class="gallery-location">Asia's Second Largest Plateau</div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1588447921922-86f564396896?ixlib=rb-4.0.1&auto=format&fit=crop&w=500&q=80" alt="Panchgani Landscape 2">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Scenic Valley</div>
                        <div class="gallery-location">Krishna River Valley</div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1621330398846-2e5ef8193f78?ixlib=rb-4.0.1&auto=format&fit=crop&w=500&q=80" alt="Panchgani Valley">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Sydney Point</div>
                        <div class="gallery-location">Breathtaking Viewpoint</div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1621784564483-8d4ec5e787d9?ixlib=rb-4.0.1&auto=format&fit=crop&w=500&q=80" alt="Panchgani Sunset">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Parsi Point</div>
                        <div class="gallery-location">Sunset View Point</div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1574362849982-9d593cb9d977?ixlib=rb-4.0.1&auto=format&fit=crop&w=500&q=80" alt="Strawberry Farms">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Mapro Garden</div>
                        <div class="gallery-location">Strawberry Paradise</div>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1621784563736-54c00a99ae0c?ixlib=rb-4.0.1&auto=format&fit=crop&w=500&q=80" alt="Panchgani Hills">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Rajpuri Caves</div>
                        <div class="gallery-location">Ancient Heritage Site</div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Travel Info Section -->
    <section id="travel-info" style="background-color: #f0f5ff;">
        <div class="container">
            <h2 class="section-title">Travel Information</h2>
            <div class="info-cards">
                <div class="info-card">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>Best Time to Visit</h3>
                    <p>September to May offers pleasant weather. December to February is perfect for experiencing chilly winters.</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>How to Reach</h3>
                    <p>Nearest airport: Pune (100 km). Well-connected by road from Mumbai, Pune, and other major cities.</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-utensils"></i>
                    <h3>Local Cuisine</h3>
                    <p>Don't miss strawberry with cream, corn patties, fudge, chikki, and authentic Maharashtrian food.</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-hotel"></i>
                    <h3>Accommodation</h3>
                    <p>Options range from luxury resorts to budget hotels and homestays to suit all preferences.</p>
                </div>
            </div>
        </div>
    </section>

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
                                
                                <!-- Image Gallery Section - FIXED -->
                                <div class="footer-gallery mt-4">
                                    <h4 class="footer-gallery-title">Gallery</h4>
                                    <div class="footer-gallery-grid">
                                        <div class="footer-gallery-item">
                                            <img src="images/about1.png" alt="Scenic view" class="img-fluid">
                                        </div>
                                        <div class="footer-gallery-item">
                                            <img src="images/about2.png" alt="Comfortable cab" class="img-fluid">
                                        </div>
                                        <div class="footer-gallery-item">
                                            <img src="images/about3.png" alt="Mountain road" class="img-fluid">
                                        </div>
                                        <div class="footer-gallery-item">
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