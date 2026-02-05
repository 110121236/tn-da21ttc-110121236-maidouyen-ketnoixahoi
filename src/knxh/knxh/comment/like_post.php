<?php
session_start();
include '../ketnoi/config.php';

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);

$check = $conn->prepare("SELECT id FROM like_post WHERE user_id=? AND post_id=?");
$check->bind_param("ii", $user_id, $post_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    // Đã like → bỏ like
    $conn->query("DELETE FROM like_post WHERE user_id=$user_id AND post_id=$post_id");
    $liked = false;
} else {
    // Chưa like → thêm like
    $conn->query("INSERT INTO like_post(user_id, post_id) VALUES ($user_id, $post_id)");
    $liked = true;
}

// Đếm lại số like
$countRes = $conn->query("SELECT COUNT(*) AS total FROM like_post WHERE post_id=$post_id");
$count = $countRes->fetch_assoc()['total'];

echo json_encode([
    'liked' => $liked,
    'count' => $count
]);
