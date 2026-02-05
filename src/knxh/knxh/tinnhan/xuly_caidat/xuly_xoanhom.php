<?php
include '../../ketnoi/config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
$group_id = $_POST['group_id'] ?? null;

if (!$user_id || !$group_id) {
    echo "❌ Thiếu thông tin.";
    exit;
}

// Kiểm tra người dùng có phải là người tạo nhóm không
$stmt = $conn->prepare("SELECT ngTao FROM nhom WHERE id = ?");
$stmt->bind_param("i", $group_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "❌ Nhóm không tồn tại.";
    exit;
}

if ($row['ngTao'] != $user_id) {
    echo "❌ Chỉ người tạo nhóm mới có thể xoá.";
    exit;
}

// Tiến hành xoá nhóm và các thành viên liên quan
$conn->begin_transaction();

try {
    // Xoá thành viên
    $stmt1 = $conn->prepare("DELETE FROM group_members WHERE group_id = ?");
    $stmt1->bind_param("i", $group_id);
    $stmt1->execute();
    $stmt1->close();

    // Xoá nhóm
    $stmt2 = $conn->prepare("DELETE FROM nhom WHERE id = ?");
    $stmt2->bind_param("i", $group_id);
    $stmt2->execute();
    $stmt2->close();

    $conn->commit();
    echo "✅ Nhóm đã được xoá.";
} catch (Exception $e) {
    $conn->rollback();
    echo "❌ Lỗi khi xoá nhóm: " . $e->getMessage();
}

$conn->close();
?>
