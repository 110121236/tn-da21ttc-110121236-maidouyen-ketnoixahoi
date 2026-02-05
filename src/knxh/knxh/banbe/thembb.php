<?php
session_start();
include '../ketnoi/config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: ../taikhoan/dangnhap.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$friend_id = intval($_GET['id']);

if ($user_id === $friend_id) {
    die("Không thể kết bạn với chính mình.");
}

// Kiểm tra đã có lời mời hoặc đã là bạn
$sqlCheck = "SELECT 1 FROM banbe
             WHERE (user_id = ? AND friend_id = ?)
                OR (user_id = ? AND friend_id = ?)";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("iiii", $user_id, $friend_id, $friend_id, $user_id);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows === 0) {
    // Thêm lời mời kết bạn
    $sqlInsert = "INSERT INTO banbe (user_id, friend_id, tinhTrang)
                  VALUES (?, ?, 'pending')";
    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bind_param("ii", $user_id, $friend_id);
    $stmtInsert->execute();

    // Gửi thông báo
    $noidung = "Người dùng #$user_id đã gửi lời mời kết bạn cho bạn.";
    $stmtTb = $conn->prepare(
        "INSERT INTO thongbao (user_id, noiDung) VALUES (?, ?)"
    );
    $stmtTb->bind_param("is", $friend_id, $noidung);
    $stmtTb->execute();
}

header("Location: ../trangchu.php?id=$friend_id");
exit();
