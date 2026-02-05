<?php
session_start();
include 'ketnoi/config.php';

// Kiểm tra đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Thiếu ID người dùng");
}

$view_user_id = intval($_GET['id']);  // ID của người được xem

// Lấy thông tin người dùng
$sqlUser = "SELECT * FROM users WHERE id = ?";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("i", $view_user_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();

if ($resultUser->num_rows === 0) {
    die("Không tìm thấy người dùng.");
}

$user = $resultUser->fetch_assoc();

// Lấy bài đăng
$sqlPosts = "SELECT * FROM baidang WHERE user_id = ? ORDER BY ngayDang DESC";
$stmtPosts = $conn->prepare($sqlPosts);
$stmtPosts->bind_param("i", $view_user_id);
$stmtPosts->execute();
$posts = $stmtPosts->get_result();

// Lấy bạn bè
$sqlFriends = "SELECT u.full_name, u.avatar FROM users u 
               JOIN banbe b ON u.id = b.friend_id 
               WHERE b.user_id = ? AND b.tinhTrang = 'accepted'";
$stmtFriends = $conn->prepare($sqlFriends);
$stmtFriends->bind_param("i", $view_user_id);
$stmtFriends->execute();
$friends = $stmtFriends->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang Cá Nhân Người Dùng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #fffde7;
    }
    .profile-header {
      background-color: #fbc02d;
    }
    .card {
      border: none;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<div class="container mt-4">

  <!-- Header -->
  <div class="profile-header position-relative">
    <img src="uploads/<?php echo htmlspecialchars($user['cover_image'] ?? 'default_cover.jpg'); ?>" class="w-100" style="height: 300px; object-fit: cover;">
    <div class="position-absolute bottom-0 start-0 p-3 d-flex align-items-end">
      <img src="uploads/<?php echo htmlspecialchars($user['avatar']); ?>" class="rounded-circle border border-white me-3" width="120" height="120" style="object-fit: cover;">
      <div>
        <h2><?php echo htmlspecialchars($user['username']); ?></h2>
        <p class="text-muted"><?php echo htmlspecialchars($user['bio']); ?></p>
      </div>
    </div>
  </div>

  <!-- Thông tin -->
  <div class="card mt-5">
    <div class="card-body">
      <h5>Giới thiệu</h5>
      <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
      <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
      <p><strong>Ngày tham gia:</strong> <?php echo date('d/m/Y', strtotime($user['ngayTao'])); ?></p>
    </div>
  </div>

  <!-- Bạn bè -->
  <div class="card mt-4">
    <div class="card-body">
      <h5>Bạn bè</h5>
      <div class="d-flex flex-wrap">
        <?php while ($friend = $friends->fetch_assoc()): ?>
          <div class="me-3 mb-3 text-center">
            <img src="uploads/<?php echo htmlspecialchars($friend['avatar']); ?>" class="rounded-circle" width="60" height="60" style="object-fit: cover;">
            <p class="mb-0"><?php echo htmlspecialchars($friend['full_name']); ?></p>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

  <!-- Bài đăng -->
  <?php while ($post = $posts->fetch_assoc()): ?>
    <div class="card mt-3">
      <div class="card-body">
        <p class="text-muted"><?php echo date('d/m/Y H:i', strtotime($post['ngayDang'])); ?></p>
        <p><?php echo nl2br(htmlspecialchars($post['noiDung'])); ?></p>
        <?php if ($post['image']): ?>
          <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" class="img-fluid rounded">
        <?php endif; ?>
      </div>
    </div>
  <?php endwhile; ?>

</div>
</body>
</html>
<?php
$conn->close();
?>
