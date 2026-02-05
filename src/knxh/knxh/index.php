<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết nối người cao tuổi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

</head>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const videoLink = document.querySelector('a[href="video.php"]');
  videoLink.addEventListener("click", function(e) {
    e.preventDefault();
    fetch('video.php')
      .then(res => res.text())
      .then(html => {
        document.getElementById("mainContent").innerHTML = html;
      })
      .catch(err => console.error("Lỗi tải video:", err));
  });
});
</script>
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

.hero {
    display: flex;
    align-items: center;
    background: #FFF8E1; 
    padding: 20px;
    flex-wrap: wrap;
}

.hero img {
    width: 300px;
    border-radius: 10px;
    margin-right: 20px;
}

.hero-text h1 {
    font-size: 30px; 
    margin-bottom: 10px;
}

.hero-text p {
    font-size: 20px; 
}

.cta {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 20px;
    background: #C68600;
    color: white;
    text-decoration: none;
    font-size: 20px; 
    border-radius: 5px;
}

.features {
    text-align: center;
    padding: 50px 20px;
}

.features h2 {
    font-size: 36px;  
    margin-bottom: 40px;
    color: #A67C00;
}

.feature-list {
    display: flex;
    justify-content: space-between;
    flex-wrap: nowrap; 
    gap: 30px;
}

.feature {
    flex: 1;              
    text-align: center;
    padding: 30px;         
    background: #fff8e1;   
    border-radius: 10px;    
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.feature .icon {
    font-size: 80px;  
    margin-bottom: 20px;
}

.feature .text {
    font-size: 26px;   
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

footer {
    background: #A67C00;
    color: white;
    text-align: center;
    padding: 10px;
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

.about-section ul {
    padding-left: 20px;
}

.about-section li {
    margin: 10px 0;
}

</style>
<header>
        <div class="logo">👴 Kết Nối Tuổi Vàng</div>
        <nav>
            <a href="gioithieu.php">Giới thiệu</a>
            <a href="tinhnang.php">Tính năng</a>
            <a href="huongdan.php">Hướng dẫn</a>
            <a href="taikhoan/dangnhap.php">Đăng nhập</a>
        </nav>
    </header>

    <section class="hero">

        <div class="hero-text">
            <h1>Kết nối yêu thương – Gắn kết cộng đồng</h1>
            <p>Trang mạng xã hội thân thiện dành cho người cao tuổi</p>
            <a href="taikhoan/dangky.php" class="cta">Đăng ký ngay</a>
        </div>
    </section>

<section class="features">
    <h2>Tại sao nên tham gia?</h2>
    <div class="feature-list">
        <div class="feature">
            <div class="icon">💬</div>
            <div class="text">Trò chuyện dễ dàng</div>
        </div>
        <div class="feature">
            <div class="icon">👪</div>
            <div class="text">Kết nối bạn bè & gia đình</div>
        </div>
        <div class="feature">
            <div class="icon">🎊</div>
            <div class="text">Tham gia các lễ hội dân tộc</div>
        </div>
        <div class="feature">
            <div class="icon">📸</div>
            <div class="text">Chia sẻ kỷ niệm</div>
        </div>
    </div>
</section>


    <section class="testimonial">
        <blockquote>
            “Từ khi dùng trang này, tôi thấy cuộc sống ý nghĩa hơn hẳn!”<br>
            <span>– Bác Hùng, 67 tuổi</span>
        </blockquote>
    </section>

   
</body>
</html>