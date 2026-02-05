<?php
session_start();
include 'ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: trangchu.php");
    exit();
}

$userId = $_SESSION['user_id'];
$noiDung = trim($_POST['noiDung'] ?? '');
$imagePath = null;

$uploadDir = __DIR__ . '/uploads_baidang/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allow = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($ext, $allow)) {
        $fileName = uniqid('post_') . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = $fileName;
        }
    }
}

$stmt = $conn->prepare(
    "INSERT INTO baidang (user_id, noiDung, image) VALUES (?, ?, ?)"
);
$stmt->bind_param("iss", $userId, $noiDung, $imagePath);
$stmt->execute();

header("Location: trangchu.php?tab=posts");
exit();
