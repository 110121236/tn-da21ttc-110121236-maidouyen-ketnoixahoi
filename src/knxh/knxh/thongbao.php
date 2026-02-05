<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang chủ có thông báo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #FFFFE0;
      color: #4B2E1E;
      margin: 0;
      padding: 0;
    }
    .nav {
      background-color: #FFFACD;
      display: flex;
      justify-content: flex-end;
      padding: 10px 20px;
      position: relative;
    }
    .notification-icon {
      cursor: pointer;
      position: relative;
      font-size: 20px;
    }
    .notification-box {
      position: absolute;
      top: 50px;
      right: 20px;
      width: 300px;
      background: white;
      border: 1px solid #ccc;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      display: none;
      z-index: 999;
    }
    .notification-box.active {
      display: block;
    }
    .notification-box h3 {
      margin: 0;
      padding: 10px;
      background-color: #FFFACD;
      border-bottom: 1px solid #ccc;
    }
    .notification-item {
      padding: 10px;
      border-bottom: 1px solid #eee;
    }
    .notification-item:last-child {
      border-bottom: none;
    }
    .notification-item:hover {
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>
  <div class="nav">
    <div class="notification-icon" onclick="toggleNotifications()">
      🔔 Thông báo
    </div>
    <div class="notification-box" id="notificationBox">
      <h3>Thông báo</h3>
      <div class="notification-item">❤️ Ai đó đã thả tim bình luận của bạn</div>
      <div class="notification-item">👥 Có người gửi lời mời kết bạn</div>
      <div class="notification-item">✉️ Tin nhắn mới từ Minh Thắng</div>
      <div class="notification-item">📷 Người lạ bình luận ảnh của bạn</div>
    </div>
  </div>
  <script>
    function toggleNotifications() {
      const box = document.getElementById('notificationBox');
      box.classList.toggle('active');
    }
  </script>
</body>
</html>