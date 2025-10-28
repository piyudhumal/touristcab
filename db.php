<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'intercitycabtaxi_travel';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Create tables if they don't exist
$conn->query("
    CREATE TABLE IF NOT EXISTS locations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        image_url VARCHAR(255),
        is_popular BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$conn->query("
    CREATE TABLE IF NOT EXISTS routes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        from_location_id INT NOT NULL,
        to_location_id INT NOT NULL,
        distance DECIMAL(10,2),
        duration VARCHAR(50),
        route_details TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");


// Add this to your existing db.php after the routes table creation
$conn->query("
    CREATE TABLE IF NOT EXISTS cabs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        route_id INT NOT NULL,
        cab_type VARCHAR(50) NOT NULL,
        from_location_id  INT NOT NULL,
        to_location_id  INT NOT NULL,
        capacity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        contact_number VARCHAR(20),
        is_available BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

// Add this helper function to get routes with location names
function getRoutesWithLocations($conn) {
    $result = $conn->query("
        SELECT r.*, 
               f.name as from_name, 
               t.name as to_name 
        FROM routes r
        JOIN locations f ON r.from_location_id = f.id
        JOIN locations t ON r.to_location_id = t.id
        ORDER BY r.created_at DESC
    ");
    $routes = [];
    while ($row = $result->fetch_assoc()) {
        $routes[] = $row;
    }
    return $routes;
}

// Helper functions
function getLocations($conn) {
    $result = $conn->query("SELECT * FROM locations ORDER BY name");
    $locations = [];
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row;
    }
    return $locations;
}
?>