<?php
session_start();
include 'ketnoi/config.php';

if (isset($_SESSION['message'])): ?>
  <div class="alert alert-info text-center alert-dismissible fade show" role="alert">
    <?php 
      echo $_SESSION['message']; 
      unset($_SESSION['message']); // xoá sau khi hiển thị 1 lần
    ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif;

// ===== CHUẨN HOÁ AVATAR NGƯỜI DÙNG =====
$defaultAvatar = 'default_avatar.jpg';

if (empty($user['avatar']) || !file_exists(__DIR__ . '/uploads/' . $user['avatar'])) {
    $user['avatar'] = $defaultAvatar;
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$user_id = $_SESSION['user_id'];
// Lấy thông tin user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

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

$friendIds = [];

// ===== BÀI ĐĂNG CỦA CÁ NHÂN =====
$sqlMyPosts = "SELECT p.*, u.username, u.avatar, u.full_name
               FROM baidang p
               JOIN users u ON p.user_id = u.id
               WHERE p.user_id = ?
               ORDER BY p.ngayDang DESC";
$stmtMy = $conn->prepare($sqlMyPosts);
$stmtMy->bind_param("i", $user_id);
$stmtMy->execute();
$myPosts = $stmtMy->get_result();
$stmtMy->close();

// 🔥 BẮT BUỘC PHẢI CÓ
$friendIds[] = $user_id;
$friendIds = array_unique($friendIds);

// ===== BÀI ĐĂNG CỦA BẠN BÈ =====
$sqlF = "SELECT friend_id AS fid FROM banbe WHERE user_id=? AND tinhTrang='accepted'
         UNION
         SELECT user_id AS fid FROM banbe WHERE friend_id=? AND tinhTrang='accepted'";
$stmtF = $conn->prepare($sqlF);
$stmtF->bind_param("ii", $user_id, $user_id);
$stmtF->execute();
$resF = $stmtF->get_result();
$friendIds = [];
while ($r = $resF->fetch_assoc()) {
    $friendIds[] = (int)$r['fid'];
}
$stmtF->close();

$friendPosts = null;
if (!empty($friendIds)) {
    $ids = implode(',', $friendIds);
    $sqlFriendPosts = "SELECT p.*, u.username, u.avatar, u.full_name
                       FROM baidang p
                       JOIN users u ON p.user_id = u.id
                       WHERE p.user_id IN ($ids)
                       ORDER BY p.ngayDang DESC";
    $friendPosts = $conn->query($sqlFriendPosts);
}



// Xử lý tìm kiếm (nếu có)
$searchResults = null;
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $keyword = '%' . trim($_GET['search']) . '%';
    $sqlSearch = "SELECT id, username, full_name, avatar FROM users 
                  WHERE (full_name LIKE ? OR username LIKE ?) AND id != ?";
    $stmtSearch = $conn->prepare($sqlSearch);
    $stmtSearch->bind_param("ssi", $keyword, $keyword, $user['id']);
    $stmtSearch->execute();
    $searchResults = $stmtSearch->get_result();
}

// Lấy danh sách bạn bè đã accepte
$sqlF = "SELECT friend_id AS fid FROM banbe WHERE user_id=? AND tinhTrang='accepted'
         UNION
         SELECT user_id AS fid FROM banbe WHERE friend_id=? AND tinhTrang='accepted'";
$stmtF = $conn->prepare($sqlF);
$stmtF->bind_param("ii", $user['id'], $user['id']);
$stmtF->execute();
$resF = $stmtF->get_result();
while ($r = $resF->fetch_assoc()) {
    $friendIds[] = (int)$r['fid'];
}
$ids = count($friendIds) ? implode(',', $friendIds) : '0';

// Lấy thông báo
$sqlNotifications = "
    SELECT tb.*, u.full_name, u.username 
    FROM thongbao tb
    JOIN users u ON tb.from_user_id = u.id   -- cột from_user_id là người tạo thông báo
    WHERE tb.user_id = ? 
    ORDER BY tb.ngayThongbao DESC 
    LIMIT 5
";
$stmtNotifications = $conn->prepare($sqlNotifications);
$stmtNotifications->bind_param("i", $user_id);
$stmtNotifications->execute();
$notifications = $stmtNotifications->get_result();
$notificationCount = $notifications->num_rows;

// Lấy danh sách bạn bè (thumbnails) để hiển thị trong tab "Bạn Bè"
$friendsList = [];
if (count($friendIds) > 0) {
    $ids_place = implode(',', $friendIds);
    $sqlFriends = "SELECT id, username, full_name, avatar FROM users WHERE id IN ($ids_place) LIMIT 50";
    $resFriends = $conn->query($sqlFriends);
    while ($f = $resFriends->fetch_assoc()) $friendsList[] = $f;
}

//video
$thuyetgiang = $conn->query("SELECT * FROM video WHERE loai = 'thuyetgiang' ORDER BY id DESC");
$amnhac = $conn->query("SELECT * FROM video WHERE loai = 'amnhac' ORDER BY id DESC");
$haihuoc = $conn->query("SELECT * FROM video WHERE loai = 'haihuoc' ORDER BY id DESC");

// Xử lý tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
// Lấy danh sách địa điểm duy nhất từ CSDL
$diaDiemList = [];
$diaDiemQuery = "SELECT DISTINCT diadiem FROM sukien WHERE diadiem IS NOT NULL AND diadiem <> '' ORDER BY diadiem ASC";
$diaDiemResult = $conn->query($diaDiemQuery);
while ($rowDD = $diaDiemResult->fetch_assoc()) {
    $diaDiemList[] = $rowDD['diadiem'];
}

// Lấy giá trị địa điểm được chọn
$selectedDiaDiem = isset($_GET['diadiem']) ? trim($_GET['diadiem']) : '';

$currentTime = date('Y-m-d H:i:s'); // thời gian hiện tại

if ($search != '' || $selectedDiaDiem != '') {
    $sql = "SELECT *, ABS(TIMESTAMPDIFF(SECOND, thoigian, ?)) AS time_diff FROM sukien WHERE 1=1";
    $params = [];
    $types = "s";
    $params[] = &$currentTime;

    if ($search != '') {
        $sql .= " AND (tieude LIKE ? OR diadiem LIKE ?)";
        $search_param = "%$search%";
        $params[] = &$search_param;
        $params[] = &$search_param;
        $types .= "ss";
    }

    if ($selectedDiaDiem != '') {
        $sql .= " AND diadiem = ?";
        $params[] = &$selectedDiaDiem;
        $types .= "s";
    }

    // Sắp xếp theo khoảng cách thời gian gần nhất với hiện tại
    $sql .= " ORDER BY time_diff ASC";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        array_unshift($params, $types);
        call_user_func_array([$stmt, 'bind_param'], $params);
    }
    $stmt->execute();
    $resultSukien = $stmt->get_result();
} else {
    $sql = "SELECT *, ABS(TIMESTAMPDIFF(SECOND, thoigian, ?)) AS time_diff FROM sukien ORDER BY time_diff ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $currentTime);
    $stmt->execute();
    $resultSukien = $stmt->get_result();
}

// Xác định tab hiện tại
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'home'; // mặc định là 'posts'
$activeTab = isset($_GET['active_tab']) ? $_GET['active_tab'] : 'canhan';
?>


<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard | Kết nối xã hội cho người Khmer cao tuổi</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>

.sidebar {
  position: fixed;
  top: 100px; 
  height: calc(100vh - 60px); 
  overflow-y: auto;
  min-height: calc(100vh - 120px);
  padding-top: 14px;
  }

.main {
  margin-left: 450px; 
  padding: 22px;
   margin-top: 80px; 
}
  :root {
    --accent1: #A67C00;
    --accent2: #FFD54F;
    --bg: #FFFDF7;
    --text: #5D4037;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 1.3rem; /* chữ lớn hơn */
    line-height: 1.6;
  }
header.site-header {
  background: white;
  border-bottom: 1px solid #eee;
  padding: 18px 22px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);

  position: fixed;   /* cố định */
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;     /* nổi lên trên */
}
.action-btn {
  display: flex;
  align-items: center;
  gap: 4px;              /* khoảng cách icon và chữ */
  text-decoration: none; /* bỏ gạch chân */
  font-size: 16px;
}

.action-btn:hover {
  opacity: 0.8;          /* hover đẹp hơn */
}

.site-title {
  font-size: 1.6rem;
  font-weight: 700;
  color: var(--accent1);
}

  .app-container {
    padding: 24px;
  }

 
  .nav-tab {
    border-radius: 14px;
    padding: 18px; /* vùng bấm to hơn */
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 14px;
    font-weight: 700;
    font-size: 1.25rem; /* chữ to hơn */
    color: var(--text);
    cursor: pointer;
    text-decoration: none;
    background: #fff;
    border: 2px solid rgba(166,124,0,0.1);
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: background 0.3s ease, transform 0.2s ease;
  }
  .nav-tab:hover {
    transform: translateY(-2px);
  }
  .nav-tab .icon {
    font-size: 1.8rem; /* icon to hơn */
  }
  .nav-tab.active {
    background: linear-gradient(90deg,var(--accent1),var(--accent2));
    color: #fff;
    box-shadow: 0 6px 20px rgba(166,124,0,0.3);
  }

  /* Main content */
  .main {
    padding-left: 22px;
  }
  .card-post textarea.form-control {
    font-size: 1.2rem;
    min-height: 120px;
    border-radius: 14px;
    padding: 14px;
  }
  .card-post .btn {
    border-radius: 14px;
    font-weight: 700;
    font-size: 1.25rem;
    padding: 12px 18px;
  }
  .card.post-card {
  max-width: 700px;   /* hoặc 600px, tuỳ bạn muốn rộng hẹp */
  margin: 0 auto 20px auto; /* canh giữa + khoảng cách dưới */
  padding: 16px;
}

  .card { border: none; border-radius: 12px; box-shadow: 0 0 12px rgba(0,0,0,0.1); margin-bottom: 20px; }
  .post-image {
  max-width: 100%;      /* luôn vừa với khung */
  height: auto;         /* giữ tỷ lệ */
  display: block;       
  margin-top: 10px;
  border-radius: 8px;
  max-height: 400px;    /* tránh ảnh quá cao */
  object-fit: contain;
}
/* Giới hạn chiều rộng bài đăng để bằng với box bạn bè */
.post-card {
  max-width: 600px;   /* thay số 600px = đúng bằng chiều rộng box bạn bè */
  margin: 0 auto;     /* căn giữa */
}
.feed {
  position: relative;
}


  /* Notifications box */
  #notificationBox {
    width: 380px;
    z-index: 9999;
    font-size: 1.2rem;
  }
  

  /* Make avatar larger */
  .avatar-lg {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid var(--accent1);
  }

  /* Responsive: collapse sidebar into top on small screens */
  @media (max-width: 768px) {
    .sidebar { order: 2; min-height: auto; }
    .main { order: 1; padding-left: 0; }
    #notificationBox { right: 10px; left: auto; width: 95%; }
  }
  

  .profile-card {
    background: #fff;
    border-radius: 14px;
    padding: 20px 24px;
    margin-top: -45px;   /* đẩy card chồng lên ảnh bìa */
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    max-width: 900px;
}

.avatar-profile {
    width: 110px;
    height: 110px;
    object-fit: cover;
}

/* Mobile */
@media (max-width: 576px) {
    .profile-card {
        text-align: center;
        margin-top: -55px;
    }

    .profile-card .d-flex {
        flex-direction: column;
    }

    .profile-card .ms-3 {
        margin-left: 0;
        margin-top: 12px;
    }
}

</style>

</head>
<body>

<!-- Header -->
<header class="site-header">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="site-title">👴 Kết nối xã hội cho người Khmer cao tuổi</div>
    
    </div>

    <div class="d-flex align-items-center gap-3 w-100" style="max-width:720px;">
      <form method="GET" action="" class="w-100">
        <div class="input-group rounded-pill overflow-hidden shadow-sm">
          <span class="input-group-text bg-white border-0"><i class="bi bi-search text-secondary"></i></span>
          <input type="text" name="search" class="form-control border-0" placeholder="Tìm kiếm người dùng..."
                 value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
          <button class="btn btn-outline-warning rounded-pill px-4" type="submit">Tìm</button>
        </div>
      </form>

      <div class="position-relative d-inline-block">
        <button class="btn btn-link text-decoration-none fw-bold text-dark" id="toggleNotification" style="font-size:1rem;">
          Thông báo
          <?php if ($notificationCount > 0): ?>
            <span class="badge rounded-pill bg-danger ms-1"><?php echo $notificationCount; ?></span>
          <?php endif; ?>
        </button>
        <div id="notificationBox" class="card shadow position-absolute end-0 mt-2" style="display:none;">
          <div class="card-header bg-warning text-white fw-bold">Thông báo mới</div>
          <div class="card-body p-0">
            <?php if ($notificationCount == 0): ?>
              <div class="p-3 text-center text-muted">Không có thông báo mới.</div>
            <?php else: ?>
              <ul class="list-group list-group-flush">
  <?php while ($tb = $notifications->fetch_assoc()): ?>
    <li class="list-group-item">
      <strong><?php echo htmlspecialchars($tb['full_name']); ?></strong> 
      <?php echo htmlspecialchars($tb['noiDung']); ?>
      <br>
      <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($tb['ngayThongbao'])); ?></small>
    </li>
  <?php endwhile; ?>
</ul>
 
            <?php endif; ?>
          </div>
        </div>
      </div>

      <a href="canhan.php" class="d-flex align-items-center text-decoration-none text-dark">
        <img src="./uploads/<?php echo htmlspecialchars($user['avatar']); ?>" alt="avatar" class="avatar-lg">
      </a>
    </div>
  </div>
</header>



<div class="container app-container">
  <div class="row">
    <!-- Sidebar (tabs) -->
    <div class="col-md-3 sidebar">
      <a href="?tab=home" class="nav-tab <?php echo $tab==='home' ? 'active' : ''; ?>">
        <span class="icon">🏠</span> <span>Trang chủ</span>
      </a>
      <a href="?tab=posts" class="nav-tab <?php echo $tab==='posts' ? 'active' : ''; ?>">
        <span class="icon">📸</span> <span>Bài đăng</span>
      </a>
      <a href="?tab=tinnhan" class="nav-tab <?php echo $tab==='tinnhan' ? 'active' : ''; ?>">
        <span class="icon">💬</span> <span>Tin nhắn</span>
      </a>

      <a href="?tab=video" class="nav-tab <?php echo $tab==='video' ? 'active' : ''; ?>">
  <span class="icon">📺</span> <span>Video</span>
</a>

<a href="?tab=sukien" class="nav-tab <?php echo $tab==='sukien' ? 'active' : ''; ?>">
  <span class="icon">📅</span> <span>Sự kiện</span>
</a>

   
      <a href="?tab=friends" class="nav-tab <?php echo $tab==='friends' ? 'active' : ''; ?>">
        <span class="icon">👥</span> <span>Bạn bè</span>
      </a>
      <!--<a href="canhan.php" class="nav-tab">
        <span class="icon">👤</span> <span>Trang cá nhân</span>
      </a>-->
      <a href="javascript:void(0)" class="nav-tab" data-bs-toggle="modal" data-bs-target="#logoutModal">
  <span class="icon">🔒</span> <span>Đăng xuất</span>
</a>
    </div>

    <!-- Main content -->
 <div class="col-md-9 main">

       <!-- TAB: SEARCH RESULTS (nếu có) -->
     <!-- TAB: SEARCH RESULTS (nếu có) -->
<?php if (!empty($searchResults)): ?>
  <div class="card mb-4 shadow" id="search-results" style="border-radius:12px;">
    <div class="card-header d-flex justify-content-between align-items-center" style="background:#b8860b; color:white; font-weight:bold;">
      <span>Kết quả tìm kiếm cho "<?php echo htmlspecialchars($_GET['search']); ?>"</span>
      <!-- Nút X để đóng -->
      <button type="button" class="btn-close btn-close-white" aria-label="Đóng"
              onclick="document.getElementById('search-results').style.display='none';"></button>
    </div>
    <div class="card-body">
      <?php if ($searchResults->num_rows === 0): ?>
        <div class="alert alert-warning">❌ Không tìm thấy người dùng nào.</div>
      <?php else: ?>
        <?php while ($row = $searchResults->fetch_assoc()): ?>
          <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
            <div class="d-flex align-items-center">
              <img src="./uploads/<?php echo htmlspecialchars($row['avatar']); ?>" 
                   class="rounded-circle me-3" width="56" height="56" 
                   style="object-fit:cover; border:2px solid #b8860b;">
              <div>
                <strong style="font-size:18px; color:#333;"><?php echo htmlspecialchars($row['full_name']); ?></strong><br>
                <small class="text-muted fst-italic">@<?php echo htmlspecialchars($row['username']); ?></small>
              </div>
            </div>
            <div>
           
                 <!-- Nút Trang cá nhân -->
<a href="#" class="btn btn-sm btn-outline-warning me-2" 
   onclick="xemTrangCaNhan(<?php echo $row['id']; ?>)">Trang cá nhân</a>

<!-- Modal -->
<div class="modal fade" id="modalTrangCaNhan" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background:#b8860b; color:white;">
        <h5 class="modal-title">Trang cá nhân</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="noiDungTrangCaNhan">
        <div class="text-center text-muted">Đang tải...</div>
      </div>
    </div>
  </div>
</div>

<script>
function xemTrangCaNhan(userId) {
  // Hiện modal
  var modal = new bootstrap.Modal(document.getElementById('modalTrangCaNhan'));
  modal.show();

  // Gọi Ajax lấy nội dung
  fetch("trangcanhan.php?id=" + userId)
    .then(res => res.text())
    .then(html => {
      document.getElementById("noiDungTrangCaNhan").innerHTML = html;
    })
    .catch(err => {
      document.getElementById("noiDungTrangCaNhan").innerHTML = "<div class='alert alert-danger'>Lỗi tải trang cá nhân</div>";
    });
}
</script>

              <?php
                $sqlFriend = "SELECT tinhTrang FROM banbe WHERE 
                              (user_id = ? AND friend_id = ?) OR (user_id = ? AND friend_id = ?)";
                $stmtF = $conn->prepare($sqlFriend);
                $stmtF->bind_param("iiii", $user['id'], $row['id'], $row['id'], $user['id']);
                $stmtF->execute();
                $resF = $stmtF->get_result();
                if ($resF->num_rows === 0):
              ?>
                <a href="banbe/thembb.php?id=<?php echo $row['id']; ?>" 
                   class="btn btn-sm btn-success">+ Kết bạn</a>
              <?php else: 
                $status = $resF->fetch_assoc()['tinhTrang'];
                if ($status === 'pending') {
                  echo '<span class="badge bg-warning text-dark">Đã gửi lời mời</span>';
                } else {
                  echo '<span class="badge bg-success">Đã là bạn bè</span>';
                }
              endif;
              ?>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>


  <?php if ($tab === 'home'): ?>
<div class="container mt-4">

<!-- Ảnh bìa -->
<div class="profile-header position-relative">
  <img src="uploads/<?php echo htmlspecialchars($user['cover_image'] ?: 'default_cover.jpg'); ?>" 
       class="w-100"
       style="height:300px;object-fit:cover;">

  <a href="edit.php" class="btn btn-warning position-absolute top-0 end-0 m-3">
    <i class="bi bi-gear-fill"></i> Chỉnh sửa
  </a>
</div>
</br>
<!-- CARD thông tin cá nhân -->
<div class="profile-card container">
  <div class="d-flex align-items-center">
    <!-- Avatar -->
    <img src="./uploads/<?php echo htmlspecialchars($user['avatar'] ?: 'default_avatar.jpg'); ?>" 
         class="rounded-circle border border-3 border-white shadow avatar-profile">

    <!-- Tên + tiểu sử -->
    <div class="ms-3">
      <h4 class="mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h4>
      <div class="text-muted"><?php echo htmlspecialchars($user['bio']); ?></div>
    </div>
  </div>
</div>


<!-- Khoảng trống để tránh bị che bởi phần đè -->
<div style="height:40px;"></div>

  <!-- Giới thiệu -->
  <div class="row mb-4">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body">
          <h5>Giới thiệu</h5>
          <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
          <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
          <p><strong>Sống tại</strong> <?php echo htmlspecialchars($user['diachi']); ?></p>
          <p><strong>Ngày tham gia:</strong> <?php echo date('d/m/Y', strtotime($user['ngayTao'])); ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Bạn bè -->
  <div class="row mb-4">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body">
          <h5>Bạn bè</h5>
          <div class="row">
            <?php if ($friends->num_rows > 0): ?>
              <?php while ($friend = $friends->fetch_assoc()): ?>
                <div class="col-6 col-sm-4 col-md-3 text-center mb-3">
                  <img src="uploads/<?php echo htmlspecialchars($friend['avatar'] ?: 'default_avatar.jpg'); ?>" 
                       class="rounded-circle mb-2" width="60" height="60" style="object-fit:cover;">
                  <p class="mb-0"><?php echo htmlspecialchars($friend['full_name']); ?></p>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p class="text-muted">Chưa có bạn bè nào.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bài đăng -->
  <div class="row">
    <div class="col-md-12">
      <?php if ($myPosts->num_rows > 0): ?>
        <?php while ($post = $myPosts->fetch_assoc()): ?>
          <div class="card mb-4" id="post-<?php echo $post['id']; ?>">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <p class="text-muted mb-0"><?php echo date('d/m/Y H:i', strtotime($post['ngayDang'])); ?></p>
                <!-- Menu 3 chấm -->
                <div class="dropdown">
                  <button class="btn btn-light btn-sm border-0" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots"></i>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="openEditPost(<?php echo $post['id']; ?>)">✏️ Chỉnh sửa</a></li>
                    <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="openDeleteModal(<?php echo $post['id']; ?>)">🗑️ Xóa</a></li>


                  </ul>
                </div>
              </div>

              <p id="post-content-<?php echo $post['id']; ?>">
                <?php echo nl2br(htmlspecialchars($post['noiDung'])); ?>
              </p>

              <?php if (!empty($post['image'])): ?>
                <img src="uploads_baidang/<?php echo htmlspecialchars($post['image']); ?>" class="img-fluid rounded mb-3">
              <?php endif; ?>

<div class="d-flex justify-content-around border-top pt-2">

  <!-- Thả tim -->
  <a href="javascript:void(0)" 
     onclick="toggleLike(<?php echo $post['id']; ?>)" 
     id="like-btn-<?php echo $post['id']; ?>" 
     class="action-btn">
    <i class="bi bi-heart<?php echo (kiemTraDaLike($conn, $user['id'], $post['id']) ? '-fill text-danger' : ''); ?>"></i>
    <span id="like-count-<?php echo $post['id']; ?>"><?php echo demLike($conn, $post['id']); ?></span>
  </a>

  <!-- Bình luận -->
  <a href="javascript:void(0)" 
     onclick="toggleCommentBox(<?php echo $post['id']; ?>)" 
     class="action-btn">
    <i class="bi bi-chat-dots-fill text-primary"></i>
    <span id="comment-count-<?php echo $post['id']; ?>"><?php echo demComment($conn, $post['id']); ?></span>
  </a>

  <!-- Chia sẻ -->
<a href="javascript:void(0)" 
   onclick="openShareModal(<?php echo $post['id']; ?>)" 
   class="action-btn">
  <i class="bi bi-share-fill text-warning"></i> Chia sẻ
</a>

</div>



<!-- Khung bình luận (ẩn mặc định) -->
<div class="comment-box mt-2" id="comment-box-<?php echo $post['id']; ?>" style="display:none;">
  <div id="comments-<?php echo $post['id']; ?>"></div>
  <textarea class="form-control mb-2" id="comment-input-<?php echo $post['id']; ?>" placeholder="Viết bình luận..."></textarea>
  <button class="btn btn-sm btn-primary" onclick="postComment(<?php echo $post['id']; ?>)">Gửi</button>
</div>

            
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-muted">Chưa có bài đăng nào.</p>
      <?php endif; ?>
    </div>
  </div>

</div>
<?php endif; ?>


<?php
function kiemTraDaLike($conn, $userId, $postId) {
    $stmt = $conn->prepare("SELECT 1 FROM like_post WHERE user_id = ? AND post_id = ?");
    $stmt->bind_param("ii", $userId, $postId);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function demLike($conn, $postId) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM like_post WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'];
}

function demComment($conn, $postId) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM comments WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'];
}
?>



       
      <!-- TAB: POSTS (bai dang) -->
      <?php if ($tab === 'posts'): ?>
        <!-- Composer -->
        <div class="card mb-4 p-4">
      
          <form action="xuly_baidang.php" method="POST" enctype="multipart/form-data">
            <div class="d-flex gap-3 align-items-start">
              <img src="uploads/<?php echo htmlspecialchars($user['avatar']); ?>" class="avatar-lg" alt="avatar" />
              <div class="w-100">
                <textarea class="form-control mb-2" name="noiDung" placeholder="Bạn đang nghĩ gì, <?php echo htmlspecialchars($user['username']); ?>?" required></textarea>
                <div class="d-flex gap-2">
                  <input type="file" name="image" class="form-control form-control-sm" accept="image/*" />
                  <button type="submit" class="btn btn-warning flex-shrink-0">Đăng bài</button>
                </div>
              </div>
            </div>
          </form>
   
        </div>

        <!-- Feed -->
     <?php if (
    ($myPosts && $myPosts->num_rows > 0) ||
    ($friendPosts && $friendPosts->num_rows > 0)
): ?>

  <?php while ($post = $friendPosts->fetch_assoc()): ?>
    <div class="card mb-3">
  <div class="card-body">

    <!-- Header -->
    <div class="d-flex align-items-center mb-3">
      <img src="./uploads/<?php echo htmlspecialchars($post['avatar']); ?>"
           class="rounded-circle me-3" width="56" height="56">
      <div>
        <strong><?php echo htmlspecialchars($post['full_name']); ?></strong><br>
        <small class="text-muted">
          <?php echo date('d/m/Y H:i', strtotime($post['ngayDang'])); ?>
        </small>
      </div>
    </div>

    <!-- Nội dung -->
    <p><?php echo nl2br(htmlspecialchars($post['noiDung'])); ?></p>

    <!-- Ảnh -->
    <?php if (!empty($post['image'])): ?>
      <img src="/ketnoi_xh/src/uploads_baidang/<?php echo htmlspecialchars($post['image']); ?>"
           class="img-fluid rounded mb-3 post-image">
    <?php endif; ?>

    <!-- ACTION BAR -->
    <div class="d-flex justify-content-around border-top pt-2">

      <a href="javascript:void(0)"
   id="like-btn-<?php echo $post['id']; ?>"
   onclick="toggleLike(<?php echo $post['id']; ?>)"
   class="action-btn">

  <i class="bi bi-heart<?php echo (kiemTraDaLike($conn, $user['id'], $post['id']) ? '-fill text-danger' : ''); ?>"></i>

  <span id="like-count-<?php echo $post['id']; ?>">
    <?php echo demLike($conn, $post['id']); ?>
  </span>
</a>


      <a href="javascript:void(0)"
         onclick="toggleCommentBox(<?php echo $post['id']; ?>)"
         class="action-btn">
        <i class="bi bi-chat-dots-fill text-primary"></i>
        <span><?php echo demComment($conn, $post['id']); ?></span>
      </a>

      <a href="javascript:void(0)"
         onclick="openShareModal(<?php echo $post['id']; ?>)"
         class="action-btn">
        <i class="bi bi-share-fill text-warning"></i> Chia sẻ
      </a>

    </div>

    <!-- ✅ COMMENT BOX (NẰM NGOÀI FLEX) -->
    <div class="comment-box mt-3"
         id="comment-box-<?php echo $post['id']; ?>"
         style="display:none;">
      <div id="comments-<?php echo $post['id']; ?>"></div>

      <textarea class="form-control mb-2"
                id="comment-input-<?php echo $post['id']; ?>"
                placeholder="Viết bình luận..."></textarea>

      <button class="btn btn-sm btn-primary"
              onclick="postComment(<?php echo $post['id']; ?>)">
        Gửi
      </button>
    </div>

  </div>
</div>
<script>
function toggleLike(postId) {
  fetch('like_post.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'post_id=' + postId
  })
  .then(res => res.json())
  .then(data => {
    const btn = document.getElementById('like-btn-' + postId);
    const count = document.getElementById('like-count-' + postId);

    if (data.liked) {
      btn.querySelector('i').className = 'bi bi-heart-fill text-danger';
    } else {
      btn.querySelector('i').className = 'bi bi-heart';
    }

    count.innerText = data.count;
  });
}
</script>


        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-muted">Chưa có bài đăng nào.</p>
      <?php endif; ?>
    </div>
  </div>

</div>
<?php endif; ?>






      

      <!-- TAB: FRIENDS -->
      <?php if ($tab === 'friends'): ?>
        <div class="card mb-3">
          <div class="card-header">Danh sách bạn bè</div>
          <div class="card-body">
            <?php if (empty($friendsList)): ?>
              <div class="text-muted">Bạn chưa có bạn bè được kết nối.</div>
            <?php else: ?>
              <?php foreach ($friendsList as $f): ?>
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                  <div class="d-flex align-items-center">
                    <img src="./uploads/<?php echo htmlspecialchars($f['avatar']); ?>" class="rounded-circle me-2" width="48" height="48">
                    <div>
                      <strong><?php echo htmlspecialchars($f['full_name']); ?></strong><br>
                      <small class="text-muted">@<?php echo htmlspecialchars($f['username']); ?></small>
                    </div>
                  </div>
                  <div>
                    <a href="trangcanhan.php?id=<?php echo $f['id']; ?>" class="btn btn-sm btn-outline-warning">Trang cá nhân</a>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

    <!-- TAB: VIDEO -->
<?php if ($tab === 'video'): ?>
  <ul class="nav nav-tabs justify-content-center" id="videoTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="thuyetgiang-tab" data-bs-toggle="tab" data-bs-target="#thuyetgiang" type="button" role="tab">✅ Thuyết giảng</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="amnhac-tab" data-bs-toggle="tab" data-bs-target="#amnhac" type="button" role="tab">🎵 Âm nhạc</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="haihuoc-tab" data-bs-toggle="tab" data-bs-target="#haihuoc" type="button" role="tab">😂 Hài hước</button>
    </li>
</ul>
</br>

<div class="tab-content" id="videoTabsContent">

  <!-- Thuyết giảng -->
  <div class="tab-pane fade show active" id="thuyetgiang" role="tabpanel">
    <?php while ($row = $thuyetgiang->fetch_assoc()): ?>
      <?php
      $url = $row['url'];
      $videoId = '';
      if (strpos($url, 'watch?v=') !== false) {
          parse_str(parse_url($url, PHP_URL_QUERY), $params);
          $videoId = $params['v'] ?? '';
      } elseif (strpos($url, 'youtu.be/') !== false) {
          $path = parse_url($url, PHP_URL_PATH);
          $videoId = trim($path, '/');
      }
      $embedUrl = "https://www.youtube.com/embed/" . $videoId;
      ?>
      <div class="d-flex align-items-center mb-3">
        <iframe width="300" height="170" src="<?= htmlspecialchars($embedUrl) ?>" frameborder="0" allowfullscreen></iframe>
        <div class="ms-3">
          <h6 class="mb-0"><?= htmlspecialchars($row['tieude']) ?></h6>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Âm nhạc -->
  <div class="tab-pane fade" id="amnhac" role="tabpanel">
    <?php while ($row = $amnhac->fetch_assoc()): ?>
      <?php
      $url = $row['url'];
      $videoId = '';
      if (strpos($url, 'watch?v=') !== false) {
          parse_str(parse_url($url, PHP_URL_QUERY), $params);
          $videoId = $params['v'] ?? '';
      } elseif (strpos($url, 'youtu.be/') !== false) {
          $path = parse_url($url, PHP_URL_PATH);
          $videoId = trim($path, '/');
      }
      $embedUrl = "https://www.youtube.com/embed/" . $videoId;
      ?>
      <div class="d-flex align-items-center mb-3">
        <iframe width="300" height="170" src="<?= htmlspecialchars($embedUrl) ?>" frameborder="0" allowfullscreen></iframe>
        <div class="ms-3">
          <h6 class="mb-0"><?= htmlspecialchars($row['tieude']) ?></h6>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Hài hước -->
  <div class="tab-pane fade" id="haihuoc" role="tabpanel">
    <?php while ($row = $haihuoc->fetch_assoc()): ?>
      <?php
      $url = $row['url'];
      $videoId = '';
      if (strpos($url, 'watch?v=') !== false) {
          parse_str(parse_url($url, PHP_URL_QUERY), $params);
          $videoId = $params['v'] ?? '';
      } elseif (strpos($url, 'youtu.be/') !== false) {
          $path = parse_url($url, PHP_URL_PATH);
          $videoId = trim($path, '/');
      }
      $embedUrl = "https://www.youtube.com/embed/" . $videoId;
      ?>
      <div class="d-flex align-items-center mb-3">
        <iframe width="300" height="170" src="<?= htmlspecialchars($embedUrl) ?>" frameborder="0" allowfullscreen></iframe>
        <div class="ms-3">
          <h6 class="mb-0"><?= htmlspecialchars($row['tieude']) ?></h6>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

</div>

<?php endif; ?>


<?php if ($tab === 'sukien'): ?>
  <div class="card mb-3">
    <div class="card-header" style="background:#b8860b; color:white; font-size:24px;">
      🌸 Sự kiện & Lễ hội Khmer
    </div>
    <div class="card-body">

<?php
// --- Thiết lập chung (status, filter, thời gian)
$status = isset($_GET['status']) && in_array($_GET['status'], ['past','upcoming']) ? $_GET['status'] : 'upcoming';
$showAll = isset($_GET['all']);
$searchEvent = isset($_GET['search_event']) ? trim($_GET['search_event']) : '';
$currentTime = date('Y-m-d H:i:s');

// Lấy địa chỉ user (nếu cần)
$userDiachi = '';
if (isset($_SESSION['user_id'])) {
    $stmtUser = $conn->prepare("SELECT diachi FROM users WHERE id = ?");
    if ($stmtUser) {
        $stmtUser->bind_param("i", $_SESSION['user_id']);
        $stmtUser->execute();
        $resUser = $stmtUser->get_result();
        $userDiachi = $resUser ? ($resUser->fetch_assoc()['diachi'] ?? '') : '';
        $stmtUser->close();
    }
}

// province từ query
$province = isset($_GET['province']) ? trim($_GET['province']) : '';
if (!$showAll && $province === '' && !empty($userDiachi)) {
    $province = $userDiachi;
}

// helper bind param (an toàn nếu function đã tồn tại)
if (!function_exists('_bind_params_ref')) {
    function _bind_params_ref($stmt, $types, &$params_arr) {
        if ($types === '' || $types === null) return;
        $a_params = [];
        $a_params[] = $types;
        for ($i = 0; $i < count($params_arr); $i++) {
            $a_params[] = &$params_arr[$i];
        }
        call_user_func_array([$stmt, 'bind_param'], $a_params);
    }
}
?>

<?php if (isset($_GET['id'])): ?>
    <?php
    // Hiển thị CHI TIẾT nếu có id
    $id = intval($_GET['id']);
    $stmtDetail = $conn->prepare("SELECT * FROM sukien WHERE id = ?");
    $event = null;
    if ($stmtDetail) {
        $stmtDetail->bind_param("i", $id);
        $stmtDetail->execute();
        $resDetail = $stmtDetail->get_result();
        $event = $resDetail ? $resDetail->fetch_assoc() : null;
        $stmtDetail->close();
    }
    ?>

    <?php if ($event): ?>
        <div class="mb-3 text-center">
            <img src="sukien/uploads/<?= htmlspecialchars($event['hinhanh'] ?? 'default.jpg') ?>"
                 class="img-fluid rounded" style="max-height:420px; object-fit:cover;">
        </div>

        <h2 style="color:#b8860b; font-size:26px;"><?= htmlspecialchars($event['tieude']) ?></h2>
        <p style="font-size:20px; margin:6px 0;">📍 <b><?= htmlspecialchars($event['diadiem'] ?? $event['tinh'] ?? '') ?></b></p>
        <p style="font-size:20px; margin:6px 0;">⏰ <b><?= (isset($event['thoigian']) && $event['thoigian']) ? date('d/m/Y H:i', strtotime($event['thoigian'])) : 'Chưa xác định' ?></b></p>

        <?php
        // Nội dung có thể lưu ở 'noidung' hoặc 'mota'
        $detailContent = '';
        if (!empty($event['noidung'])) $detailContent = $event['noidung'];
        elseif (!empty($event['mota'])) $detailContent = $event['mota'];
        ?>
        <?php if ($detailContent !== ''): ?>
            <div style="font-size:18px; line-height:1.7; margin-top:12px; white-space:pre-line;">
                <?= nl2br(htmlspecialchars($detailContent)) ?>
            </div>
        <?php endif; ?>

        <!-- Video nếu có -->
        <?php if (!empty($event['video_url']) || !empty($event['url'])): 
            $videoLink = !empty($event['video_url']) ? $event['video_url'] : $event['url'];
        ?>
            <p style="margin-top:12px; font-size:18px;">🎥 <a href="<?= htmlspecialchars($videoLink) ?>" target="_blank">Xem video / link liên quan</a></p>
        <?php endif; ?>

        <div class="mt-4">
            <a href="?tab=sukien&status=<?= htmlspecialchars($status) ?>" class="btn btn-secondary">⬅ Quay lại danh sách</a>
        </div>

    <?php else: ?>
        <div class="alert alert-warning">❌ Không tìm thấy sự kiện.</div>
        <a href="?tab=sukien&status=<?= htmlspecialchars($status) ?>" class="btn btn-secondary">⬅ Quay lại</a>
    <?php endif; ?>

<?php else: ?>
    <!-- KHÔNG có id => hiển thị form lọc + tabs + danh sách -->

    <!-- Thanh tìm kiếm + lọc theo tỉnh -->
    <form method="GET" style="margin-bottom: 20px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <input type="hidden" name="tab" value="sukien">
        <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">

        <input type="text" name="search_event" class="form-control" placeholder="Tìm sự kiện theo tên..." 
               value="<?= htmlspecialchars($searchEvent) ?>" style="flex:1; min-width:180px;">

        <select name="province" class="form-select" style="max-width:250px;">
            <option value="">-- Chọn tỉnh --</option>
            <?php
            $provinceResult = $conn->query("SELECT DISTINCT tinh FROM sukien WHERE tinh IS NOT NULL AND tinh <> '' ORDER BY tinh ASC");
            if ($provinceResult) {
                while ($p = $provinceResult->fetch_assoc()):
                    $pTinh = $p['tinh'];
                    $selected = (strcasecmp($province, $pTinh) === 0) ? 'selected' : '';
            ?>
                    <option value="<?= htmlspecialchars($pTinh) ?>" <?= $selected ?>>
                        <?= htmlspecialchars($pTinh) ?>
                    </option>
            <?php
                endwhile;
            }
            ?>
        </select>

        <button type="submit" class="btn btn-warning">🔍 Lọc</button>

    </form>

    <?php
    // --- Build base SQL với điều kiện (search, province nếu chưa bấm all)
    $sqlBase = "SELECT * FROM sukien WHERE 1=1";
    $params = [];
    $types = "";

    if ($searchEvent !== '') {
        $sqlBase .= " AND tieude LIKE ?";
        $params[] = "%$searchEvent%";
        $types .= "s";
    }

    if (!$showAll && $province !== '') {
        $sqlBase .= " AND LOWER(TRIM(tinh)) = LOWER(TRIM(?))";
        $params[] = $province;
        $types .= "s";
    }

    // Lấy danh sách sắp tới
    $suKienSapToi = [];
    $sqlUpcoming = $sqlBase . " AND thoigian >= ? ORDER BY thoigian ASC";
    $paramsUpcoming = array_merge($params, [$currentTime]);
    $typesUpcoming = $types . "s";
    if ($stmt = $conn->prepare($sqlUpcoming)) {
        _bind_params_ref($stmt, $typesUpcoming, $paramsUpcoming);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res) $suKienSapToi = $res->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }

    // Lấy danh sách đã diễn ra
    $suKienDaDienRa = [];
    $sqlPast = $sqlBase . " AND thoigian < ? ORDER BY thoigian DESC";
    $paramsPast = array_merge($params, [$currentTime]);
    $typesPast = $types . "s";
    if ($stmt = $conn->prepare($sqlPast)) {
        _bind_params_ref($stmt, $typesPast, $paramsPast);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res) $suKienDaDienRa = $res->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }

    // Links giữ trạng thái tìm kiếm
    $linkAllUpcoming = "?tab=sukien&status=upcoming&all=1";
    $linkAllPast = "?tab=sukien&status=past&all=1";
    if ($searchEvent !== '') {
        $linkAllUpcoming .= "&search_event=" . urlencode($searchEvent);
        $linkAllPast .= "&search_event=" . urlencode($searchEvent);
    }
    ?>

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="eventTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link <?= $status === 'upcoming' ? 'active' : '' ?>" id="saptoi-tab" data-bs-toggle="tab" data-bs-target="#saptoi" type="button" role="tab" aria-controls="saptoi" aria-selected="<?= $status === 'upcoming' ? 'true' : 'false' ?>">
          ⏳ Sắp diễn ra (<?= count($suKienSapToi) ?>)
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link <?= $status === 'past' ? 'active' : '' ?>" id="dadienra-tab" data-bs-toggle="tab" data-bs-target="#dadienra" type="button" role="tab" aria-controls="dadienra" aria-selected="<?= $status === 'past' ? 'true' : 'false' ?>">
          ✅ Đã diễn ra (<?= count($suKienDaDienRa) ?>)
        </button>
      </li>
    </ul>

    <div class="tab-content mt-3" id="eventTabsContent">
      <!-- Sự kiện sắp tới -->
      <div class="tab-pane fade <?= $status === 'upcoming' ? 'show active' : '' ?>" id="saptoi" role="tabpanel">
        <?php if (count($suKienSapToi) > 0): ?>
          <?php foreach ($suKienSapToi as $row): ?>
            <div class="d-flex align-items-start justify-content-between mb-3 border-bottom pb-2">
              <div class="d-flex align-items-start">
                <img src="sukien/uploads/<?= htmlspecialchars($row['hinhanh'] ?? 'default.jpg') ?>" 
                     class="rounded me-3" width="200" height="140" style="object-fit:cover; border-radius:10px;">
                <div>
                  <h2 style="margin:0; font-size:22px; color:#b8860b;">
                    <?= htmlspecialchars($row['tieude']) ?>
                  </h2>
                  <p style="margin:4px 0; font-size:18px;">📍 <?= htmlspecialchars($row['diadiem']) ?></p>
                  <p style="margin:6px 0;">
                    <span style="background:#ffd966; color:#b22222; font-size:22px; font-weight:bold; padding:5px 10px; border-radius:8px;">
                      ⏰ <?= date('d/m/Y H:i', strtotime($row['thoigian'])) ?>
                    </span>
                  </p>
                </div>
              </div>
              <div>
                <!-- link xem chi tiết trên cùng file -->
                <a href="?tab=sukien&status=<?= $status ?>&id=<?= $row['id'] ?>" 
                   class="btn btn-sm btn-outline-warning" style="font-size:16px;">
                   Xem chi tiết
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="text-muted">❌ Không có sự kiện sắp diễn ra.</div>
        <?php endif; ?>

        <div class="mt-3 text-center">
          <a href="<?= $linkAllUpcoming ?>" class="btn btn-secondary">📋 Hiển thị tất cả sự kiện</a>
        </div>
      </div>

      <!-- Sự kiện đã diễn ra -->
      <!-- Sự kiện đã diễn ra -->
<div class="tab-pane fade <?= $status === 'past' ? 'show active' : '' ?>" id="dadienra" role="tabpanel">
  <?php if (count($suKienDaDienRa) > 0): ?>
    <?php foreach ($suKienDaDienRa as $row): ?>
      <div class="d-flex align-items-start mb-3 border-bottom pb-2">
        <!-- Ảnh sự kiện -->
        <img src="sukien/uploads/<?= htmlspecialchars($row['hinhanh'] ?? 'default.jpg') ?>" 
             class="rounded me-3" width="200" height="140" 
             style="object-fit:cover; border-radius:10px;">

        <!-- Thông tin sự kiện -->
        <div>
          <h2 style="margin:0; font-size:22px; color:#b8860b;">
            <?= htmlspecialchars($row['tieude']) ?>
          </h2>
          <p style="margin:4px 0; font-size:18px;">📍 <?= htmlspecialchars($row['diadiem']) ?></p>
          <p style="margin:4px 0; font-size:20px; font-weight:bold; color:#d35400;">
            ⏰ <?= date('d/m/Y H:i', strtotime($row['thoigian'])) ?>
          </p>

          <!-- Nút Xem chi tiết -->
          <a href="?tab=sukien&status=<?= $status ?>&id=<?= $row['id'] ?>" 
             class="btn btn-sm btn-outline-warning mt-2" style="font-size:16px;">
             Xem chi tiết
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="text-muted">❌ Chưa có sự kiện nào đã diễn ra.</div>
  <?php endif; ?>



        <div class="mt-3 text-center">
          <a href="<?= $linkAllPast ?>" class="btn btn-secondary">📋 Hiển thị tất cả sự kiện</a>
        </div>
      </div>
    </div>

<?php endif; // end isset id ?> 

    </div>
  </div>
<?php endif; // end $tab === 'sukien' ?>









<!-- TAB: TIN NHẮN -->
 
<?php if ($tab === 'tinnhan'): ?>
  <ul class="nav nav-tabs justify-content-center" id="msgTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link <?= $activeTab=='canhan' ? 'active' : '' ?>" 
            id="canhan-tab" data-bs-toggle="tab" data-bs-target="#canhan" type="button">💬 Cá nhân</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link <?= $activeTab=='nhom' ? 'active' : '' ?>" 
            id="nhom-tab" data-bs-toggle="tab" data-bs-target="#nhom" type="button">👥 Nhóm</button>
  </li>
</ul>

  <br>

  <div class="tab-content" id="msgTabsContent">

    <!-- Tin nhắn cá nhân -->
    <div class="tab-pane fade <?= $activeTab=='canhan' ? 'show active' : '' ?>" id="canhan">

      <!-- Thanh tìm kiếm bạn bè -->
      <form method="get" style="margin-bottom:15px; display:flex; gap:10px;">
        <input type="hidden" name="tab" value="tinnhan">
        <input type="text" name="search_friend" class="form-control" placeholder="🔍 Tìm bạn bè..." 
               value="<?= isset($_GET['search_friend']) ? htmlspecialchars($_GET['search_friend']) : '' ?>">
        <button type="submit" class="btn btn-warning">Tìm</button>
      </form>


      
      <?php
      // Lấy danh sách bạn bè (luôn khởi tạo $friendsResult để tránh undefined variable)
      $stmtChatList = $conn->prepare("
    SELECT 
        u.id,
        u.full_name,
        u.avatar,
        MAX(t.ngayGui) AS last_time
    FROM tinnhan t
    JOIN users u 
      ON (u.id = t.ngGui_id AND t.ngNhan_id = ?)
      OR (u.id = t.ngNhan_id AND t.ngGui_id = ?)
    GROUP BY u.id, u.full_name, u.avatar
    ORDER BY last_time DESC
");
$stmtChatList->bind_param("ii", $user_id, $user_id);
$stmtChatList->execute();
$chatList = $stmtChatList->get_result();


      $searchFriend = isset($_GET['search_friend']) ? trim($_GET['search_friend']) : '';
      ?>

      <?php
      // Nếu user bấm Chat với 1 friend -> hiện khung chat thay cho danh sách
      if (isset($_GET['friend_id'])):
        $friend_id = intval($_GET['friend_id']);

        // Lấy thông tin bạn
        $stmtU = $conn->prepare("SELECT full_name, avatar FROM users WHERE id = ?");
        $stmtU->bind_param("i", $friend_id);
        $stmtU->execute();
        $friendInfo = $stmtU->get_result()->fetch_assoc();

        // Lấy lịch sử chat
        $stmtMsgs = $conn->prepare("SELECT * FROM tinnhan 
            WHERE (ngGui_id = ? AND ngNhan_id = ?) OR (ngGui_id = ? AND ngNhan_id = ?)
            ORDER BY ngayGui ASC");
        $stmtMsgs->bind_param("iiii", $user_id, $friend_id, $friend_id, $user_id);
        $stmtMsgs->execute();
        $messages = $stmtMsgs->get_result();
        ?>
        <div class="card">
          <div class="card-header d-flex align-items-center">
            <img src="uploads/<?php echo htmlspecialchars($friendInfo['avatar'] ?: 'default-avatar.jpg'); ?>"
                 class="rounded-circle me-2" width="48" height="48" style="object-fit:cover;">
            <strong><?php echo htmlspecialchars($friendInfo['full_name']); ?></strong>
            <a href="?tab=tinnhan" class="btn btn-sm btn-outline-secondary ms-auto">⬅ Quay lại</a>
          </div>
          <div class="card-body" style="height:320px; overflow-y:auto; background:#fff;">
            <?php if ($messages && $messages->num_rows > 0): ?>
              <?php while ($msg = $messages->fetch_assoc()): ?>
                <div class="mb-3 <?= $msg['ngGui_id']==$user_id ? 'text-end' : 'text-start' ?>">
                  <div class="d-inline-block p-2 rounded <?= $msg['ngGui_id']==$user_id ? 'bg-warning' : 'bg-light' ?>">
                    <?= nl2br(htmlspecialchars($msg['noiDung'])) ?>
                  </div>
                  <div><small class="text-muted"><?= date('d/m/Y H:i', strtotime($msg['ngayGui'])) ?></small></div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div class="text-muted">Chưa có tin nhắn. Bắt đầu nói lời chào nào!</div>
            <?php endif; ?>
          </div>
          <div class="card-footer">
            <form method="post" action="tinnhan/guitn.php" class="d-flex" autocomplete="off">
              <input type="hidden" name="friend_id" value="<?= $friend_id ?>">
              <input type="text" name="message" class="form-control me-2" placeholder="Nhập tin nhắn..." required>
              <button type="submit" class="btn btn-warning">Gửi</button>
            </form>
          </div>
        </div>

      <?php else: // Hiện danh sách cuộc trò chuyện ?>
  <?php if ($chatList->num_rows > 0): ?>
    <?php while ($f = $chatList->fetch_assoc()): ?>
      <div class="d-flex align-items-center mb-3 p-2 border rounded">
        <img src="uploads/<?= htmlspecialchars($f['avatar'] ?: 'default-avatar.jpg') ?>"
             width="50" height="50" class="rounded-circle">
        <div class="ms-3 flex-grow-1">
          <strong><?= htmlspecialchars($f['full_name']) ?></strong>
        </div>
        <a href="?tab=tinnhan&friend_id=<?= $f['id'] ?>"
           class="btn btn-sm btn-outline-warning">Chat</a>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-muted text-center">
      💬 Chưa có cuộc trò chuyện nào
    </p>
  <?php endif; ?>
<?php endif; ?>

    </div>

    <!-- Tin nhắn nhóm -->
    <div class="tab-pane fade <?= $activeTab=='nhom' ? 'show active' : '' ?>" id="nhom">

      <!-- Thanh tìm kiếm nhóm -->
      <form method="get" style="margin-bottom:15px; display:flex; gap:10px;">
        <input type="hidden" name="tab" value="tinnhan">
        <input type="hidden" name="active_tab" value="nhom">
        <input type="text" name="search_group" class="form-control" placeholder="🔍 Tìm nhóm..."
               value="<?= isset($_GET['search_group']) ? htmlspecialchars($_GET['search_group']) : '' ?>">
        <button type="submit" class="btn btn-warning">Tìm</button>
         <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#taoNhomModal">
  ➕ Tạo nhóm
</button>

      </form>

<!-- 🟢 Modal tạo nhóm -->
<div class="modal fade" id="taoNhomModal" tabindex="-1" aria-labelledby="taoNhomLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="taoNhomLabel">➕ Tạo nhóm mới</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>

      <div class="modal-body">
        <form action="tinnhan/xuly_taonhom.php" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Tên nhóm:</label>
            <input type="text" name="ten_nhom" class="form-control" placeholder="Nhập tên nhóm..." required>
          </div>

          <div class="mb-3">
            <label class="form-label">Ảnh đại diện nhóm:</label>
            <input type="file" name="anh_nhom" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Thêm thành viên:</label>
            <input type="text" id="timThanhVien" class="form-control mb-2" placeholder="Nhập tên thành viên để tìm...">
            
            <div id="ketquaThanhVien" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 8px;">
              <!-- Danh sách gợi ý thành viên sẽ hiển thị ở đây -->
            </div>

            <!-- Thành viên đã chọn -->
            <div id="thanhVienDuocChon" class="mt-2"></div>
            <input type="hidden" name="thanhvien_ids" id="thanhvien_ids">
          </div>

          <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Hủy</button>
            <button type="submit" class="btn btn-success">Tạo nhóm</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>



      
      <?php
if (isset($_GET['action']) && $_GET['action'] == 'edit_group'):
  $gid = intval($_GET['id']);
  $stmt = $conn->prepare("SELECT * FROM nhom WHERE id = ?");
  $stmt->bind_param("i", $gid);
  $stmt->execute();
  $group = $stmt->get_result()->fetch_assoc();

  // Kiểm tra quyền
  if ($group['ngTao'] != $user_id) {
    echo "<div class='alert alert-danger'>❌ Bạn không có quyền chỉnh sửa nhóm này.</div>";
  } else {
?>
  <div class="card mb-4">
    <div class="card-header bg-secondary text-white">
      <strong>⚙ Chỉnh sửa nhóm</strong>
    </div>
    <div class="card-body">
      <form method="post" action="tinnhan/xuly_editnhom.php" enctype="multipart/form-data">
        <input type="hidden" name="group_id" value="<?= $group['id'] ?>">
        <div class="mb-3">
          <label>Tên nhóm</label>
          <input type="text" name="group_name" class="form-control" value="<?= htmlspecialchars($group['name']) ?>" required>
        </div>
        <div class="mb-3">
          <label>Đổi ảnh đại diện nhóm</label><br>
          <img src="./uploads/<?= !empty($group['avatar']) ? htmlspecialchars($group['avatar']) : 'default_group.png' ?>" 
     width="80" class="rounded mb-2" alt="Ảnh nhóm">


          <input type="file" name="group_avatar" class="form-control">
        </div>
        
        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        
<button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#viewMembersModal">
  👥 Xem thành viên
</button>

<button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
  🗑 Xóa nhóm
</button>


        <a href="?tab=tinnhan&active_tab=nhom" class="btn btn-secondary">⬅ Quay lại</a>
      </form>
    </div>
  </div>
<?php
  }
endif;
?>


      <?php
      // Lấy danh sách nhóm (luôn khởi tạo $groupsResult)
      $stmtGroups = $conn->prepare("
          SELECT g.id, g.name, g.avatar
          FROM nhom g 
          JOIN group_members gm ON g.id = gm.group_id 
          WHERE gm.user_id = ?
      ");
      $stmtGroups->bind_param('i', $user_id);
      $stmtGroups->execute();
      $groupsResult = $stmtGroups->get_result();

      $searchGroup = isset($_GET['search_group']) ? trim($_GET['search_group']) : '';
      ?>

      <?php
      // Nếu bấm Chat nhóm -> hiện khung chat nhóm
      if (isset($_GET['group_id'])):
        $group_id = intval($_GET['group_id']);

        // Lấy tên nhóm
        $stmtG = $conn->prepare("SELECT name, avatar FROM nhom WHERE id = ?");

        $stmtG->bind_param("i", $group_id);
        $stmtG->execute();
        $groupData = $stmtG->get_result()->fetch_assoc();

        // Lấy tin nhắn nhóm
        $stmtMsg = $conn->prepare("
    SELECT m.sender_id, u.full_name, m.message, m.sent_at
    FROM group_messages m
    JOIN users u ON u.id = m.sender_id
    WHERE m.group_id = ?
    ORDER BY m.sent_at ASC
");
$stmtMsg->bind_param("i", $group_id);
$stmtMsg->execute();
$messages = $stmtMsg->get_result();
        ?>

        <div class="card">
          <div class="card-header d-flex align-items-center">
          <img src="uploads/<?= !empty($groupData['avatar']) ? htmlspecialchars($groupData['avatar']) : 'default_group.png' ?>"
     width="60" height="60" class="rounded-circle border" alt="Ảnh nhóm">
            <strong><?= htmlspecialchars($groupData['name'] ?: 'Nhóm') ?></strong>
            <a href="?tab=tinnhan" class="btn btn-sm btn-outline-secondary ms-auto">⬅ Quay lại</a>
          </div>
          <div class="card-body" style="height:320px; overflow-y:auto; background:#fff;">
            <?php if ($messages->num_rows > 0): ?>
  <?php while ($msg = $messages->fetch_assoc()): ?>
    <div class="mb-2 <?= $msg['sender_id']==$user_id ? 'text-end text-primary' : 'text-start text-dark' ?>">
      <div class="p-2 rounded <?= $msg['sender_id']==$user_id ? 'bg-warning' : 'bg-light' ?>">
        <strong><?= htmlspecialchars($msg['full_name']) ?>:</strong> 
        <?= htmlspecialchars($msg['message']) ?>
      </div>
      <small><?= $msg['sent_at'] ?></small>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p class="text-muted">Chưa có tin nhắn nào trong nhóm.</p>
<?php endif; ?>

       <div class="card-footer">
  <form id="sendGroupMessageForm" class="d-flex" autocomplete="off">
    <input type="hidden" name="group_id" value="<?= $group_id ?>">
    <input type="text" name="message" id="groupMessageInput"
           class="form-control me-2"
           placeholder="Nhập tin nhắn nhóm..." required>
    <button type="submit" class="btn btn-warning">Gửi</button>
  </form>
</div>


      <?php else: // Hiện danh sách nhóm (mặc định) ?>
        <?php if ($groupsResult && $groupsResult->num_rows > 0): ?>
          <?php while ($g = $groupsResult->fetch_assoc()): ?>
            <?php if ($searchGroup == '' || stripos($g['name'], $searchGroup) !== false): ?>
              <div class="d-flex align-items-center mb-3 p-2 border rounded">
             <img src="./uploads/<?= !empty($g['avatar']) ? htmlspecialchars($g['avatar']) : 'default_group.png' ?>" 
     width="80" height="80" class="rounded-circle border" alt="Ảnh nhóm">



                <div class="ms-3 flex-grow-1">
                  <h6 class="mb-0"><?= htmlspecialchars($g['name']) ?></h6>
                </div>
                <a href="?tab=tinnhan&active_tab=nhom&action=edit_group&id=<?= $g['id'] ?>" 
   class="btn btn-sm btn-outline-secondary">⚙ Chỉnh sửa</a>
<a href="?tab=tinnhan&active_tab=nhom&group_id=<?= $g['id'] ?>" 
   class="btn btn-sm btn-outline-warning">💬 Chat nhóm</a>

              </div>
            <?php endif; ?>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-muted">❌ Bạn chưa tham gia nhóm nào.</p>
        <?php endif; ?>
      <?php endif; ?>

    </div>

  </div>
<?php endif; ?>

    </div>
  </div>
</div>

<!-- Modal Đăng xuất -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Xác nhận đăng xuất</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        Bạn có chắc muốn đăng xuất không?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <a href="taikhoan/dangxuat.php" class="btn btn-danger">Đăng xuất</a>
      </div>
    </div>
  </div>
</div>

        <!--XÓA BÀI ĐĂG-->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Xác nhận xóa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        Bạn có chắc chắn muốn xóa bài đăng này không?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <form method="POST" action="xoa_baidang.php" id="deleteForm">
          <input type="hidden" name="id" id="deletePostId">
          <button type="submit" class="btn btn-danger">Xóa</button>
        </form>
      </div>
    </div>
  </div>
</div>



<!-- Modal Chỉnh sửa bài đăng -->
<div class="modal fade" id="editPostModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editPostForm">
        <div class="modal-header">
          <h5 class="modal-title">✏️ Chỉnh sửa bài đăng</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="post_id" id="edit_post_id">
          <textarea name="noiDung" id="edit_noiDung" class="form-control" rows="5" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
  // Toggle notification box
  document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.getElementById("toggleNotification");
    const notificationBox = document.getElementById("notificationBox");

    if (toggleBtn) {
      toggleBtn.addEventListener("click", function (event) {
        event.stopPropagation();
        notificationBox.style.display = (notificationBox.style.display === "block") ? "none" : "block";
      });
    }
    document.addEventListener("click", function (event) {
      if (notificationBox && !notificationBox.contains(event.target) && event.target !== toggleBtn) {
        notificationBox.style.display = "none";
      }
    });
  });

document.getElementById('editPostForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('update_post.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(result => {
    if (result.success) {
      location.reload(); // hoặc cập nhật nội dung ngay
    } else {
      alert('Không thể cập nhật bài đăng');
    }
  });
});



document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("editPostForm");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    //chỉnh sửa bài đăng
document.getElementById("editPostForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch("update_post.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text()) // DEBUG
  .then(text => {
    console.log("SERVER RESPONSE:", text);

    let data;
    try {
      data = JSON.parse(text);
    } catch {
      alert("PHP trả về lỗi, xem console");
      return;
    }

    if (data.success) {
      document.getElementById("post-content-" + data.post_id).innerText = data.noiDung;
      bootstrap.Modal.getInstance(document.getElementById("editPostModal")).hide();
    } else {
      alert(data.message || "Không thể lưu bài");
    }
  });
});
  });
});


function openEditPost(postId) {
  const contentEl = document.getElementById("post-content-" + postId);

  if (!contentEl) {
    alert("Không tìm thấy nội dung bài đăng");
    return;
  }

  document.getElementById("edit_post_id").value = postId;
  document.getElementById("edit_noiDung").value = contentEl.innerText.trim();

  const modalEl = document.getElementById("editPostModal");
  const modal = new bootstrap.Modal(modalEl);
  modal.show();
}







// Submit form chỉnh sửa
document.getElementById("editPostForm").addEventListener("submit", function(e){
    e.preventDefault();
    let formData = new FormData(this);

    fetch("ajax_edit_post.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            document.querySelector("#post-content-" + data.post_id).innerText = data.noiDung;
            bootstrap.Modal.getInstance(document.getElementById('editPostModal')).hide();
        } else {
            alert("Lỗi: " + data.message);
        }
    });
});

// Xóa bài đăng


  function openDeleteModal(postId) {
    document.getElementById('deletePostId').value = postId; // gán id vào input hidden
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
  }




function toggleLike(postId) {
  fetch("like_comment.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "action=like&post_id=" + postId
  })
  .then(res => res.json())
  .then(data => {
    document.getElementById("like-count-" + postId).innerText = data.likes;
    let btn = document.querySelector("#like-btn-" + postId + " i");
    btn.classList.toggle("bi-heart");
    btn.classList.toggle("bi-heart-fill");
    btn.classList.toggle("text-danger");
  });
}

function toggleCommentBox(postId) {
  let box = document.getElementById("comment-box-" + postId);
  if (box.style.display === "none") {
    box.style.display = "block";
    loadComments(postId);
  } else {
    box.style.display = "none";
  }
}

function loadComments(postId) {
  fetch("like_comment.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "action=comment&post_id=" + postId
  })
  .then(res => res.json())
  .then(data => {
    let html = "";
    data.forEach(c => {
      html += `<div class="d-flex align-items-start mb-2">
                 <img src="uploads/${c.avatar}" class="rounded-circle me-2" width="32" height="32">
                 <div>
                   <strong>${c.full_name}</strong><br>
                   <small>${c.content}</small><br>
                   <small class="text-muted">${c.created_at}</small>
                 </div>
               </div>`;
    });
    document.getElementById("comments-" + postId).innerHTML = html;
    document.getElementById("comment-count-" + postId).innerText = data.length;
  });
}

function postComment(postId) {
  let input = document.getElementById("comment-input-" + postId);
  let content = input.value.trim();
  if (content === "") return;

  fetch("like_comment.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "action=comment&post_id=" + postId + "&content=" + encodeURIComponent(content)
  })
  .then(res => res.json())
  .then(data => {
    input.value = "";
    let html = "";
    data.forEach(c => {
      html += `<div class="d-flex align-items-start mb-2">
                 <img src="uploads/${c.avatar}" class="rounded-circle me-2" width="32" height="32">
                 <div>
                   <strong>${c.full_name}</strong><br>
                   <small>${c.content}</small><br>
                   <small class="text-muted">${c.created_at}</small>
                 </div>
               </div>`;
    });
    document.getElementById("comments-" + postId).innerHTML = html;
    document.getElementById("comment-count-" + postId).innerText = data.length;
  });
}

function openShareModal(postId) {
  document.getElementById("share-post-id").value = postId;
  var modal = new bootstrap.Modal(document.getElementById("shareModal"));
  modal.show();
}

function sharePost() {
  let postId = document.getElementById("share-post-id").value;
  let friendId = document.getElementById("share-friend-id").value;
  let groupId = document.getElementById("share-group-id").value;

  if (!friendId && !groupId) {
    alert("Vui lòng chọn bạn bè hoặc nhóm để chia sẻ!");
    return;
  }

  fetch("xuly_chiase.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "post_id=" + postId + "&friend_id=" + friendId + "&group_id=" + groupId
  })
  .then(res => res.text())
  .then(data => {
    alert(data);
    bootstrap.Modal.getInstance(document.getElementById("shareModal")).hide();
  });
}


document.addEventListener("DOMContentLoaded", function() {
  const input = document.getElementById("timThanhVien");
  const ketqua = document.getElementById("ketquaThanhVien");
  const thanhvienDuocChon = document.getElementById("thanhVienDuocChon");
  const hiddenInput = document.getElementById("thanhvien_ids");
  let thanhvienIds = [];

  input.addEventListener("keyup", function() {
    const keyword = this.value.trim();
    if (keyword.length < 1) {
      ketqua.innerHTML = "";
      return;
    }

    fetch("tinnhan/timtv_taonhom.php?keyword=" + encodeURIComponent(keyword))
      .then(res => res.text())
      .then(html => {
        ketqua.innerHTML = html;

        document.querySelectorAll(".chon-tv").forEach(btn => {
          btn.addEventListener("click", function() {
            const id = this.dataset.id;
            const ten = this.dataset.ten;

            if (!thanhvienIds.includes(id)) {
              thanhvienIds.push(id);
              hiddenInput.value = thanhvienIds.join(",");
              const badge = document.createElement("span");
              badge.className = "badge bg-primary me-1 mb-1";
              badge.textContent = ten + " ✕";
              badge.style.cursor = "pointer";
              badge.onclick = () => {
                thanhvienIds = thanhvienIds.filter(x => x !== id);
                hiddenInput.value = thanhvienIds.join(",");
                badge.remove();
              };
              thanhvienDuocChon.appendChild(badge);
            }
          });
        });
      });
  });
});

document.getElementById('sendGroupMessageForm').addEventListener('submit', function(e) {
    e.preventDefault(); // ❌ không cho load trang

    const formData = new FormData(this);

    fetch('tinnhan/nhom/guinhom.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById('groupMessageInput').value = '';
        loadGroupMessages(); // load lại tin nhắn
    })
    .catch(err => console.error(err));
});

function loadGroupMessages() {
    fetch('tinnhan/nhom/load_tinnhan.php?group_id=<?= $group_id ?>')
    .then(res => res.text())
    .then(html => {
        document.getElementById('chatBody').innerHTML = html;
        document.getElementById('chatBody').scrollTop =
            document.getElementById('chatBody').scrollHeight;
    });
}

// load mỗi 2 giây
setInterval(loadGroupMessages, 2000);

// load lần đầu
loadGroupMessages();



</script>

<!-- Modal xác nhận xóa nhóm -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Xác nhận xóa nhóm</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        Bạn có chắc chắn muốn xóa nhóm <strong><?= htmlspecialchars($group['name']) ?></strong> không?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <a href="tinnhan/xuly_xoanhom.php?id=<?= $group['id'] ?>" class="btn btn-danger">Xóa nhóm</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal xem thành viên -->
<div class="modal fade" id="viewMembersModal" tabindex="-1" aria-labelledby="viewMembersModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="viewMembersModalLabel">👥 Danh sách thành viên nhóm</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <?php
          $group_id = $group['id'];
          $sql_members = "SELECT users.full_name, users.username 
                          FROM group_members 
                          JOIN users ON group_members.user_id = users.id 
                          WHERE group_members.group_id = ?";
          $stmt_members = $conn->prepare($sql_members);
          $stmt_members->bind_param("i", $group_id);
          $stmt_members->execute();
          $result_members = $stmt_members->get_result();

          if ($result_members->num_rows > 0) {
            echo "<ul class='list-group'>";
            while ($member = $result_members->fetch_assoc()) {
              echo "<li class='list-group-item'>
                      <strong>{$member['full_name']}</strong> 
                      <small class='text-muted'>(@{$member['username']})</small>
                    </li>";
            }
            echo "</ul>";
          } else {
            echo "<p>Nhóm hiện chưa có thành viên nào.</p>";
          }
        ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>



<!-- Modal chia sẻ -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="shareModalLabel">Chia sẻ bài viết</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="share-post-id">

        <div class="mb-3">
          <label for="share-friend-id" class="form-label">Chọn bạn bè:</label>
          <select class="form-select" id="share-friend-id">
  <option value="">-- Chọn bạn bè --</option>
  <?php
  $user_id = $_SESSION['user_id'];

  // Lấy danh sách bạn bè đã đồng ý
  $sql = "
  SELECT u.id, u.full_name, u.avatar 
FROM users u 
JOIN banbe b ON (b.friend_id = u.id OR b.user_id = u.id) 
WHERE (b.user_id = ? OR b.friend_id = ?) 
  AND b.status = 1
  AND u.id != ?;

  ";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ii", $user_id, $user_id);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
      echo '<option value="'.$row['id'].'">'.$row['full_name'].'</option>';
  }
  ?>
</select>

        </div>

        <div class="mb-3">
          <label for="share-group-id" class="form-label">Hoặc chia sẻ vào nhóm:</label>
          <select class="form-select" id="share-group-id">
  <option value="">-- Chọn nhóm --</option>
  <?php
  $sql = "
 SELECT n.id, n.name 
FROM nhom n
JOIN group_members gm ON n.id = gm.group_id
WHERE gm.user_id = ?;

  ";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
      echo '<option value="'.$row['id'].'">'.$row['ten_nhom'].'</option>';
  }
  ?>
</select>

        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary" onclick="sharePost()">Chia sẻ</button>
      </div>
    </div>
  </div>
</div>



</body>
</html>




