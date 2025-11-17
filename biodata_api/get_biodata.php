<?php
require_once 'config.php';
header('Content-Type: application/json');

$query = "SELECT * FROM mahasiswa ORDER BY id DESC";
$result = $conn->query($query);

$data = [];
while ($row = $result->fetch_assoc()) {
    $row['foto_url'] = !empty($row['foto'])
        ? "http://192.168.1.5/biodata_api/uploads/" . $row['foto']
        : null;
    $data[] = $row;
}

echo json_encode(["success" => true, "data" => $data]);
?>
