<?php
include '../../ketnoi/config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
$group_id = $_POST['group_id'] ?? null;

if (!$user_id || !$group_id) {
    echo "❌ Thiếu thông tin.";
    exit;
}

// Kiểm tra người dùng có phải thành viên nhóm không
$stmt = $conn->prepare("SELECT * FROM group_members WHERE group_id = ? AND user_id = ?");
$stmt->bind_param("ii", $group_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❗ Bạn không thuộc nhóm này.";
    exit;
}
$stmt->close();

// Kiểm tra nếu là người tạo nhóm thì không cho rời ở đây
$stmt = $conn->prepare("SELECT created_by FROM group_chat WHERE id = ?");
$stmt->bind_param("i", $group_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($row && $row['created_by'] == $user_id) {
    echo "❗ Bạn là người tạo nhóm. Vui lòng dùng chức năng 'Xóa nhóm'.";
    exit;
}

// Xóa khỏi nhóm
$stmt = $conn->prepare("DELETE FROM group_members WHERE group_id = ? AND user_id = ?");
$stmt->bind_param("ii", $group_id, $user_id);

if ($stmt->execute()) {
    echo "✅ Rời nhóm thành công.";
} else {
    echo "❌ Rời nhóm thất bại.";
}
$stmt->close();
$conn->close();
?>
