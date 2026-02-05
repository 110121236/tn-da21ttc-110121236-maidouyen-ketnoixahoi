<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - Kết nối người cao tuổi</title>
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
        .about-section {
            padding: 40px;
            background-color: #f9f9f9;
            font-size: 20px;
            line-height: 1.6;
        }
        .about-section h2 {
            color: #2c3e50;
            margin-top: 20px;
        }
        .about-section p {
            margin-bottom: 20px;
        }
        .about-section ul {
            padding-left: 20px;
        }
        .about-section li {
            margin: 10px 0;
        }
        .hero {
    display: flex;
    align-items: center;
    background: #FFF8E1; 
    padding: 5px;
    flex-wrap: wrap;
}
.features {
    text-align: center;
    padding: 50px 20px;
}

.features h2 {
    font-size: 36px;   /* tiêu đề to hơn */
    margin-bottom: 40px;
    color: #A67C00;
}

.feature-list {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* 4 cột bằng nhau */
    gap: 30px; /* khoảng cách giữa các ô */
    margin-top: 20px;
}

.feature {
    text-align: center;
    padding: 30px;
    background: #fff8e1;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.feature:hover {
    transform: scale(1.05);
}

.feature .icon {
    font-size: 80px;
    margin-bottom: 20px;
}

.feature .text {
    font-size: 22px;
    font-weight: bold;
    color: #333;
}

.feature .icon {
    font-size: 80px;   /* icon to hơn hẳn */
    margin-bottom: 20px;
}

.feature .text {
    font-size: 26px;   /* chữ lớn, dễ đọc */
    font-weight: bold;
    color: #333;
}


.feature:hover {
    transform: scale(1.05); /* hiệu ứng phóng to khi hover */
}
.testimonial {
    background: #FFECB3;
    padding: 30px;
    font-style: italic;
    text-align: center;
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
        <h1>Về chúng tôi</h1>
        <p>Kết nối – Chia sẻ – Lan tỏa yêu thương</p>
    </div>
</section>

<section class="about-section">
    <h2>Sứ mệnh của chúng tôi</h2>
    <p>
        Trong xã hội hiện đại, người cao tuổi đôi khi cảm thấy cô đơn, thiếu sự kết nối. 
        <b>“Kết Nối Tuổi Vàng”</b> ra đời nhằm mang đến một không gian mạng xã hội thân thiện, 
        nơi các bác, các cô chú có thể trò chuyện, chia sẻ kỷ niệm, tham gia các hoạt động bổ ích 
        và giữ liên lạc với gia đình, bạn bè một cách dễ dàng.
    </p>

    <h2>Chúng tôi mang đến điều gì?</h2>
    <div class="feature-list">
        <div class="feature">
            <div class="icon">💬</div>
            <div class="text">Giao diện dễ sử dụng, chữ to rõ ràng</div>
        </div>
        <div class="feature">
            <div class="icon">👨‍👩‍👧</div>
            <div class="text">Kết nối bạn bè, người thân chỉ với vài thao tác</div>
        </div>
        <div class="feature">
            <div class="icon">🎉</div>
            <div class="text">Tham gia sự kiện, sinh hoạt cộng đồng</div>
        </div>
        <div class="feature">
            <div class="icon">📸</div>
            <div class="text">Chia sẻ ảnh, video, khoảnh khắc cuộc sống</div>
        </div>
    </div>

    <h2>Đồng hành cùng người cao tuổi</h2>
    <p>
        Đội ngũ phát triển luôn lắng nghe, thấu hiểu và cải tiến nền tảng mỗi ngày 
        để phù hợp với nhu cầu của các bác. 
        Sự hài lòng và niềm vui của người cao tuổi là động lực lớn nhất của chúng tôi.
    </p>
</section>

<section class="testimonial">
    <blockquote>
        “Trang mạng này như người bạn đồng hành mỗi ngày của tôi.”<br>
        <span>– Cô Lan, 70 tuổi</span>
    </blockquote>
</section>


</body>
</html>
