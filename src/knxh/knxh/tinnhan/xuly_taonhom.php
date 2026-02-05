<?php
include '../ketnoi/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    exit;
}
$user_id = $_SESSION['user_id'];

$ten_nhom = $_POST['ten_nhom'];
$anh_nhom = '';
$thanhvien_ids = !empty($_POST['thanhvien_ids']) ? explode(',', $_POST['thanhvien_ids']) : [];

if (!empty($_FILES['anh_nhom']['name'])) {
    $target_dir = "../uploads/";
    $anh_nhom = basename($_FILES['anh_nhom']['name']);
    $target_file = $target_dir . $anh_nhom;
    move_uploaded_file($_FILES["anh_nhom"]["tmp_name"], $target_file);
} else {
    $anh_nhom = "default_group.png";
}

// Thêm nhóm
$stmt = $conn->prepare("INSERT INTO nhom (name, avatar, ngTao) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $ten_nhom, $anh_nhom, $user_id);
$stmt->execute();
$new_group_id = $stmt->insert_id;

// Thêm người tạo nhóm
$stmt2 = $conn->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
$stmt2->bind_param("ii", $new_group_id, $user_id);
$stmt2->execute();

// Thêm các thành viên được chọn
$stmt3 = $conn->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
foreach ($thanhvien_ids as $id) {
    $stmt3->bind_param("ii", $new_group_id, $id);
    $stmt3->execute();
}

header("Location: ../trangchu.php?tab=tinnhan&active_tab=nhom");
exit;
?>
