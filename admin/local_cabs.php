<?php
include 'db.php';

// Get parameters from URL
$city_id = isset($_GET['city_id']) ? (int)$_GET['city_id'] : 0;
$pickup_date = $_GET['pickupDate'] ?? '';
$pickup_time = $_GET['pickupTime'] ?? '';

// Validate city ID
if ($city_id <= 0) {
    header("Location: index.php");
    exit();
}

// Get city name
$cityQuery = $conn->prepare("SELECT name FROM locations WHERE id = ?");
$cityQuery->bind_param("i", $city_id);
$cityQuery->execute();
$cityResult = $cityQuery->get_result();
$city = $cityResult->fetch_assoc();

if (!$city) {
    die("Invalid city selected");
}

// Get local cabs for the specified city
$cabsQuery = $conn->prepare("
    SELECT lc.*, loc.name as city_name 
    FROM local_cabs lc 
    JOIN locations loc ON lc.city_id = loc.id 
    WHERE lc.city_id = ? AND lc.is_active = TRUE
    ORDER BY lc.discounted_rate ASC
");
$cabsQuery->bind_param("i", $city_id);
$cabsQuery->execute();
$cabs = $cabsQuery->get_result();

// Default vehicle images mapping as a fallback
$default_vehicle_images = [
    'Sedan' => 'images/vehicles/sedan.jpg',
    'Hatchback' => 'images/vehicles/hatchback.jpg',
    'SUV' => 'images/vehicles/suv.jpg',
    'Luxury' => 'images/vehicles/luxury.jpg',
    'Mini Bus' => 'images/vehicles/minibus.jpg',
    'Tempo Traveller' => 'images/vehicles/tempotraveller.jpg'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local Cabs in <?php echo htmlspecialchars($city['name']); ?> - Tourist Cab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a6bff;
            --accent-color: #28a745;
            --danger-color: #dc3545;
            --text-color: #333;
            --secondary-text: #6c757d;
            --bg-light: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-color);
            padding-top: 80px;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .cab-card-container {
            max-width: 900px;
            margin: 2rem auto;
        }

        .cab-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            overflow: hidden;
        }

        .cab-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        }

        .cab-main-section {
            display: flex;
            align-items: center;
            padding: 1.5rem;
            position: relative;
        }

        .cab-image-wrapper {
            flex-shrink: 0;
            width: 150px;
            height: 100px;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 1.5rem;
        }

        .cab-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cab-info {
            flex-grow: 1;
            min-width: 200px;
        }

        .cab-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.2rem;
        }

        .cab-subtitle {
            font-size: 0.9rem;
            color: var(--secondary-text);
            margin-bottom: 1rem;
        }

        .cab-features {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .feature-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            font-size: 0.8rem;
            color: var(--secondary-text);
        }

        .feature-icon {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 0.3rem;
        }

        .price-section {
            text-align: right;
            margin-left: auto;
        }

        .price-current {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-color);
            line-height: 1;
        }

        .price-details {
            display: flex;
            align-items: baseline;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .price-original {
            font-size: 1.1rem;
            color: var(--secondary-text);
            text-decoration: line-through;
        }

        .price-savings {
            font-size: 0.9rem;
            color: var(--accent-color);
            font-weight: 600;
        }

        .btn-select-cab {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            padding: 0.75rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: background-color 0.2s ease-in-out;
            margin-top: 1rem;
        }

        .btn-select-cab:hover {
            background-color: #3a5ef7;
        }

        .cab-details-dropdown {
            background-color: #f1f5f9;
            padding: 1rem;
        }

        .details-dropdown-btn {
            width: 100%;
            text-align: left;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .details-dropdown-btn:after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            transition: transform 0.3s;
        }

        .details-dropdown-btn[aria-expanded="true"]:after {
            transform: rotate(180deg);
        }

        .details-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .details-list li {
            padding: 0.5rem 0;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }

        .details-list li i {
            margin-right: 0.75rem;
            color: var(--accent-color);
        }
        
        .details-list li .fas.fa-ban {
            color: var(--danger-color);
        }
        
        .details-list li .fas.fa-check {
            color: var(--accent-color);
        }
        
        .details-list li .fas.fa-info-circle {
            color: var(--primary-color);
        }

        .route-header {
            background-color: white;
            padding: 1.5rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .route-info {
            font-size: 0.9rem;
            color: var(--secondary-text);
        }
        
        .mobile-call-btn {
            display: none;
        }
        
        /* Facility tabs styling */
        .facility-tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 1rem;
        }
        
        .facility-tab {
            padding: 0.5rem 1rem;
            cursor: pointer;
            border: none;
            background: transparent;
            color: var(--secondary-text);
            font-weight: 500;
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
        
        .inclusion-item, .exclusion-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .inclusion-icon {
            color: var(--accent-color);
            margin-right: 0.75rem;
        }
        
        .exclusion-icon {
            color: var(--danger-color);
            margin-right: 0.75rem;
        }
        
        .no-items {
            color: var(--secondary-text);
            font-style: italic;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 992px) {
            body {
                padding-top: 70px;
            }
            
            .navbar-brand img {
                height: 35px;
            }
            
            .desktop-call-btn {
                display: none;
            }
            
            .mobile-call-btn {
                display: inline-block;
            }
        }

        @media (max-width: 768px) {
            .cab-main-section {
                flex-direction: column;
                text-align: center;
                align-items: center;
            }

            .cab-image-wrapper {
                width: 100%;
                height: 150px;
                margin-right: 0;
                margin-bottom: 1rem;
            }

            .cab-info, .price-section {
                text-align: center;
            }

            .price-section {
                margin-top: 1.5rem;
                width: 100%;
            }

            .price-details {
                justify-content: center;
            }

            .cab-features {
                justify-content: center;
            }

            .btn-select-cab {
                width: 100%;
            }
            
            .route-header {
                padding: 1rem 0;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-brand span {
                display: none;
            }
            
            .cab-title {
                font-size: 1.3rem;
            }
            
            .price-current {
                font-size: 1.8rem;
            }
            
            .cab-features {
                gap: 1rem;
            }
            
            .facility-tabs {
                flex-direction: column;
            }
            
            .facility-tab {
                padding: 0.75rem;
                border-bottom: 1px solid #eee;
            }
        }
        
        .local-package-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .package-detail {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 8px;
            background-color: white;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .package-label {
            font-weight: 500;
        }
        
        .package-value {
            color: var(--primary-color);
            font-weight: 600;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">
            <a class="navbar-brand text-dark fw-bold" href="index.php">
                <img src="images/Taxi logo.png" alt="Tourist Cab Logo">
                <span>Tourist Cab</span>
            </a>
            
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item desktop-call-btn ms-lg-2">
                        <a href="tel:+919763177055" class="btn btn-primary rounded-pill">
                            <i class="fas fa-phone me-1"></i> +91 9763177055
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Mobile phone number -->
            <div class="mobile-call-btn ms-2">
                <a href="tel:+919763177055" class="btn btn-sm btn-primary rounded-pill py-1 px-3">
                    <i class="fas fa-phone me-1"></i> Call
                </a>
            </div>
        </div>
    </nav>

    <div class="route-header">
        <div class="container">
            <div class="d-flex align-items-center">
                <a href="index.php" class="me-3 text-decoration-none text-primary"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <h5 class="mb-1">Local Cabs in <?php echo htmlspecialchars($city['name']); ?></h5>
                    <div class="route-info">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="me-2"><?php echo htmlspecialchars($city['name']); ?> City</span>
                            <span class="badge bg-secondary me-2">Local</span>
                            <?php if (!empty($pickup_date)): ?>
                                <span><i class="far fa-calendar-alt me-1"></i> <?php echo date('d-m-Y', strtotime($pickup_date)); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($pickup_time)): ?>
                                <span><i class="far fa-clock me-1 ms-2"></i> <?php echo date('h:i A', strtotime($pickup_time)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container cab-container">
        <?php if ($cabs->num_rows > 0): ?>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <?php
                    $cabIndex = 0;
                    while ($cab = $cabs->fetch_assoc()): 
                        $cabIndex++;
                        $vehicleType = $cab['vehicle_type'];
                        $imagePath = $cab['vehicle_url'] ?: ($default_vehicle_images[$vehicleType] ?? 'images/vehicles/default.jpg');
                        $hasDiscount = ($cab['discounted_rate'] > 0 && $cab['discounted_rate'] < $cab['base_rate']);
                        
                        // Get inclusions and exclusions from database
                        $inclusions = !empty($cab['inclusive_details']) ? explode(',', $cab['inclusive_details']) : [];
                        $exclusions = !empty($cab['exclusive_details']) ? explode(',', $cab['exclusive_details']) : [];
                    ?>
                    <div class="cab-card mb-4">
                        <div class="cab-main-section">
                            <div class="cab-image-wrapper">
                                <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($cab['vehicle_type']); ?>" class="cab-image">
                            </div>
                            <div class="cab-info">
                                <div class="cab-title"><?php echo htmlspecialchars($cab['vehicle_name']); ?></div>
                                <div class="cab-subtitle"><?php echo htmlspecialchars($cab['vehicle_type']); ?> • Seats up to <?php echo $cab['seating_capacity'] ?? 4; ?> people</div>
                                
                                <div class="local-package-info mt-2">
                                    <div class="package-detail">
                                        <span class="package-label">Base Rate (<?php echo $cab['min_km'] ?? 0; ?> km):</span>
                                        <span class="package-value">₹<?php echo number_format($cab['base_rate'], 2); ?></span>
                                    </div>
                                    <?php if ($cab['per_km_rate'] > 0): ?>
                                    <div class="package-detail">
                                        <span class="package-label">Additional per km:</span>
                                        <span class="package-value">₹<?php echo number_format($cab['per_km_rate'], 2); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if ($cab['ac_charges'] > 0): ?>
                                    <div class="package-detail">
                                        <span class="package-label">AC Charges:</span>
                                        <span class="package-value">₹<?php echo number_format($cab['ac_charges'], 2); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="cab-features">
                                    <?php if ($cab['ac_charges'] > 0): ?>
                                        <div class="feature-item">
                                            <i class="fas fa-snowflake feature-icon"></i>
                                            <span>AC Included</span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="feature-item">
                                        <i class="fas fa-user-friends feature-icon"></i>
                                        <span><?php echo $cab['seating_capacity'] ?? 4; ?> Seater</span>
                                    </div>
                                    <?php if ($hasDiscount): ?>
                                        <div class="feature-item">
                                            <i class="fas fa-tag feature-icon"></i>
                                            <span>Discounted Rate</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="price-section">
                                <?php if ($hasDiscount): ?>
                                    <div class="price-details">
                                        <span class="price-original">₹<?php echo number_format($cab['base_rate'], 0); ?></span>
                                        <span class="price-savings">Save ₹<?php echo number_format($cab['base_rate'] - $cab['discounted_rate'], 0); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="price-current">₹<?php echo number_format($hasDiscount ? $cab['discounted_rate'] : $cab['base_rate'], 0); ?></div>
                                <form action="local_booking.php" method="GET">
                                    <input type="hidden" name="cab_id" value="<?php echo $cab['id']; ?>">
                                    <input type="hidden" name="city_id" value="<?php echo $city_id; ?>">
                                    <input type="hidden" name="pickupDate" value="<?php echo htmlspecialchars($pickup_date); ?>">
                                    <input type="hidden" name="pickupTime" value="<?php echo htmlspecialchars($pickup_time); ?>">
                                    <button type="submit" class="btn btn-select-cab">Book Now</button>
                                </form>
                            </div>
                        </div>

                        <div class="cab-details-dropdown">
                            <button class="details-dropdown-btn" type="button" data-bs-toggle="collapse" data-bs-target="#details-<?php echo $cabIndex; ?>" aria-expanded="false" aria-controls="details-<?php echo $cabIndex; ?>">
                                Details
                            </button>
                            
                            <div id="details-<?php echo $cabIndex; ?>" class="collapse">
                                <div class="facility-tabs mt-3">
                                    <button class="facility-tab active" data-target="inclusions-<?php echo $cabIndex; ?>">Inclusions</button>
                                    <button class="facility-tab" data-target="exclusions-<?php echo $cabIndex; ?>">Exclusions</button>
                                    <button class="facility-tab" data-target="terms-<?php echo $cabIndex; ?>">Terms & Conditions</button>
                                </div>
                                
                                <!-- Inclusions Section -->
                                <div id="inclusions-<?php echo $cabIndex; ?>" class="facility-content active">
                                    <?php if (!empty($inclusions)): ?>
                                        <?php foreach ($inclusions as $inclusion): ?>
                                        <div class="inclusion-item">
                                            <i class="fas fa-check text-success me-2"></i>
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
                                            <i class="fas fa-times text-danger me-2"></i>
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
                                            <div class="term-item mt-2">
                                                <i class="fas fa-info-circle text-primary me-2"></i>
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
                    <?php endwhile; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="no-cabs-container text-center py-5">
                <i class="fas fa-taxi fa-3x text-muted mb-3"></i>
                <h4 class="mb-3">No local cabs available</h4>
                <p class="text-muted mb-4">We couldn't find any available local cabs for this city.</p>
                <a href="index.php" class="btn btn-primary">Try another city</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Facility tabs functionality
            const facilityTabs = document.querySelectorAll('.facility-tab');
            
            facilityTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const parent = this.closest('.collapse');
                    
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
            
            // Initialize Bootstrap collapse components
            const collapseElements = document.querySelectorAll('.collapse');
            collapseElements.forEach(el => {
                el.addEventListener('show.bs.collapse', function() {
                    // When a collapse is shown, activate the first tab
                    const firstTab = this.querySelector('.facility-tab');
                    if (firstTab) {
                        firstTab.click();
                    }
                });
            });
        });
    </script>
</body>
</html>