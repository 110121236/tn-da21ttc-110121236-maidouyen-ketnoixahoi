<?php
session_start();
include 'ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    echo "Bạn chưa đăng nhập!";
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id'] ?? 0);
$friend_id = intval($_POST['friend_id'] ?? 0);
$group_id  = intval($_POST['group_id'] ?? 0);

if ($post_id <= 0) {
    echo "Dữ liệu không hợp lệ!";
    exit;
}

// Lấy nội dung bài đăng
$stmt = $conn->prepare("SELECT noiDung, image FROM baidang WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    echo "Không tìm thấy bài đăng!";
    exit;
}

$content = "Chia sẻ bài viết: " . $post['noiDung'];
if (!empty($post['image'])) {
    $content .= " [Ảnh: " . $post['image'] . "]";
}

// Nếu chia sẻ cho bạn bè (tin nhắn riêng)
if ($friend_id > 0) {
    $stmt = $conn->prepare("INSERT INTO tinnhan (ngGui_id, ngNhan_id, noiDung) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $friend_id, $content);
    $stmt->execute();
    echo "Đã chia sẻ cho bạn bè!";
    exit;
}

// Nếu chia sẻ vào nhóm
if ($group_id > 0) {
    $stmt = $conn->prepare("INSERT INTO group_messages (group_id, user_id, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $group_id, $user_id, $content);
    $stmt->execute();
    echo "Đã chia sẻ vào nhóm!";
    exit;
}
