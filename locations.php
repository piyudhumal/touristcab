<?php
require_once 'db.php';

$query = $_GET['query'] ?? '';
$data = [];

if ($query !== '') {
    $sql = "SELECT id, name 
            FROM locations 
            WHERE name LIKE ? 
            ORDER BY name ASC 
            LIMIT 10";

    $stmt = $conn->prepare($sql);
    $like = "%" . $query . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "id" => $row['id'],
            "name" => $row['name']
        ];
    }
}

echo json_encode($data);
?>
