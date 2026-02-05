<?php
session_start();
include '../ketnoi/config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Chưa đăng nhập']);
    exit();
}

if (!isset($_GET['friend_id'])) {
    echo json_encode(['error' => 'Thiếu friend_id']);
    exit();
}

require 'db.php';

$user_id = $_SESSION['user_id'];
$friend_id = intval($_GET['friend_id']);

$stmt = $conn->prepare("SELECT * FROM tinnhan WHERE (ngGui_id = ? AND ngNhan_id = ?) OR (ngGui_id = ? AND ngNhan_id = ?) ORDER BY ngayGui ASC");
$stmt->bind_param('iiii', $user_id, $friend_id, $friend_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'id' => $row['id'],
        'ngGui_id' => $row['ngGui_id'],
        'ngNhan_id' => $row['ngNhan_id'],
        'noiDung' => $row['noiDung'],
        'ngayGui' => $row['ngayGui']
    ];
}

echo json_encode($messages);
