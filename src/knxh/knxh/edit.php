<?php
session_start();
include 'ketnoi/config.php';

// Kiểm tra đăng nhập
if (empty($_SESSION['user_id'])) {
    header("Location: taikhoan/dangnhap.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("Không tìm thấy thông tin người dùng.");
}

// Xử lý form khi submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);

// Avatar
if (!empty($_FILES['avatar']['name'])) {
    $avatarName = uniqid() . '_' . basename($_FILES['avatar']['name']);
    $avatarPath = __DIR__ . '/uploads/' . $avatarName; // đường dẫn tuyệt đối
    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath)) {
        $avatar = $avatarName;
    } else {
        die("Lỗi khi lưu ảnh đại diện!");
    }
} else {
    $avatar = $user['avatar'];
}

// Cover
if (!empty($_FILES['cover_image']['name'])) {
    $coverName = uniqid() . '_' . basename($_FILES['cover_image']['name']);
    $coverPath = __DIR__ . '/uploads/' . $coverName;
    if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $coverPath)) {
        $cover_image = $coverName;
    } else {
        die("Lỗi khi lưu ảnh nền!");
    }
} else {
    $cover_image = $user['cover_image'];
}


    // Cập nhật thông tin
    $stmt = $conn->prepare("UPDATE users SET full_name=?, phone=?, bio=?, avatar=?, cover_image=? WHERE id=?");
    $stmt->bind_param("sssssi", $full_name, $phone, $bio, $avatar, $cover_image, $user_id);
    $stmt->execute();

    // Chuyển hướng về trang cá nhân
    header("Location: trangchu.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa trang cá nhân</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #fffde7; font-size: 1.2rem; }
        .btn-yellow { background-color: #fdd835; color: #33691e; font-weight: bold; font-size: 1.1rem; padding: 10px 20px; }
        .btn-yellow:hover { background-color: #fbc02d; }
        label { font-weight: bold; }
    </style>
</head>
<body>
<div class="container mt-4">
    <h3 class="text-center mb-4">🛠️ Chỉnh sửa trang cá nhân</h3>

    <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label>Họ tên</label>
            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']); ?>">
        </div>

        <div class="mb-3">
            <label>Giới thiệu</label>
            <textarea name="bio" class="form-control" rows="3"><?= htmlspecialchars($user['bio']); ?></textarea>
        </div>

        <div class="mb-3">
            <label>Ảnh đại diện hiện tại:</label><br>
            <img src="uploads/<?= htmlspecialchars($user['avatar'] ?: 'default_avatar.jpg'); ?>" 
     alt="Avatar" class="rounded-circle" width="100" height="100">


            <input type="file" name="avatar" accept="image/*" class="form-control">
        </div>

        <div class="mb-3">
            <label>Ảnh nền hiện tại:</label><br>
            <img src="uploads/<?= htmlspecialchars($user['cover_image'] ?: 'default_cover.jpg'); ?>" 
     alt="Cover" style="width: 100%; max-height: 200px; object-fit: cover;">
            <input type="file" name="cover_image" accept="image/*" class="form-control">
        </div>

        <div class="d-flex justify-content-between">
            <a href="trangchu.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
            <button type="submit" class="btn btn-yellow"><i class="bi bi-save"></i> Lưu thay đổi</button>
        </div>

    

    </form>
</div>
</body>
</html>
