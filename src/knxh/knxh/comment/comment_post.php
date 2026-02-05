<?php
session_start();
include '../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);
$comment = trim($_POST['comment']);

if (!empty($comment)) {
  $sql = "INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("iis", $user_id, $post_id, $comment);
  $stmt->execute();
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>
