<?php
include 'ketnoi/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = 1; // Thay đổi ID người dùng khi thực tế sử dụng session
    $content = $_POST['noidung'];

    $sql = "INSERT INTO posts (user_id, noidung) VALUES ('$user_id', '$noidung')";

    if ($conn->query($sql) === TRUE) {
        echo "Đăng bài thành công!";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<form method="POST" action="dangbai.php">
    Nội dung bài đăng: <textarea name="noidung" required></textarea><br>
    <input type="submit" value="Đăng bài">
</form>
 