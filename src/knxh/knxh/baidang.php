<?php
session_start();
include 'ketnoi/config.php';

// Kiểm tra đăng nhập
$user = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT id, username, full_name, avatar FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
} else {
    header("Location: index.php");
    exit();
}

// Tìm kiếm
$searchResults = [];
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $keyword = '%' . trim($_GET['search']) . '%';
    $sqlSearch = "SELECT id, username, full_name, avatar 
                  FROM users 
                  WHERE (full_name LIKE ? OR username LIKE ?) AND id != ?";
    $stmtSearch = $conn->prepare($sqlSearch);
    $stmtSearch->bind_param("ssi", $keyword, $keyword, $user['id']);
    $stmtSearch->execute();
    $searchResults = $stmtSearch->get_result();
}

// Lấy danh sách bạn bè
$friendIds = [];
$sqlF = "SELECT friend_id AS fid FROM banbe WHERE user_id=? AND tinhTrang='accepted'
         UNION
         SELECT user_id AS fid FROM banbe WHERE friend_id=? AND tinhTrang='accepted'";
$stmtF = $conn->prepare($sqlF);
$stmtF->bind_param("ii", $user['id'], $user['id']);
$stmtF->execute();
$resF = $stmtF->get_result();
while ($r = $resF->fetch_assoc()) {
    $friendIds[] = $r['fid'];
}
$ids = count($friendIds) ? implode(',', $friendIds) : '0';

// Lấy bài đăng
$sqlP = "SELECT p.*, u.username, u.avatar, u.full_name
         FROM baidang p
         JOIN users u ON p.user_id = u.id
         WHERE p.user_id IN ($ids)
         ORDER BY p.ngayDang DESC";
$posts = $conn->query($sqlP);

// Thông báo
$sqlNotifications = "SELECT * FROM thongbao WHERE user_id = ? ORDER BY ngayThongbao DESC LIMIT 5";
$stmtNotifications = $conn->prepare($sqlNotifications);
$stmtNotifications->bind_param("i", $user['id']);
$stmtNotifications->execute();
$notifications = $stmtNotifications->get_result();
$notificationCount = $notifications->num_rows;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Trang Bài Đăng</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.getElementById("toggleNotification");
  const notificationBox = document.getElementById("notificationBox");

  if (toggleBtn && notificationBox) {
    toggleBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      notificationBox.style.display =
        (notificationBox.style.display === "none" || notificationBox.style.display === "")
          ? "block" : "none";
    });

    document.addEventListener("click", function (e) {
      if (!notificationBox.contains(e.target) && e.target !== toggleBtn) {
        notificationBox.style.display = "none";
      }
    });
  }
});
</script>

<body>

<header class="bg-light shadow-sm py-3">
<div class="container">

<nav class="d-flex justify-content-center gap-4">
<a href="baidang.php" class="fw-semibold text-dark">Trang Chủ</a>

<div class="position-relative">
<button class="btn btn-link fw-semibold text-dark" id="toggleNotification">
Thông báo
<?php if ($notificationCount > 0): ?>
<span class="badge bg-danger"><?php echo $notificationCount; ?></span>
<?php endif; ?>
</button>

<div id="notificationBox" class="card position-absolute end-0 mt-2" style="width:350px;display:none;z-index:999;">
<div class="card-header bg-warning text-white">Thông báo mới</div>
<div class="card-body p-0">
<?php if ($notificationCount == 0): ?>
<div class="p-3 text-muted text-center">Không có thông báo</div>
<?php else: ?>
<ul class="list-group list-group-flush">
<?php while ($tb = $notifications->fetch_assoc()): ?>
<li class="list-group-item">
<?php echo htmlspecialchars($tb['noidung']); ?><br>
<small><?php echo date('d/m/Y H:i', strtotime($tb['ngayThongbao'])); ?></small>
</li>
<?php endwhile; ?>
</ul>
<?php endif; ?>
</div>
</div>
</div>
</nav>

</div>
</header>

<div class="container mt-4">
<div class="row">

<div class="col-md-9">

<?php if ($posts->num_rows == 0): ?>
<div class="alert alert-warning">Chưa có bài đăng</div>
<?php else: ?>

<?php while ($post = $posts->fetch_assoc()): ?>

<?php
// Lấy comment
$sqlC = "SELECT c.*, u.full_name, u.avatar 
         FROM comments c JOIN users u ON c.user_id = u.id
         WHERE c.post_id = ? ORDER BY c.created_at ASC";
$stmtC = $conn->prepare($sqlC);
$stmtC->bind_param("i", $post['id']);
$stmtC->execute();
$comments = $stmtC->get_result();

$imgPath = "./uploads/" . $post['image'];
$avatarPath = "./uploads/" . $post['avatar'];
?>

<div class="card mb-3">
<div class="card-body">

<div class="d-flex mb-2">
<img src="<?php echo file_exists($avatarPath) ? $avatarPath : './uploads/default_avatar.png'; ?>"
     class="rounded-circle me-2" width="45" height="45">
<div>
<strong><?php echo htmlspecialchars($post['full_name']); ?></strong><br>
<small><?php echo date('d/m/Y H:i', strtotime($post['ngayDang'])); ?></small>
</div>
</div>

<p><?php echo nl2br(htmlspecialchars($post['noiDung'])); ?></p>

<?php if (!empty($post['image']) && file_exists($imgPath)): ?>
<img src="<?php echo $imgPath; ?>" class="img-fluid rounded mb-2">
<?php endif; ?>

<hr>
<h6>Bình luận</h6>

<?php while ($c = $comments->fetch_assoc()): ?>
<div class="d-flex mb-2">
<img src="./uploads/<?php echo htmlspecialchars($c['avatar']); ?>" class="rounded-circle me-2" width="35">
<div>
<strong><?php echo htmlspecialchars($c['full_name']); ?></strong>
<p class="mb-1"><?php echo htmlspecialchars($c['content']); ?></p>
<small><?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?></small>
</div>
</div>
<?php endwhile; ?>

</div>
</div>

<?php endwhile; ?>
<?php endif; ?>

</div>

<div class="col-md-3">
<div class="card">
<div class="card-body text-center">
<img src="./uploads/<?php echo htmlspecialchars($user['avatar']); ?>" class="rounded-circle mb-2" width="90">
<h5><?php echo htmlspecialchars($user['full_name']); ?></h5>
<p>@<?php echo htmlspecialchars($user['username']); ?></p>
<a href="taikhoan/dangxuat.php" class="btn btn-danger btn-sm">Đăng xuất</a>
</div>
</div>
</div>

</div>
</div>

</body>
</html>
