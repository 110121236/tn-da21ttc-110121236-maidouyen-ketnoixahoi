<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính năng - Kết nối người cao tuổi</title>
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
.feature-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 cột */
    gap: 15px; /* khoảng cách vừa phải giữa các ô */
    margin: 20px auto; /* canh giữa, khoảng cách trên/dưới hợp lý */
    max-width: 900px; /* thu gọn chiều rộng để các ô gần nhau hơn */
}

.feature {
    background: #ffffff;
    padding: 25px 50px; /* tăng padding để ô dài hơn */
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    transition: transform 0.2s, box-shadow 0.2s;
    min-height: 200px; /* tăng chiều cao tối thiểu của ô */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center; /* nội dung cân giữa */
}


.feature .icon {
    font-size: 44px;
    margin-bottom: 8px;
}
.testimonial {
    background: #FFECB3;
    padding: 30px;
    font-style: italic;
    text-align: center;
}

.feature .text {
    font-size: 25px;
    line-height: 1.3;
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




<section class="features">
    <h2>Các tính năng nổi bật</h2>
    <div class="feature-list">
        <div class="feature">
            <div class="icon">💬</div>
            <div class="text">Trò chuyện trực tiếp: Nhắn tin 1-1 hoặc nhóm</div>
        </div>
        <div class="feature">
            <div class="icon">👪</div>
            <div class="text">Kết nối bạn bè: Gợi ý kết bạn và kết nối với người thân</div>
        </div>
    
        <div class="feature">
            <div class="icon">📸</div>
            <div class="text">Chia sẻ hình ảnh: Lưu giữ kỷ niệm qua từng bức ảnh</div>
        </div>
        <div class="feature">
            <div class="icon">📅</div>
            <div class="text">Lịch sự kiện: Cập nhật các buổi sinh hoạt, gặp gỡ cộng đồng</div>
        </div>
        <div class="feature">
            <div class="icon">🧠</div>
            <div class="text">Góc giải trí & trí tuệ: Câu đố, trò chơi nhẹ nhàng rèn luyện trí nhớ</div>
        </div>
        <div class="feature">
            <div class="icon">🧓</div>
            <div class="text">Hỗ trợ trực tuyến: Luôn có người hướng dẫn khi cần</div>
        </div>
    </div>
</section>



<section class="testimonial">
    <blockquote>
        “Mỗi sáng vào xem tin nhắn, trò chuyện với bạn bè khiến tôi cảm thấy trẻ lại.”<br>
        <span>– Bác Hải, 68 tuổi</span>
    </blockquote>
</section>

<!-- <footer>
    <p>&copy; 2025 Kết Nối Tuổi Vàng. Mọi quyền được bảo lưu.</p>
</footer> -->

</body>
</html>
