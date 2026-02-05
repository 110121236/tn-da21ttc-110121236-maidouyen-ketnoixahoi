<?php
// xuly_thanhvien.php
include '../../ketnoi/config.php';

$group_id = $_GET['group_id'] ?? '';
if (!$group_id) {
    echo json_encode([]);
    exit;
}

// Lấy danh sách thành viên
$stmt = $conn->prepare("SELECT u.full_name FROM group_members gm JOIN users u ON gm.user_id = u.id WHERE gm.group_id = ?");
$stmt->bind_param("i", $group_id);
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while ($row = $result->fetch_assoc()) {
    $members[] = ['full_name' => $row['full_name']];
}

echo json_encode($members);
?>
