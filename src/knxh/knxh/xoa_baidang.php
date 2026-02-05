<?php
session_start();
include 'ketnoi/config.php'; // đổi đúng đường dẫn nếu cần

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = intval($_POST['id']);
    $user_id = $_SESSION['user_id'];

    // Chỉ cho phép xóa bài của chính mình
    $stmt = $conn->prepare("DELETE FROM baidang WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $post_id, $user_id);

    if ($stmt->execute()) {
        // Lưu thông báo vào session
        $_SESSION['message'] = "✅ Bài đăng đã được xóa thành công!";
        header("Location: trangchu.php"); // đổi đúng file hiển thị trang chủ
        exit();
    } else {
        $_SESSION['message'] = "❌ Lỗi khi xóa bài đăng.";
        header("Location: trangchu.php");
        exit();
    }
    $stmt->close();
} else {
    $_SESSION['message'] = "❌ Yêu cầu không hợp lệ.";
    header("Location: trangchu.php");
    exit();
}
?>
