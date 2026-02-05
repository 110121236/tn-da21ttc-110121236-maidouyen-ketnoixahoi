<?php
session_start();
include '../ketnoi/config.php';

$step = 1;
$msg = "";

// Xử lý kiểm tra thông tin
if (isset($_POST['check_info'])) {
    $phone = trim($_POST['phone']);
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);

    $sql = "SELECT id FROM users WHERE phone = '$phone' AND full_name = '$full_name' AND username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['reset_user'] = $username;
        $step = 2;
    } else {
        $msg = "<div class='alert alert-danger text-center fs-4'>Thông tin không khớp! Vui lòng kiểm tra lại.</div>";
    }
}

// Xử lý đổi mật khẩu
if (isset($_POST['change_pass'])) {
    $pass1 = $_POST['password'];
    $pass2 = $_POST['password_confirm'];

    if ($pass1 !== $pass2) {
        $msg = "<div class='alert alert-danger text-center fs-4'>Mật khẩu nhập lại không khớp!</div>";
        $step = 2;
    } else {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $username = $_SESSION['reset_user'];
        $sql = "UPDATE users SET password='$hash' WHERE username='$username'";
        if ($conn->query($sql) === TRUE) {
            unset($_SESSION['reset_user']);
            $msg = "<div class='alert alert-success text-center fs-4'>Đổi mật khẩu thành công! <a href='dangnhap.php'>Đăng nhập ngay</a></div>";
            $step = 1;
        } else {
            $msg = "<div class='alert alert-danger text-center fs-4'>Có lỗi xảy ra, vui lòng thử lại!</div>";
            $step = 2;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quên Mật Khẩu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; font-size: 1.3rem; }
    .auth-card { max-width:500px; margin:60px auto; border-radius:1rem; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
    .card-header { background: linear-gradient(90deg, #A67C00, #FFD54F); color: white; text-align: center; border-radius: 1rem 1rem 0 0; font-weight: 700; font-size: 1.8rem; }
    .form-control { border: 2px solid #A67C00; border-radius: 0.75rem; padding: 1rem; font-size: 1.4rem; }
    .btn-submit { background: linear-gradient(90deg, #A67C00, #FFD54F); color: white; border: none; border-radius: 50px; padding: 1rem; font-weight: 700; font-size: 1.5rem; }
</style>
</head>
<body>

<?php if (!empty($msg)) echo $msg; ?>

<div class="card auth-card">
    <div class="card-header py-3">Quên Mật Khẩu</div>
    <div class="card-body p-4">

        <!-- Bước 1: Nhập thông tin xác thực -->
<?php if ($step == 1): ?>
<form method="POST">
    <div class="mb-4">
        <label class="form-label fw-bold" style="font-size: 1.4rem;">Số điện thoại</label>
        <input type="tel" class="form-control" name="phone" placeholder="Nhập số điện thoại" required>
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold" style="font-size: 1.4rem;">Tên đầy đủ</label>
        <input type="text" class="form-control" name="full_name" placeholder="Nhập tên đầy đủ" required>
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold" style="font-size: 1.4rem;">Tên đăng nhập</label>
        <input type="text" class="form-control" name="username" placeholder="Nhập tên đăng nhập" required>
    </div>
    <button type="submit" name="check_info" class="btn btn-submit w-100">Xác Nhận</button>
    <a href="dangnhap.php" class="btn btn-outline-primary w-100 mt-3" style="font-size:1.3rem;">Quay Lại</a>
</form>
<?php endif; ?>

        <!-- Bước 2: Đổi mật khẩu -->
<?php if ($step == 2): ?>
<form method="POST">
    <div class="mb-4">
        <label class="form-label fw-bold" style="font-size: 1.4rem;">Mật khẩu mới</label>
        <input type="password" class="form-control" name="password" placeholder="Nhập mật khẩu mới" required>
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold" style="font-size: 1.4rem;">Nhập lại mật khẩu</label>
        <input type="password" class="form-control" name="password_confirm" placeholder="Nhập lại mật khẩu" required>
    </div>
    <button type="submit" name="change_pass" class="btn btn-submit w-100">Đổi Mật Khẩu</button>
    
</form>
<?php endif; ?>


    </div>
</div>

</body>
</html>
