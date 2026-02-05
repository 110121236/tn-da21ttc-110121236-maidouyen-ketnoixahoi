<?php
session_start();
include '../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // người đang đăng nhập

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $friend_id = intval($_POST['friend_id']);

    if ($action === 'cancel_request') {
        // Hủy lời mời kết bạn
        $stmt = $conn->prepare("DELETE FROM banbe WHERE user_id = ? AND friend_id = ? AND tinhTrang = 'pending'");
        $stmt->bind_param("ii", $user_id, $friend_id);
        $stmt->execute();
    }

    else if ($action === 'accept_request') {
        // Chấp nhận lời mời kết bạn
        $stmt = $conn->prepare("UPDATE banbe SET tinhTrang = 'accepted' 
                                WHERE user_id = ? AND friend_id = ? AND tinhTrang = 'pending'");
        $stmt->bind_param("ii", $friend_id, $user_id); // friend_id là người gửi lời mời
        $stmt->execute();

        // Gửi thông báo cho người gửi
        $msg = "Người dùng ID $user_id đã chấp nhận lời mời kết bạn của bạn.";
        $stmt2 = $conn->prepare("INSERT INTO thongbao (user_id, noiDung) VALUES (?, ?)");
        $stmt2->bind_param("is", $friend_id, $msg);
        $stmt2->execute();
    }

    // Quay lại trang cá nhân
    header("Location: ../trangcanhan.php?id=$friend_id");
    exit();
}
?>
