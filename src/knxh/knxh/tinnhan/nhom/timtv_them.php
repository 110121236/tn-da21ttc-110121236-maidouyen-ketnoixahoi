<?php
include '../../ketnoi/config.php';

$keyword = $_GET['keyword'] ?? '';
$results = [];

if ($keyword !== '') {
    $stmt = $conn->prepare("SELECT id, full_name FROM users WHERE full_name LIKE CONCAT('%', ?, '%') LIMIT 10");
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $results[] = ["id" => $row['id'], "name" => $row['full_name']];
    }
    $stmt->close();
}

echo json_encode($results);
?>
