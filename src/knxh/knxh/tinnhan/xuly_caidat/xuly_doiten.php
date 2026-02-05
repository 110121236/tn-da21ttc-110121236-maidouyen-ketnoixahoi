<?php
session_start();
include '../../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    die("Chưa đăng nhập");
}

$group_id = $_POST['group_id'];
$ten_moi = trim($_POST['ten_moi']);
$user_id = $_SESSION['user_id'];

// Kiểm tra xem người dùng có trong nhóm không (có thể kiểm tra thêm là người tạo nếu muốn)
$stmt = $conn->prepare("SELECT * FROM group_members WHERE group_id = ? AND user_id = ?");
$stmt->bind_param("ii", $group_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE nhom SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $ten_moi, $group_id);
    if ($stmt->execute()) {
        echo "✅ Đổi tên nhóm thành công!";
    } else {
        echo "❌ Lỗi khi đổi tên nhóm!";
    }
} else {
    echo "❌ Bạn không thuộc nhóm này!";
}
