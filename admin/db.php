<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "intercitycabtaxi_travel";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$conn->query( "CREATE TABLE IF NOT EXISTS cities (
    city_id INT AUTO_INCREMENT PRIMARY KEY,
    city_name VARCHAR(100) NOT NULL UNIQUE,
    city_status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");
// Add this to your existing db.php after the routes table creation
$conn->query("
    CREATE TABLE IF NOT EXISTS cabs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        route_id INT NOT NULL,
        cab_type VARCHAR(50) NOT NULL,
        city_id INT NOT NULL,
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

// Add this to db.php after the existing code
$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

// Create a default admin user if none exists
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result->fetch_assoc()['count'] == 0) {
    $default_username = "admin";
    $default_password = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password) VALUES ('$default_username', '$default_password')");
}


?>
