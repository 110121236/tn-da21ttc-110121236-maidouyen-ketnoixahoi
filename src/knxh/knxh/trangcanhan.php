<?php
session_start();
include 'ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: taikhoan/dangnhap.php");
    exit();
}

$viewer_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Không có ID người dùng được chọn.");
}

$profile_id = intval($_GET['id']);

// Lấy thông tin người dùng
$sqlUser = "SELECT * FROM users WHERE id = ?";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("i", $profile_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();

if ($resultUser->num_rows === 0) {
    die("Không tìm thấy người dùng.");
}

$user = $resultUser->fetch_assoc();

$isRequester = false; // Khởi tạo mặc định để tránh warning

// Mặc định chưa có kết bạn
$friendStatus = null;
$isRequester = false;

$sqlFriendStatus = "SELECT user_id, friend_id, tinhTrang FROM banbe 
                    WHERE (user_id = ? AND friend_id = ?) 
                       OR (user_id = ? AND friend_id = ?)";
$stmtStatus = $conn->prepare($sqlFriendStatus);
$stmtStatus->bind_param("iiii", $viewer_id, $profile_id, $profile_id, $viewer_id);
$stmtStatus->execute();
$resultStatus = $stmtStatus->get_result();

if ($resultStatus->num_rows > 0) {
    $row = $resultStatus->fetch_assoc();
    $friendStatus = $row['tinhTrang'];

    // Xác định người gửi lời mời (chỉ khi pending)
    if ($friendStatus === 'pending' && $row['user_id'] == $viewer_id) {
        $isRequester = true;
    }
}



// Bài đăng
$sqlPosts = "SELECT * FROM baidang WHERE user_id = ? ORDER BY ngayDang DESC";
$stmtPosts = $conn->prepare($sqlPosts);
$stmtPosts->bind_param("i", $profile_id);
$stmtPosts->execute();
$posts = $stmtPosts->get_result();

// Danh sách bạn bè
$sqlFriends = "SELECT u.full_name, u.avatar FROM users u 
               JOIN banbe b ON u.id = b.friend_id 
               WHERE b.user_id = ? AND b.tinhTrang = 'accepted'";
$stmtFriends = $conn->prepare($sqlFriends);
$stmtFriends->bind_param("i", $profile_id);
$stmtFriends->execute();
$friends = $stmtFriends->get_result();

// Video (nếu có)
// $sqlVideos = "SELECT * FROM video WHERE user_id = ? ORDER BY thoigianThem DESC LIMIT 5";
// //$stmtVideos = $conn->prepare($sqlVideos);
// $stmtVideos->bind_param("i", $profile_id);
// $stmtVideos->execute();
// $videos = $stmtVideos->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang Cá Nhân Người Dùng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body { background-color: #fff8e1; font-family: Arial, sans-serif; }
    .profile-header { background-color: #fdd835; }
    .card { border: none; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
    h5 { color: #fbc02d; }
    .btn-yellow { background-color: #fbc02d; color: white; }
    .btn-yellow:hover { background-color: #f9a825; }
  </style>
</head>
<body>
<div class="container mt-4">
    <!-- Nút quay về -->
<div class="mt-3">
  <a href="trangchu.php" class="btn btn-outline-primary"><i class="bi bi-arrow-left-circle"></i> Quay về trang trước</a>
</div>

  <!-- Header -->
  <div class="profile-header position-relative">
    <img src="uploads/<?php echo htmlspecialchars(!empty($user['cover_image']) ? $user['cover_image'] : 'default_cover.jpg'); ?>" class="w-100" style="height: 300px; object-fit: cover;">
    <div class="position-absolute bottom-0 start-0 p-3 d-flex align-items-end">
      <img src="uploads/<?php echo htmlspecialchars($user['avatar']); ?>" class="rounded-circle border border-white me-3" width="120" height="120" style="object-fit: cover;">
      <div>
        <h2 class="mb-0"><?php echo htmlspecialchars($user['username']); ?></h2>
        <p class="text-muted mb-0"><?php echo htmlspecialchars($user['bio']); ?></p>
      </div>
    </div>
  </div>
  

  <!-- Giới thiệu -->
  <div class="card mt-5">
    <div class="card-body">
      <h5>Giới thiệu</h5>
      <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
      <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
      <p><strong>Ngày tham gia:</strong> <?php echo date('d/m/Y', strtotime($user['ngayTao'])); ?></p>
    </div>
  </div>


<!-- Trạng thái kết bạn -->
<div class="card mt-3">
  <div class="card-body">
    <?php if ($profile_id == $viewer_id): ?>
      <p class="text-muted">Đây là trang cá nhân của bạn.</p>

    <?php else: ?>
      <?php if ($friendStatus === 'accepted'): ?>
  <!-- Đã là bạn bè: Hiện nút Hủy kết bạn -->
  <form method="post" action="comment/friend_action.php" class="d-inline">
    <input type="hidden" name="action" value="unfriend">
    <input type="hidden" name="friend_id" value="<?php echo $profile_id; ?>">
    <button type="submit" class="btn btn-danger">❌ Hủy kết bạn</button>
  </form>

      <?php elseif ($friendStatus === 'pending'): ?>
        <?php if ($isRequester): ?>
          <!-- Nếu người dùng hiện tại là người gửi lời mời -->
          <form method="post" action="comment/friend_action.php" class="d-inline">
            <input type="hidden" name="action" value="cancel_request">
            <input type="hidden" name="friend_id" value="<?php echo $profile_id; ?>">
            <button type="submit" class="btn btn-secondary">⏳ Đã gửi lời mời (Hủy)</button>
          </form>
        <?php else: ?>
          <!-- Nếu người dùng hiện tại là người nhận lời mời -->
          <form method="post" action="comment/friend_action.php" class="d-inline">
            <input type="hidden" name="action" value="accept_request">
            <input type="hidden" name="friend_id" value="<?php echo $profile_id; ?>">
            <button type="submit" class="btn btn-success">✅ Chấp nhận lời mời</button>
          </form>
        <?php endif; ?>

      <?php else: ?>
        <!-- Chưa là bạn bè -->
        <form action="banbe/thembb.php" method="POST" class="d-inline">
          <input type="hidden" name="friend_id" value="<?php echo $profile_id; ?>">
          <button type="submit" class="btn btn-warning">➕ Thêm bạn bè</button>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>



  </div>
</div>


  <!-- Danh sách bạn bè -->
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




  <?php
    // Lấy bình luận cho từng bài viết
    $post_id = $post['id'];
    $sqlComments = "SELECT c.*, u.full_name, u.avatar 
                    FROM comments c
                    JOIN users u ON c.user_id = u.id
                    WHERE c.post_id = ?
                    ORDER BY c.created_at ASC";
    $stmtComments = $conn->prepare($sqlComments);
    $stmtComments->bind_param("i", $post_id);
    $stmtComments->execute();
    $comments = $stmtComments->get_result();
  ?>

  <div class="card mb-3">
    <div class="card-body">
      <p class="text-muted"><?php echo date('d/m/Y H:i', strtotime($post['ngayDang'])); ?></p>
      <p><?php echo nl2br(htmlspecialchars($post['noiDung'])); ?></p>

      <?php if ($post['image']): ?>
        <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" class="img-fluid rounded">
      <?php else: ?>
        <img src="uploads_baidang/default_image.jpg" class="img-fluid rounded">
      <?php endif; ?>

      <!-- Thả tim -->
      <form method="post" action="comment/like_post.php" class="d-inline me-3">
        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
        <button type="submit" class="btn btn-link text-danger p-0"><i class="bi bi-heart-fill"></i> Thả tim</button>
      </form>

      <!-- Bình luận -->
      <button class="btn btn-link text-primary p-0" type="button" data-bs-toggle="collapse" data-bs-target="#commentForm<?php echo $post['id']; ?>">
        <i class="bi bi-chat-dots-fill"></i> Bình luận
      </button>

      <!-- Form nhập bình luận -->
      <div class="collapse mt-2" id="commentForm<?php echo $post['id']; ?>">
        <form method="post" action="comment/comment_post.php">
          <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
          <textarea name="comment" class="form-control mb-2" rows="2" placeholder="Viết bình luận..."></textarea>
          <button type="submit" class="btn btn-primary btn-sm">Gửi</button>
        </form>
      </div>

      <!-- Hiển thị danh sách bình luận -->
      <div class="mt-3">
        <h6>Bình luận</h6>
        <?php while ($comment = $comments->fetch_assoc()): ?>

              <?php if ($comment['user_id'] == $_SESSION['user_id']): ?>
    <form action="comment/delete_comment.php" method="post" class="d-inline">
        <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
        <button type="submit" class="btn btn-sm btn-danger">🗑️ Xóa</button>
    </form>
  <?php endif; ?>
          <div class="d-flex mb-2">
            <img src="uploads/<?php echo htmlspecialchars($comment['avatar']); ?>" class="rounded-circle me-2" width="35" height="35" style="object-fit: cover;">
            <div>
              <strong><?php echo htmlspecialchars($comment['full_name']); ?></strong>
              <p class="mb-1"><?php echo htmlspecialchars($comment['content']); ?></p>
              <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?></small>
            </div>
          </div>
        <?php endwhile; ?>
      </div>

    </div>
  </div>
<?php endwhile; ?>




  </div>
</div>
</body>
</html>

<?php
$conn->close();
?>
