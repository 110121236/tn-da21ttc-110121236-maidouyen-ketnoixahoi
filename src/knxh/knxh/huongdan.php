<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hướng dẫn - Kết nối người cao tuổi</title>
    <link rel="stylesheet" href="style.css">
    <style>
    body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #fefefe;
    color: #333;
    font-size: 22px; 
    line-height: 1.6;
}

header {
    background: #A67C00; 
    color: white;
    padding: 10px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header .logo {
    font-size: 26px;
    font-weight: bold;
}

header nav a {
    color: white;
    margin-left: 15px;
    text-decoration: none;
    font-size: 18px; 
}

nav a {
    color: white;
    margin: 0 10px;
    text-decoration: none;
}

.hero {
    background: #FFF8E1;
    text-align: left;
    padding: 5px 2px;
}

.about-section {
    padding: 30px 60px; /* thêm padding 2 bên cho thoáng */
    max-width: 100%;   /* chiếm full chiều ngang */
    margin: auto;
}

.steps {
    list-style: none;
    padding: 0;
    text-align: left;   /* căn trái */
}

.about-section h2 {
    color: #2c3e50;
    margin-top: 20px;
    font-size: 28px; /* chữ tiêu đề to hơn */
}

.about-section ul {
    padding-left: 20px;
    font-size: 22px;  /* chữ trong danh sách to hơn */
    line-height: 1.8; /* giãn dòng thoáng hơn */
}


.steps li {
    margin: 15px 0;
    padding: 15px;
    background: #FFF9E6;
    border-radius: 10px;
    cursor: pointer;
    position: relative;
    transition: background 0.3s;
}
.tips h2 {
    font-size: 30px;
}

.tips li {
    font-size: 22px;
    line-height: 1.8;
}

.steps li:hover {
    background: #FFECB3;
}

.steps li img {
    display: none;
    position: absolute;
    left: 50%;
    top: 100%;
    transform: translateX(-50%);
    margin-top: 10px;
    width: 400px;           /* ảnh to hơn */
    max-width: 90vw;        /* giới hạn trong màn hình */
    border: 2px solid #ccc;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    background: white;
    z-index: 10;
}

/* Khi hover vào li thì ảnh hiện ra */
.steps li:hover img {
    display: block;
}

.features {
    text-align: center;
    padding: 50px 20px;
    background: #FFF8E1;
}

.features h2 {
    font-size: 34px;
    margin-bottom: 30px;
    color: #A67C00;
}

.feature-list {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: nowrap; /* Tự xuống hàng khi màn hình nhỏ */
}

.feature {
    background: #ffffff;
    border-radius: 15px;
    padding: 25px 20px;
    width: 260px;             /* thẻ gọn gàng, dễ nhìn */
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    transition: transform 0.3s, box-shadow 0.3s;
}

.feature:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.25);
}

.feature .icon {
    font-size: 25px;   /* icon to hơn */
    margin-bottom: 15px;
    display: block;
}

.feature p {
    font-size: 5px;
    color: #333;
    line-height: 1.6;
}

.testimonial {
    background: #FFECB3;
    padding: 30px;
    text-align: center;
    font-style: italic;
}

footer {
    background: #A67C00;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 30px;
}

    </style>
</head>
<body>

<header>
    <div class="logo">👴 Kết Nối Tuổi Vàng</div>
    <nav>
        <a href="index.php">Trang chủ</a>
        <a href="gioithieu.php">Giới thiệu</a>
        <a href="tinhnang.php">Tính năng</a>
        <a href="huongdan.php">Hướng dẫn</a>
        <a href="taikhoan/dangnhap.php">Đăng nhập</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Hướng dẫn sử dụng</h1>
    </div>
</section>

<section class="about-section">
    <div class="about-content">
        <h2>Các bước bắt đầu</h2>
        <p>Nhấn vào các bước để xem ví dụ</p>
        <ul class="steps">
            <li>
                <strong>Đăng ký tài khoản</strong>: Nhấn vào nút “Đăng ký ngay” và điền thông tin
                <img src="image/b1.jpg" alt="Hình minh họa đăng ký">
            </li>
            <li>
                <strong>Đăng nhập</strong>: Nhập tên và mật khẩu của bạn
                <img src="image/b2.jpg" alt="Hình minh họa đăng nhập">
            </li>
            <li>
                <strong>Kết bạn</strong>: Tìm kiếm người quen và gửi lời mời kết bạn
                <img src="image/b3.jpg" alt="Hình minh họa kết bạn">
            </li>
            <li>
                <strong>Nhắn tin</strong>: Trò chuyện trực tiếp với bạn bè
                <img src="image/b4.jpg" alt="Hình minh họa nhắn tin">
            </li>
            <li>
                <strong>Chia sẻ ảnh</strong>: Tải lên ảnh và lưu giữ kỷ niệm
                <img src="image/b5.jpg" alt="Hình minh họa chia sẻ ảnh">
            </li>
        </ul>



    <section class="features">
    <h2>Mẹo sử dụng</h2>
    <div class="feature-list">
        <div class="feature">
            <div class="icon">👓 Dùng chế độ chữ to nếu mắt kém</div>
    
        </div>
        <div class="feature">
            <div class="icon">🔒 Không chia sẻ mật khẩu với người khác</div>
     
        </div>
        <div class="feature">
            <div class="icon">📞 Gọi hỗ trợ nếu gặp khó khăn đăng nhập</div>
  
        </div>
        <div class="feature">
            <div class="icon">📸 Góc chia sẻ ảnh, video, các góc nhỏ trong cuộc sống</div>
         
        </div>
    </div>
</section>
     

<section class="testimonial">
    <blockquote>
        “Lúc đầu tôi hơi lo lắng, nhưng giờ thì tôi dùng mỗi ngày như một thói quen tốt.”<br>
        <span>– Cụ Minh, 72 tuổi</span>
    </blockquote>
</section>


</body>
</html>
