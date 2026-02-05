<?php
session_start();
include '../ketnoi/config.php';

$thuyetgiang = $conn->query("SELECT * FROM video WHERE loai = 'thuyetgiang' ORDER BY id DESC");
$amnhac = $conn->query("SELECT * FROM video WHERE loai = 'amnhac' ORDER BY id DESC");
$haihuoc = $conn->query("SELECT * FROM video WHERE loai = 'haihuoc' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Video Người Cao Tuổi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
      body {
    background-color: #fff9e6; /* nền vàng nhạt */
    font-family: Arial, sans-serif;
    font-size: 20px;
  }

  .nav-tabs {
    border-bottom: 2px solid #c49000;
  }

  .nav-tabs .nav-link {
    font-size: 20px;
    color: #5c4400;
    background-color: #fdf4d8;
    border: 1px solid transparent;
    border-radius: 8px 8px 0 0;
    margin: 0 5px;
  }

  .nav-tabs .nav-link.active {
    background-color: #f0c040;
    color: #5c4400;
    font-weight: bold;
    border-color: #c49000 #c49000 transparent;
  }

  .tab-content {
    margin-top: 30px;
  }

  .video-item {
    background: #ffffff;
    border: 1px solid #f0c040;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(200, 160, 20, 0.15);
    padding: 10px;
    margin-bottom: 20px;
  }

  iframe {
    width: 100%;
    height: 200px;
    border-radius: 10px;
  }

  .tieude {
    margin-top: 10px;
    font-size: 18px;
    color: #5c4400;
    font-weight: bold;
  }

  .back-button {
    display: inline-block;
    margin: 15px 0;
    font-size: 18px;
    text-decoration: none;
    color: #b37600;
  }

  .back-button span {
    font-weight: bold;
  }

  </style>
</head>
<body class="container py-4">

  <a class="back-button" href="../trangchu.php">⬅ <span>Quay lại</span></a>
   <!--<h2 class="text-center text-success mb-4">🎥 Trang Video Cho Người Cao Tuổi</h2>-->

  <!-- Tabs -->
  <ul class="nav nav-tabs justify-content-center" id="videoTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="thuyetgiang-tab" data-bs-toggle="tab" data-bs-target="#thuyetgiang" type="button" role="tab">✅ Thuyết giảng</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="amnhac-tab" data-bs-toggle="tab" data-bs-target="#amnhac" type="button" role="tab">🎵 Âm nhạc</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="haihuoc-tab" data-bs-toggle="tab" data-bs-target="#haihuoc" type="button" role="tab">😂 Hài hước</button>
    </li>
  </ul>

  <div class="tab-content" id="videoTabsContent">

    <!-- Thuyết giảng -->
    <div class="tab-pane fade show active" id="thuyetgiang" role="tabpanel">
      <div class="row">
        <?php while ($row = $thuyetgiang->fetch_assoc()): ?>
          <?php
          $url = $row['url'];
          $videoId = '';
          if (strpos($url, 'watch?v=') !== false) {
              parse_str(parse_url($url, PHP_URL_QUERY), $params);
              $videoId = $params['v'] ?? '';
          } elseif (strpos($url, 'youtu.be/') !== false) {
              $path = parse_url($url, PHP_URL_PATH);
              $videoId = trim($path, '/');
          }
          $embedUrl = "https://www.youtube.com/embed/" . $videoId;
          ?>
          <div class="col-md-4">
            <div class="video-item">
              <iframe src="<?= htmlspecialchars($embedUrl) ?>" frameborder="0" allowfullscreen></iframe>
              <div class="tieude"><?= htmlspecialchars($row['tieude']) ?></div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- Âm nhạc -->
    <div class="tab-pane fade" id="amnhac" role="tabpanel">
      <div class="row">
        <?php while ($row = $amnhac->fetch_assoc()): ?>
          <?php
          $url = $row['url'];
          $videoId = '';
          if (strpos($url, 'watch?v=') !== false) {
              parse_str(parse_url($url, PHP_URL_QUERY), $params);
              $videoId = $params['v'] ?? '';
          } elseif (strpos($url, 'youtu.be/') !== false) {
              $path = parse_url($url, PHP_URL_PATH);
              $videoId = trim($path, '/');
          }
          $embedUrl = "https://www.youtube.com/embed/" . $videoId;
          ?>
          <div class="col-md-4">
            <div class="video-item">
              <iframe src="<?= htmlspecialchars($embedUrl) ?>" frameborder="0" allowfullscreen></iframe>
              <div class="tieude"><?= htmlspecialchars($row['tieude']) ?></div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- Hài hước -->
    <div class="tab-pane fade" id="haihuoc" role="tabpanel">
      <div class="row">
        <?php while ($row = $haihuoc->fetch_assoc()): ?>
          <?php
          $url = $row['url'];
          $videoId = '';
          if (strpos($url, 'watch?v=') !== false) {
              parse_str(parse_url($url, PHP_URL_QUERY), $params);
              $videoId = $params['v'] ?? '';
          } elseif (strpos($url, 'youtu.be/') !== false) {
              $path = parse_url($url, PHP_URL_PATH);
              $videoId = trim($path, '/');
          }
          $embedUrl = "https://www.youtube.com/embed/" . $videoId;
          ?>
          <div class="col-md-4">
            <div class="video-item">
              <iframe src="<?= htmlspecialchars($embedUrl) ?>" frameborder="0" allowfullscreen></iframe>
              <div class="tieude"><?= htmlspecialchars($row['tieude']) ?></div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

  </div>


</body>
</html>
