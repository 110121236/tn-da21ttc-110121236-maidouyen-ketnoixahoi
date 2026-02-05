<?php
session_start();
include 'ketnoi/config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng
$sqlUser = "SELECT * FROM users WHERE id = ?";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("i", $user_id);
$stmtUser->execute();
$userResult = $stmtUser->get_result();
if ($userResult->num_rows == 0) {
    die("Không tìm thấy người dùng!");
}
$user = $userResult->fetch_assoc();
$stmtUser->close();

// Lấy bài đăng
$sqlPosts = "SELECT * FROM baidang WHERE user_id = ? ORDER BY ngayDang DESC";
$stmtPosts = $conn->prepare($sqlPosts);
$stmtPosts->bind_param("i", $user_id);
$stmtPosts->execute();
$posts = $stmtPosts->get_result();
$stmtPosts->close();

// Lấy bạn bè
$sqlFriends = "
    SELECT u.full_name, u.avatar
    FROM users u
    JOIN banbe b 
      ON (u.id = b.friend_id AND b.user_id = ?) 
      OR (u.id = b.user_id AND b.friend_id = ?)
    WHERE b.tinhTrang = 'accepted'
";
$stmtFriends = $conn->prepare($sqlFriends);
$stmtFriends->bind_param("ii", $user_id, $user_id);
$stmtFriends->execute();
$friends = $stmtFriends->get_result();
$stmtFriends->close();


// Lấy video mới nhất
$sqlVideos = "SELECT * FROM video ORDER BY thoigianThem DESC LIMIT 5";
$stmtVideos = $conn->prepare($sqlVideos);
$stmtVideos->execute();
$videos = $stmtVideos->get_result();
$stmtVideos->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Trang Cá Nhân</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { background: #fff8e1; font-family: Arial, sans-serif; font-size: 18px; }
h2, h5 { font-weight: bold; color: #fbc02d; }
.container { max-width: 900px; margin: auto; }
.profile-header { background: #fdd835; border-radius: 12px; overflow: hidden; padding: 20px; }
.card { border: none; border-radius: 12px; box-shadow: 0 0 12px rgba(0,0,0,0.1); margin-bottom: 20px; }
.btn-yellow { background: #fbc02d; color: white; font-size: 18px; padding: 10px 20px; border-radius: 30px; }
.btn-yellow:hover { background: #f9a825; }
img.rounded-circle { border: 3px solid white; }
</style>
</head>
<body>
<div class="container mt-4">

    <!-- Nút quay lại -->
    <a href="trangchu.php" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>


<!-- Header -->
<div class="profile-header position-relative">
    <img src="uploads/<?php echo htmlspecialchars($user['cover_image'] ?: 'default_cover.jpg'); ?>" class="w-100" style="height:300px;object-fit:cover;">
    <a href="edit.php" class="btn btn-yellow position-absolute top-0 end-0 m-3 d-flex align-items-center shadow-sm">
        <i class="bi bi-gear-fill me-2"></i> Chỉnh sửa
    </a>
    <div class="position-absolute bottom-0 start-0 p-3 d-flex align-items-end">
        <img src="uploads/<?php echo htmlspecialchars($user['avatar'] ?: 'default_avatar.jpg'); ?>" class="rounded-circle me-3" width="120" height="120" style="object-fit:cover;">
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

<!-- Bạn bè -->
<div class="card mt-4">
    <div class="card-body">
        <h5>Bạn bè</h5>
        <div class="d-flex flex-wrap">
        <?php if ($friends->num_rows > 0): ?>
            <?php while ($friend = $friends->fetch_assoc()): ?>
                <div class="me-3 mb-3 text-center">
                    <img src="uploads/<?php echo htmlspecialchars($friend['avatar'] ?: 'default_avatar.jpg'); ?>" class="rounded-circle" width="60" height="60" style="object-fit:cover;">
                    <p class="mb-0"><?php echo htmlspecialchars($friend['full_name']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">Chưa có bạn bè nào.</p>
        <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bài đăng -->
<?php if ($posts->num_rows > 0): ?>
    <?php while ($post = $posts->fetch_assoc()): ?>
        <div class="card mb-3 position-relative">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <p class="text-muted mb-0"><?php echo date('d/m/Y H:i', strtotime($post['ngayDang'])); ?></p>
                    
                    <!-- Menu 3 chấm -->
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm border-0" type="button" id="dropdownMenuButton<?php echo $post['id']; ?>" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton<?php echo $post['id']; ?>">
                            <li><a class="dropdown-item" href="edit_post.php?id=<?php echo $post['id']; ?>">✏️ Chỉnh sửa</a></li>
                            <li>
                                <form method="post" action="delete_post.php" onsubmit="return confirm('Bạn có chắc muốn xóa bài này không?');">
                                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" class="dropdown-item text-danger">🗑️ Xóa</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <p><?php echo nl2br(htmlspecialchars($post['noiDung'])); ?></p>
                
                <?php if (!empty($post['image'])): ?>
                    <img src="uploads_baidang/<?php echo htmlspecialchars($post['image']); ?>" class="img-fluid rounded">
                <?php endif; ?>

                <div class="d-flex justify-content-around mt-3">
                    <a href="#"><i class="bi bi-heart-fill text-danger"></i> Thả tim</a>
                    <a href="#"><i class="bi bi-chat-dots-fill text-primary"></i> Bình luận</a>
                    <a href="#"><i class="bi bi-share-fill text-warning"></i> Chia sẻ</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p class="text-muted">Chưa có bài đăng nào.</p>
<?php endif; ?>



</div>
</body>
</html>
<?php $conn->close(); ?>
