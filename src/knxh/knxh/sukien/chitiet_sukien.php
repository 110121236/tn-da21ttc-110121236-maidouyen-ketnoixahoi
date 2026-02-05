<?php
session_start();
include '../ketnoi/config.php';

// Lấy ID từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM sukien WHERE id = $id LIMIT 1";
$result = $conn->query($sql);
$event = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($event['tieude']) ?></title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    h1 {
      color: #006400;
      font-size: 28px;
      margin-bottom: 15px;
    }

    img {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .info {
      font-size: 16px;
      margin-bottom: 10px;
      color: #444;
    }

    .mota {
      font-size: 17px;
      line-height: 1.6;
      color: #333;
    }

    .back-link {
      display: inline-block;
      margin-top: 20px;
      text-decoration: none;
      color: #006400;
      font-weight: bold;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <?php if ($event): ?>
    <h1><?= htmlspecialchars($event['tieude']) ?></h1>
    <img src="uploads/<?= htmlspecialchars($event['hinhanh']) ?>" alt="<?= htmlspecialchars($event['tieude']) ?>">
    
    <div class="info">📅 Thời gian: <?= date('d/m/Y H:i', strtotime($event['thoigian'])) ?></div>
    <div class="info">📍 Địa điểm: <?= htmlspecialchars($event['diadiem']) ?></div>

    <div class="mota">
      <?= nl2br(htmlspecialchars($event['mota'])) ?>
    </div>

    <a href="../trangchu.php?tab=sukien" class="back-link">← Quay lại Trang chủ</a>

  <?php else: ?>
    <p>Không tìm thấy sự kiện.</p>
  <?php endif; ?>
</div>

</body>
</html>
