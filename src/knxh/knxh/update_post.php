<?php
session_start();
include 'ketnoi/config.php';


if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập']);
  exit;
}

if (empty($_POST['post_id']) || empty($_POST['noiDung'])) {
  echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu']);
  exit;
}

$post_id = (int)$_POST['post_id'];
$noiDung = trim($_POST['noiDung']);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
  UPDATE posts
  SET noiDung = ?
  WHERE id = ? AND user_id = ?
");

$stmt->bind_param("sii", $noiDung, $post_id, $user_id);

if ($stmt->execute() && $stmt->affected_rows >= 0) {
  echo json_encode([
    'success' => true,
    'post_id' => $post_id,
    'noiDung' => $noiDung
  ]);
} else {
  echo json_encode([
    'success' => false,
    'message' => 'Không cập nhật được'
  ]);
}
