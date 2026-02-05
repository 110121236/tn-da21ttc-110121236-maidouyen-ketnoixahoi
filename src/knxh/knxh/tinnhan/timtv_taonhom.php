<?php
session_start();
include '../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    exit;
}
$user_id = $_SESSION['user_id'];

$keyword = $_GET['keyword'] ?? '';

if (empty($keyword)) exit;

$sql = "SELECT id, full_name, avatar FROM users 
        WHERE id != ? AND full_name LIKE CONCAT('%', ?, '%') LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $keyword);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $avatar = !empty($row['avatar']) ? htmlspecialchars($row['avatar']) : 'default_user.png';
    echo '<div class="d-flex align-items-center mb-2">
            <img src="uploads/' . $avatar . '" width="35" height="35" class="rounded-circle me-2">
            <span>' . htmlspecialchars($row['full_name']) . '</span>
            <button type="button" class="btn btn-sm btn-outline-primary ms-auto chon-tv" data-id="' . $row['id'] . '" data-ten="' . htmlspecialchars($row['full_name']) . '">Chọn</button>
          </div>';
}
?>
