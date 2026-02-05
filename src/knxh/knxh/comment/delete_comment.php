<?php
session_start();
include '../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    die("Chưa đăng nhập.");
}

if (!isset($_POST['comment_id'])) {
    die("Thiếu ID bình luận.");
}

$comment_id = intval($_POST['comment_id']);
$user_id = $_SESSION['user_id'];

// Kiểm tra xem bình luận có thuộc về người dùng hay không
$sqlCheck = "SELECT * FROM comments WHERE id = ? AND user_id = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("ii", $comment_id, $user_id);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result->num_rows === 0) {
    die("Không thể xóa bình luận này.");
}

// Xóa bình luận
$sqlDelete = "DELETE FROM comments WHERE id = ?";
$stmtDelete = $conn->prepare($sqlDelete);
$stmtDelete->bind_param("i", $comment_id);
$stmtDelete->execute();

$stmtDelete->close();
$conn->close();

// Quay lại trang trước
header("Location: " . $_SERVER["HTTP_REFERER"]);
exit();
?>
