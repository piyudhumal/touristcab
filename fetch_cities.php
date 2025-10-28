<?php
include 'db.php';

$search = $_GET['query'] ?? '';
$data = [];

if ($search !== '') {
    $sql = "SELECT city_id, city_name 
            FROM cities 
            WHERE city_status = 1 AND city_name LIKE ? 
            ORDER BY city_name ASC 
            LIMIT 10";
    $stmt = $conn->prepare($sql);
    $like = "%".$search."%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>
