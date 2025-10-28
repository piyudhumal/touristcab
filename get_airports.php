<?php
require_once 'db.php';

header('Content-Type: application/json');

if (isset($_GET['query'])) {
    $query = $conn->real_escape_string($_GET['query']);
    
    $sql = "SELECT a.*, c.city_name 
            FROM airport a 
            JOIN cities c ON a.city_id = c.city_id 
            WHERE a.airport_name LIKE '%$query%' OR c.city_name LIKE '%$query%'
            ORDER BY a.airport_name 
            LIMIT 10";
    
    $result = $conn->query($sql);
    $airports = [];
    
    while ($row = $result->fetch_assoc()) {
        $airports[] = [
            'id' => $row['id'],
            'name' => $row['airport_name'] . ' (' . $row['city_name'] . ')',
            'airport_name' => $row['airport_name'],
            'city_name' => $row['city_name']
        ];
    }
    
    echo json_encode($airports);
} else {
    echo json_encode([]);
}
?>