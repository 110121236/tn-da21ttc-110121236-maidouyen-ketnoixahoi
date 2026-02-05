<?php
include '../ketnoi/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username  = $_POST['username'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $phone     = $_POST['phone'];
    $gender    = $_POST['gender'];
    $address   = $_POST['address'];
    $bio       = $_POST['bio'];

    // Đường dẫn avatar mặc định
    $avatar = "uploads/default-avatar.jpg"; // lưu luôn cả đường dẫn thư mục

    // Lưu vào CSDL
    $sql = "INSERT INTO users (username, password, full_name, phone, gioitinh, diachi, avatar, bio) 
        VALUES ('$username','$password','$full_name','$phone','$gender','$address','$avatar','$bio')";


    if ($conn->query($sql) === TRUE) {
        echo '<div class="alert alert-success text-center" role="alert">';
        echo 'Đăng ký thành công! Vui lòng <a href="dangnhap.php" class="alert-link">đăng nhập</a> để tiếp tục.';
        echo '</div>';
    } else {
        echo '<div class="alert alert-danger text-center" role="alert">';
        echo 'Lỗi: ' . $conn->error;
        echo '</div>';
    }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng Ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { 
      background: #f0f2f5; 
      font-family: 'Segoe UI', sans-serif;
      font-size: 1.2rem; /* chữ to hơn cho người cao tuổi */
    }
    .signup-card { 
      max-width: 480px; 
      margin: 60px auto; 
      border-radius: 1rem; 
      box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
    }
    .card-header {
      background: linear-gradient(90deg, #A67C00, #FFD54F);
      color: #fff;
      text-align: center;
      border-radius: 1rem 1rem 0 0;
      font-weight: 600;
      font-size: 1.5rem;
    }
    .form-control, .form-select {
      border: 2px solid #A67C00;
      border-radius: 0.75rem;
      padding: 1rem;
      font-size: 1.2rem; /* chữ trong ô nhập to hơn */
      height: 60px; /* khung cao hơn */
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
      border-color: #FFD54F;
      box-shadow: 0 0 0 3px rgba(255, 213, 79, 0.4);
      outline: none;
    }
    textarea.form-control {
      height: 120px; /* khung bio cao hơn */
    }
    .btn-submit, .btn-back {
      background: linear-gradient(90deg, #A67C00, #FFD54F);
      color: white;
      border: none;
      border-radius: 50px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      font-size: 1.2rem;
      transition: background 0.3s ease;
    }
    .btn-submit:hover, .btn-back:hover {
      background: linear-gradient(90deg, #8C6D1F, #FFC107);
    }
    .form-floating > .form-select {
  padding-top: 1.625rem; /* căn cho label nổi */
  padding-bottom: 0.625rem;
}

.form-floating > label {
  top: -4px; /* đẩy label lên */
}

    .alert { 
      max-width: 480px; 
      margin: 20px auto; 
      font-size: 1.2rem;
    }
  </style>
</head>
<body>
  <div class="card signup-card">
    <div class="card-header py-3">Đăng Ký Tài Khoản</div>
    <div class="card-body p-4">
      <form method="POST" action="dangky.php" novalidate>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
          <label for="username">Tên đăng nhập</label>
        </div>
        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
          <label for="password">Mật khẩu</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Full Name" required>
          <label for="full_name">Họ tên đầy đủ</label>
        </div>
        <div class="mb-3">
  <label for="gender" class="form-label">Giới tính</label>
  <select class="form-select form-select-lg" id="gender" name="gender" required>
    <option value="">-- Chọn giới tính --</option>
    <option value="Nam">Nam</option>
    <option value="Nữ">Nữ</option>
    <option value="Khác">Khác</option>
  </select>
</div>

        <div class="form-floating mb-3">
          <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone">
          <label for="phone">Số điện thoại</label>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="address" name="address" placeholder="Địa chỉ">
          <label for="address">Địa chỉ</label>
        </div>
        <div class="form-floating mb-3">
          <textarea class="form-control" placeholder="Bio" id="bio" name="bio"></textarea>
          <label for="bio">Giới thiệu</label>
        </div>
        <button type="submit" class="btn btn-primary btn-submit w-100">Đăng Ký</button>
        <a href="../index.php" class="btn btn-outline-primary btn-back w-100 mt-3">Quay Lại</a>
      </form>
    </div>
  </div>
</body>
</html>
