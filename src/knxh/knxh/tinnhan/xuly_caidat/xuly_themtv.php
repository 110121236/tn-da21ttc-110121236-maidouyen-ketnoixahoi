<?php
include '../../ketnoi/config.php';

$group_id = $_POST['group_id'] ?? '';
$member_id = $_POST['member_id'] ?? '';

// Kiểm tra dữ liệu
if (empty($group_id) || empty($member_id)) {
    echo "Thiếu thông tin.";
    exit;
}

// Kiểm tra xem thành viên đã có trong nhóm chưa
$stmt = $conn->prepare("SELECT * FROM group_members WHERE group_id = ? AND user_id = ?");
$stmt->bind_param("ii", $group_id, $member_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "❗ Thành viên đã có trong nhóm.";
    $stmt->close();
    exit;
}
$stmt->close();

// Thêm thành viên vào nhóm
$stmt = $conn->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
$stmt->bind_param("ii", $group_id, $member_id);

if ($stmt->execute()) {
    echo "✅ Đã thêm thành viên thành công.";
} else {
    echo "❌ Thêm thất bại. Vui lòng thử lại.";
}
$stmt->close();
$conn->close();
?>
