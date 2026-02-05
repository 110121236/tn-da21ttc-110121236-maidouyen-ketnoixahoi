<?php
session_start();
include '../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    die("Bạn cần đăng nhập.");
}

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];
$content = trim($_POST['content']);

if ($content === '') {
    die("Nội dung bình luận không được để trống.");
}

$sql = "INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $user_id, $post_id, $content);
$stmt->execute();

header("Location: trangcanhan.php?id=" . $_GET['id']);
exit();
?>
