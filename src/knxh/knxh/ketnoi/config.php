<?php
$servername = "localhost";
$username = "root";  // mặc định là root
$password = "";      // không có mật khẩu mặc định
$dbname = "ketnoi_xh";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
