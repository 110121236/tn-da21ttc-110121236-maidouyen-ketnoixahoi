<?php
session_start();
include '../ketnoi/config.php';

$my_id = $_SESSION['user_id'];
$friend_id = $_GET['friend_id'];

$sql = "SELECT * FROM tinnhan WHERE 
        (ngGui_id = ? AND ngNhan_id = ?) OR (ngGui_id = ? AND ngNhan_id = ?)
        ORDER BY ngayGui ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiii", $my_id, $friend_id, $friend_id, $my_id);
$stmt->execute();
$result = $stmt->get_result();

while ($msg = $result->fetch_assoc()) {
    $align = $msg['ngGui_id'] == $my_id ? 'me' : 'friend';
    echo "<div class='message $align'>".htmlspecialchars($msg['noiDung'])."</div>";
}
