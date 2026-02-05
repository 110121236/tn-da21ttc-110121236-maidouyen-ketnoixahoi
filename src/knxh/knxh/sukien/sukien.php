<?php
session_start();
include '../ketnoi/config.php';

// Xử lý tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
// Lấy danh sách địa điểm duy nhất từ CSDL
$diaDiemList = [];
$diaDiemQuery = "SELECT DISTINCT diadiem FROM sukien WHERE diadiem IS NOT NULL AND diadiem <> '' ORDER BY diadiem ASC";
$diaDiemResult = $conn->query($diaDiemQuery);
while ($rowDD = $diaDiemResult->fetch_assoc()) {
    $diaDiemList[] = $rowDD['diadiem'];
}

// Lấy giá trị địa điểm được chọn
$selectedDiaDiem = isset($_GET['diadiem']) ? trim($_GET['diadiem']) : '';


if ($search != '' || $selectedDiaDiem != '') {
    $sql = "SELECT * FROM sukien WHERE 1=1";
    $params = [];
    $types = "";

    if ($search != '') {
        $sql .= " AND (tieude LIKE ? OR diadiem LIKE ?)";
        $search_param = "%$search%";
        $params[] = &$search_param;
        $params[] = &$search_param;
        $types .= "ss";
    }

    if ($selectedDiaDiem != '') {
        $sql .= " AND diadiem = ?";
        $params[] = &$selectedDiaDiem;
        $types .= "s";
    }

    $sql .= " ORDER BY thoigian DESC";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        array_unshift($params, $types);
        call_user_func_array([$stmt, 'bind_param'], $params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM sukien ORDER BY thoigian DESC";
    $result = $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang chủ Sự kiện Khmer</title>
  <style>
    <style>
  body {
    font-family: Arial, sans-serif;
    background: #fff8dc; /* vàng nhạt */
    margin: 0;
    padding: 20px;
  }

  h1 {
    text-align: center;
    color: #b8860b;
    font-size: 36px; /* chữ lớn hơn */
    margin-bottom: 20px;
  }

  /* Thanh tìm kiếm */
  .search-bar {
    text-align: center;
    margin-bottom: 20px;
    font-size: 20px;
  }
  .search-bar input, .search-bar select {
    width: 300px;
    padding: 10px;
    border: 2px solid #b8860b;
    border-radius: 5px;
    font-size: 18px;
  }
  .search-bar button {
    padding: 10px 18px;
    background: #ffd700;
    border: none;
    font-size: 18px;
    border-radius: 5px;
    cursor: pointer;
  }
  .search-bar button:hover {
    background: #ffcc00;
  }

  .container {
    display: flex;
    flex-direction: column;
    gap: 20px;
    padding: 20px;
  }

  .event-card {
    display: flex;
    align-items: flex-start;
    background: #fffacd;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.25);
    text-decoration: none;
    color: black;
    transition: transform 0.2s;
    padding: 15px;
  }

  .event-card:hover {
    transform: scale(1.02);
    background: #fff5b7;
  }

  .event-card img {
    width: 200px;
    height: 140px;
    object-fit: cover;
    border-radius: 10px;
    margin-right: 20px;
  }

  .event-content {
    flex: 1;
  }

  .event-content h2 {
    font-size: 26px; /* Tiêu đề to, nổi bật */
    margin: 0 0 12px 0;
    color: #b8860b;
    font-weight: bold;
  }

  .event-content p {
    margin: 6px 0;
    font-size: 20px; /* chữ to để dễ đọc */
    color: #333;
  }

  .back-btn {
    display: inline-block;
    margin-left: 10px;
    padding: 8px 15px;
    background: #f08080;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 18px;
  }
  .back-btn:hover {
    background: #e06b6b;
  }
</style>


  </style>
</head>
<body>

<h1>🌸 Sự kiện & Lễ hội Khmer 🌸</h1>



<div class="search-bar">
  <form method="GET" style="display: flex; gap: 10px; justify-content: center; align-items: center;">
    <a href="../trangchu.php" class="back-btn">⬅ Quay lại</a>
    <input type="text" name="search" placeholder="Tìm kiếm sự kiện..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">🔍 Tìm</button>

    <!-- Dropdown chọn địa điểm -->
    <select name="diadiem" style="padding: 8px; border-radius: 5px; border: 2px solid #b8860b; font-size: 16px;">
      <option value="">-- Chọn địa điểm --</option>
      <?php foreach ($diaDiemList as $dd): ?>
        <option value="<?= htmlspecialchars($dd) ?>" <?= ($dd == $selectedDiaDiem) ? 'selected' : '' ?>>
          <?= htmlspecialchars($dd) ?>
        </option>
      <?php endforeach; ?>
    </select>

    
  </form>

  <div class="container">
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <a href="chitiet_sukien.php?id=<?= $row['id'] ?>" class="event-card">
        <img src="uploads/<?= htmlspecialchars($row['hinhanh'] ?? 'default.jpg') ?>" alt="Sự kiện">
        <div class="event-content">
          <h2><?= htmlspecialchars($row['tieude']) ?></h2>
          <p>📍 <?= htmlspecialchars($row['diadiem']) ?></p>
          <p>⏰ <?= date('d/m/Y H:i', strtotime($row['thoigian'])) ?></p>
        </div>
      </a>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center; color: red;">❌ Không tìm thấy sự kiện nào.</p>
  <?php endif; ?>
</div>


</div>






</body>
</html>
