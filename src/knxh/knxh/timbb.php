<?php
session_start();
include 'ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit();
}

$user_id = $_SESSION['user_id'];
$query = trim($_GET['q'] ?? '');

$results = [];

if ($query !== '') {
    // Tìm user có username hoặc full_name chứa từ khóa (trừ chính user đang đăng nhập)
    $sql = "SELECT id, username, full_name, avatar FROM users 
            WHERE (username LIKE ? OR full_name LIKE ?) AND id != ? LIMIT 20";
    $stmt = $conn->prepare($sql);
    $like_query = "%$query%";
    $stmt->bind_param('ssi', $like_query, $like_query, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Kết quả tìm kiếm bạn bè</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
  <h3>Kết quả tìm kiếm: "<?php echo htmlspecialchars($query); ?>"</h3>
  <?php if (count($results) === 0): ?>
    <p>Không tìm thấy bạn bè phù hợp.</p>
  <?php else: ?>
    <ul class="list-group">
      <?php foreach ($results as $user): ?>
        <li class="list-group-item d-flex align-items-center">
          <img src="./uploads/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" width="40" height="40" class="rounded-circle me-3" />
          <div>
            <strong><?php echo htmlspecialchars($user['full_name']); ?></strong> <br />
            <small>@<?php echo htmlspecialchars($user['username']); ?></small>
          </div>
          <a href="banbe/thembb.php?friend_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary ms-auto">Kết bạn</a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <a href="trangchu.php" class="btn btn-secondary mt-3">Quay lại</a>
</div>
</body>
</html>
