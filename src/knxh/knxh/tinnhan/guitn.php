<?php
// send_message.php
session_start();
include '../ketnoi/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $ngGui_id = $_SESSION['user_id'];
    $ngNhan_id = intval($_POST['friend_id']);
    $noiDung = trim($_POST['message']);

    if ($noiDung !== '' && $ngNhan_id > 0) {
        $stmt = $conn->prepare("INSERT INTO tinnhan (ngGui_id, ngNhan_id, noiDung) VALUES (?, ?, ?)");
        $stmt->bind_param('iis', $ngGui_id, $ngNhan_id, $noiDung);
        
        if ($stmt->execute()) {
            header("Location: ../trangchu.php?tab=tinnhan&active_tab=canhan&friend_id=$ngNhan_id");
exit();

        
        } else {
            echo "Lỗi gửi tin nhắn: " . $conn->error;
        }
    } else {
        echo "Tin nhắn không được để trống.";
    }
} else {
    echo "Phương thức không hợp lệ.";
}
