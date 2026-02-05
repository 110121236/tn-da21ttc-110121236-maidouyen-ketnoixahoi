<?php
session_start();
include 'ketnoi/config.php';


// ======= CHỌN MODULE =======
$module = isset($_GET['m']) ? $_GET['m'] : 'users';

// ======= XÓA =======
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($module == 'users') {
        $conn->query("DELETE FROM users WHERE id = $id");
    } elseif ($module == 'videos') {
        $conn->query("DELETE FROM video WHERE id = $id");
    } elseif ($module == 'events') {
        $conn->query("DELETE FROM sukien WHERE id = $id");
    } elseif ($module == 'posts') {
        $conn->query("DELETE FROM baidang WHERE id = $id");
    }
    header("Location: admin.php?m=$module");
    exit();
}

// ======= XỬ LÝ FORM THÊM =======
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($module == 'users') {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $full_name = $_POST['full_name'];
        $phone = $_POST['phone'];
        $is_admin = isset($_POST['is_admin']) ? 1 : 0;
        $conn->query("INSERT INTO users (username,password,full_name,phone,is_admin) VALUES ('$username','$password','$full_name','$phone',$is_admin)");
    }
    if ($module == 'videos') {
    if (!empty($_POST['tieude']) && !empty($_POST['url'])) {
        $tieude = $_POST['tieude'];
        $url = $_POST['url'];
        $sql = "INSERT INTO video (tieude, url) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $tieude, $url);
        if ($stmt->execute()) {
            header("Location: admin.php?m=videos");
            exit();
        } else {
            die("Lỗi thêm video: " . $stmt->error);
        }
    } else {
        die("Vui lòng nhập đầy đủ tiêu đề và URL video.");
    }
}

    if ($module == 'events') {
        $tieude = $_POST['tieude'];
        $mota = $_POST['mota'];
        $thoigian = $_POST['thoigian'];
        $diadiem = $_POST['diadiem'];
        $tinh = $_POST['tinh'];
        $conn->query("INSERT INTO sukien (tieude,mota,thoigian,diadiem,tinh) VALUES ('$tieude','$mota','$thoigian','$diadiem', '$tinh')");
    }
    if ($module == 'posts') {
        $user_id_post = $_POST['user_id'];
        $noiDung = $_POST['noiDung'];
        $conn->query("INSERT INTO baidang (user_id,noiDung) VALUES ($user_id_post,'$noiDung')");
    }
    header("Location: admin.php?m=$module");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Trang Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px;
    }
    h1 {
      color: #a67c00;
      font-weight: 700;
      margin-bottom: 1rem;
      text-align: center;
      text-transform: uppercase;
      letter-spacing: 3px;
    }
    nav a {
      color: #a67c00;
      font-weight: 600;
      margin: 0 12px;
      text-decoration: none;
      font-size: 1.1rem;
      transition: color 0.3s ease;
    }
    nav a:hover, nav a.active {
      color: #ffd54f;
      text-decoration: underline;
    }
    hr {
      border-top: 2px solid #a67c00;
      margin: 20px 0;
      width: 80%;
      margin-left: auto;
      margin-right: auto;
    }
    .module-title {
      color: #a67c00;
      font-weight: 700;
      margin-bottom: 1rem;
      text-align: center;
      font-size: 1.8rem;
      text-transform: uppercase;
    }
    form {
      max-width: 700px;
      margin: 0 auto 30px auto;
      padding: 20px;
      background: #fff3cd;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(166, 124, 0, 0.2);
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
    }
    form input[type=text],
    form input[type=password],
    form input[type=datetime-local],
    form input[type=number] {
      flex: 1 1 200px;
      padding: 10px 12px;
      font-size: 1rem;
      border: 2px solid #a67c00;
      border-radius: 8px;
      transition: border-color 0.3s ease;
    }
    form input[type=text]:focus,
    form input[type=password]:focus,
    form input[type=datetime-local]:focus,
    form input[type=number]:focus {
      border-color: #ffd54f;
      outline: none;
      box-shadow: 0 0 8px #ffd54f99;
    }
    form label {
      font-weight: 600;
      color: #5c4b00;
      width: 100%;
      margin-top: 5px;
      user-select: none;
    }
    form .checkbox-group {
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
      color: #5c4b00;
      flex: 1 1 150px;
      margin-top: 10px;
      user-select: none;
    }
    form button {
      background: linear-gradient(90deg, #a67c00, #ffd54f);
      border: none;
      color: #fff;
      font-weight: 700;
      padding: 10px 25px;
      border-radius: 50px;
      cursor: pointer;
      flex: 1 1 150px;
      font-size: 1.15rem;
      transition: background 0.3s ease;
      margin-top: 10px;
    }
    form button:hover {
      background: linear-gradient(90deg, #8c6d1f, #ffc107);
    }
    table {
      width: 90%;
      margin: 0 auto 40px auto;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(166, 124, 0, 0.2);
    }
    th, td {
      padding: 14px 20px;
      border-bottom: 1px solid #f0e6b6;
      text-align: center;
      font-size: 1rem;
      color: #5c4b00;
      user-select: none;
    }
    th {
      background: #a67c00;
      color: #fff;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.2px;
    }
    tr:hover {
      background-color: #fff8dc;
      transition: background-color 0.3s ease;
    }
    a.delete-btn {
      color: #d63333;
      font-weight: 700;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    a.delete-btn:hover {
      color: #b02a2a;
      text-decoration: underline;
    }
    @media (max-width: 768px) {
      form {
        flex-direction: column;
        max-width: 95%;
      }
      table {
        width: 100%;
      }
      nav {
        text-align: center;
        margin-bottom: 15px;
      }
      nav a {
        display: inline-block;
        margin: 5px 10px;
      }
    }
    .edit-btn {
    background: linear-gradient(90deg, #ff9800, #ffc107);
    color: #fff !important;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s ease;
    display: inline-block;
}
.edit-btn:hover {
    background: linear-gradient(90deg, #e68900, #ffb300);
    text-decoration: none;
}

    
  </style>
</head>
<body>


<nav>
  <a href="?m=users" class="<?= $module=='users' ? 'active' : '' ?>">Quản lý Users</a> |
  <a href="?m=videos" class="<?= $module=='videos' ? 'active' : '' ?>">Quản lý Videos</a> |
  <a href="?m=events" class="<?= $module=='events' ? 'active' : '' ?>">Quản lý Sự kiện</a> |
  <a href="?m=posts" class="<?= $module=='posts' ? 'active' : '' ?>">Quản lý Bài đăng</a>
</nav>

<hr />

<?php if ($module == 'users'): ?>
  <h2 class="module-title">Danh sách Users</h2>
  <form method="post" autocomplete="off">
    <input type="hidden" name="m" value="users" />
    <input type="text" name="username" placeholder="Username" required />
    <input type="password" name="password" placeholder="Mật khẩu" required />
    <input type="text" name="full_name" placeholder="Họ tên" />
    <input type="text" name="phone" placeholder="Số điện thoại" />
    <label class="checkbox-group">
      <input type="checkbox" name="is_admin" /> Admin
    </label>
    <button type="submit">Thêm User</button>
  </form>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Họ tên</th>
        <th>SĐT</th>
        <th>Admin</th>
        <th>Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT * FROM users");
      while ($row = $res->fetch_assoc()):
      ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['full_name']) ?></td>
          <td><?= htmlspecialchars($row['phone']) ?></td>
          
          <td><?= $row['is_admin'] ? '<span class="badge bg-warning text-dark">Admin</span>' : '-' ?></td>
          <td><a href="?m=users&delete=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?')" class="delete-btn">Xóa</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

<?php elseif ($module == 'videos'): ?>
  <h2 class="module-title">Danh sách Video</h2>
  <form method="post" autocomplete="off">
    <input type="text" name="tieude" placeholder="Tiêu đề" required />
    <input type="text" name="url" placeholder="URL" required />
    <button type="submit">Thêm Video</button>
  </form>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Tiêu đề</th>
        <th>URL</th>
        <th>Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT * FROM video");
      while ($row = $res->fetch_assoc()):
      ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['tieude']) ?></td>
          <td><a href="<?= htmlspecialchars($row['url']) ?>" target="_blank" class="text-decoration-none">Xem</a></td>
          <td><a href="?m=videos&delete=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?')" class="delete-btn">Xóa</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

<?php elseif ($module == 'events'): ?>
  <h2 class="module-title">Danh sách Sự kiện</h2>
  <form method="post" autocomplete="off">
    <input type="text" name="tieude" placeholder="Tiêu đề" required />
    <input type="text" name="mota" placeholder="Mô tả" />
    <input type="datetime-local" name="thoigian" />
    <input type="text" name="diadiem" placeholder="Địa điểm" />
    <input type="text" name="tinh" placeholder="Tỉnh thành" />
    <button type="submit">Thêm Sự kiện</button>
  </form>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Tiêu đề</th>
        <th>Mô tả</th>
        <th>Thời gian</th>
        <th>Địa điểm</th>
        <th>Tỉnh thành</th>
        <th>Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT * FROM sukien");
      while ($row = $res->fetch_assoc()):
      ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['tieude']) ?></td>
          <td><?= htmlspecialchars($row['mota']) ?></td>
          <td><?= htmlspecialchars($row['thoigian']) ?></td>
          <td><?= htmlspecialchars($row['diadiem']) ?></td>
          <td><?= htmlspecialchars($row['tinh']) ?></td>
          <td>
            <a href="?m=events&delete=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?')" class="delete-btn">Xóa</a>
            <a href="edit_sukien.php?id=<?= $row['id'] ?>" class="edit-btn">Sửa</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

<?php elseif ($module == 'posts'): ?>
  <h2 class="module-title">Danh sách Bài đăng</h2>
  <form method="post" autocomplete="off">
    <input type="number" name="user_id" placeholder="ID User" required />
    <input type="text" name="noiDung" placeholder="Nội dung" required />
    <button type="submit">Thêm Bài đăng</button>
  </form>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>User ID</th>
        <th>Nội dung</th>
        <th>Ngày đăng</th>
        <th>Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT * FROM baidang");
      while ($row = $res->fetch_assoc()):
      ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['user_id']) ?></td>
          <td><?= htmlspecialchars($row['noiDung']) ?></td>
          <td><?= htmlspecialchars($row['ngayDang']) ?></td>
          <td><a href="?m=posts&delete=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?')" class="delete-btn">Xóa</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
<?php endif; ?>


</body>
</html>

