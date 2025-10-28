[file name]: get_intermediate_stops.php
[file content begin]
<?php
// get_intermediate_stops.php
require_once 'db.php';
require_once 'booking_functions.php';

if (isset($_GET['route_id'])) {
    $route_id = intval($_GET['route_id']);
    $stops = getIntermediateStops($route_id);
    
    header('Content-Type: application/json');
    echo json_encode($stops);
    exit();
}

header('HTTP/1.1 400 Bad Request');
echo json_encode(['error' => 'Route ID not provided']);
[file content end]