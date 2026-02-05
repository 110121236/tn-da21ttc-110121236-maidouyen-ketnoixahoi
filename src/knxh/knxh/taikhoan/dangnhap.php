<?php
session_start();
include '../ketnoi/config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Kiểm tra bảng users (có is_admin)
    $stmt = $conn->prepare("SELECT id, password, full_name, is_admin FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Lưu session chung
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['is_admin'] = $user['is_admin'];

            // Nếu là admin
            if ($user['is_admin'] == 1) {
                header('Location: ../admin/admin.php');
            } else {
                header('Location: ../trangchu.php');
            }
            exit;
        } else {
            $msg = "<div class='alert alert-danger text-center fs-5'>Mật khẩu sai!</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning text-center fs-5'>Tài khoản không tồn tại!</div>";
    }
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng Nhập</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { 
        background: #f0f2f5; 
        font-family: 'Segoe UI', sans-serif; 
        font-size: 1.2rem;
    }
    .auth-card { 
        max-width: 480px; 
        margin: 60px auto; 
        border-radius: 1rem; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        background: #fff;
    }
    .card-header {
        background: linear-gradient(90deg, #A67C00, #FFD54F);
        color: #fff;
        text-align: center;
        border-radius: 1rem 1rem 0 0;
        font-weight: 600;
        font-size: 1.6rem;
    }
    label {
        font-weight: bold;
        font-size: 1.3rem;
        margin-bottom: 0.4rem;
        display: block;
    }
    .form-control {
        border: 2px solid #A67C00;
        border-radius: 0.75rem;
        padding: 1rem;
        font-size: 1.2rem;
    }
    .form-control:focus {
        border-color: #FFD54F;
        box-shadow: 0 0 0 3px rgba(255, 213, 79, 0.4);
        outline: none;
    }
    .btn-submit, .btn-back {
        background: linear-gradient(90deg, #A67C00, #FFD54F);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 0.9rem;
        font-weight: 600;
        font-size: 1.3rem;
        transition: background 0.3s ease;
    }
    .btn-submit:hover, .btn-back:hover {
        background: linear-gradient(90deg, #8C6D1F, #FFC107);
    }
    .extra-links {
        text-align: center;
        margin-top: 1rem;
        font-size: 1.2rem;
    }
    .extra-links a {
        text-decoration: none;
        color: #A67C00;
        font-weight: 600;
    }
    .extra-links a:hover {
        text-decoration: underline;
    }
    .alert { 
        max-width: 480px; 
        margin: 20px auto; 
        font-size: 1.2rem;
    }
    .btn-alt {
    background: #fff;
    color: #A67C00;
    border: 2px solid #A67C00;
    border-radius: 50px;
    padding: 0.8rem;
    font-weight: 600;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}
.btn-alt:hover {
    background: #A67C00;
    color: #fff;
}

  </style>
</head>
<body>

<?php if (!empty($msg)) echo $msg; ?>

<div class="card auth-card">
    <div class="card-header py-3">Đăng Nhập</div>
   <div class="extra-links">
    <p>Đăng nhập bằng:</p>
    <div class="d-flex justify-content-center gap-3">
        <button type="button" class="btn btn-alt flex-fill" onclick="loginWithFingerprint()">
            👉 Vân tay
        </button>
        <button type="button" class="btn btn-alt flex-fill" onclick="loginWithFace()">
            😊 Khuôn mặt
        </button>
    </div>
</div>

<hr>
    <div class="card-body p-4">
        <form method="POST" action="dangnhap.php" novalidate>
            <div class="mb-3">
                <label for="username">Tên đăng nhập</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Nhập tên đăng nhập" required>
            </div>
            <div class="mb-4">
                <label for="password">Mật khẩu</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu" required>
            </div>
            <button type="submit" class="btn btn-submit w-100">Đăng Nhập</button>
            <a href="../index.php" class="btn btn-back w-100 mt-3">Quay Lại</a>
            <div class="extra-links">
    <p>Bạn chưa có tài khoản? <a href="dangky.php">Đăng ký</a></p>
    <p><a href="quenmk.php">Quên mật khẩu?</a></p>

</div>


        </form>
    </div>
</div>

</body>
</html>
