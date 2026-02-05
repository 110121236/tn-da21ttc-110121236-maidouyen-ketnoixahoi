<?php
session_start();
require_once __DIR__ . '/../../ketnoi/config.php';

/* Kiểm tra đăng nhập */
if (!isset($_SESSION['user_id'])) {
    echo 'ERROR_LOGIN';
    exit;
}

$user_id  = (int) $_SESSION['user_id'];
$group_id = isset($_POST['group_id']) ? (int) $_POST['group_id'] : 0;
$message  = isset($_POST['message']) ? trim($_POST['message']) : '';

/* Validate dữ liệu */
if ($group_id <= 0 || $message === '') {
    echo 'ERROR_DATA';
    exit;
}

/* Kiểm tra user có trong nhóm không */
$check = $conn->prepare("
    SELECT 1 
    FROM group_members 
    WHERE group_id = ? AND user_id = ?
");
$check->bind_param("ii", $group_id, $user_id);
$check->execute();

if ($check->get_result()->num_rows === 0) {
    echo 'ERROR_NOT_MEMBER';
    exit;
}

/* Gửi tin nhắn */
$stmt = $conn->prepare("
    INSERT INTO group_messages (group_id, sender_id, message, sent_at)
    VALUES (?, ?, ?, NOW())
");
$stmt->bind_param("iis", $group_id, $user_id, $message);

if ($stmt->execute()) {
    echo 'OK'; // 🔥 DÒNG QUYẾT ĐỊNH
} else {
    echo 'ERROR_INSERT';
}
