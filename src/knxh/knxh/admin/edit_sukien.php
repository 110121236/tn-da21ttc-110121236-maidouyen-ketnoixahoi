<?php
include '../ketnoi/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Không tìm thấy ID sự kiện.");
}
$id = intval($_GET['id']);

$sql = "SELECT * FROM sukien WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    die("Sự kiện không tồn tại.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tieude = $_POST['tieude'];
    $mota = $_POST['mota'];
    $thoigian = $_POST['thoigian'];
    $diadiem = $_POST['diadiem'];
    $loai_sukien = $_POST['loai_sukien'];
    $tinh = $_POST['tinh'];

    $hinhanh = $event['hinhanh'];
    if (!empty($_FILES['hinhanh']['name'])) {
        $uploadDir = "uploads/";
        $uploadFile = $uploadDir . basename($_FILES['hinhanh']['name']);
        if (move_uploaded_file($_FILES['hinhanh']['tmp_name'], $uploadFile)) {
            $hinhanh = $uploadFile;
        }
    }

    $updateSql = "UPDATE sukien SET tieude=?, mota=?, thoigian=?, diadiem=?, hinhanh=?, loai_sukien=?, tinh=? WHERE id=?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("sssssssi", $tieude, $mota, $thoigian, $diadiem, $hinhanh, $loai_sukien, $tinh, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href='admin.php';</script>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sự kiện</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #f9f871, #a1ffce);
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            color: #2d572c;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #333;
            font-size: 15px;
        }
        input[type="text"],
        input[type="datetime-local"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            margin-top: 6px;
            margin-bottom: 15px;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }
        input:focus, textarea:focus {
            border-color: #28a745;
            outline: none;
        }
        button {
            background: linear-gradient(to right, #28a745, #218838);
            color: white;
            padding: 12px 20px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: block;
            margin: 0 auto;
            transition: background 0.3s ease;
        }
        button:hover {
            background: linear-gradient(to right, #218838, #1e7e34);
        }
        .image-preview {
            text-align: center;
            margin-bottom: 15px;
        }
        .image-preview img {
            max-width: 200px;
            border-radius: 10px;
            border: 2px solid #ccc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏ Sửa thông tin sự kiện</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Tiêu đề</label>
            <input type="text" name="tieude" value="<?= htmlspecialchars($event['tieude']) ?>" required>

            <label>Mô tả</label>
            <textarea name="mota" rows="5"><?= htmlspecialchars($event['mota']) ?></textarea>

            <label>Thời gian</label>
            <input type="datetime-local" name="thoigian" value="<?= date('Y-m-d\TH:i', strtotime($event['thoigian'])) ?>">

            <label>Địa điểm</label>
            <input type="text" name="diadiem" value="<?= htmlspecialchars($event['diadiem']) ?>">

            <label>Loại sự kiện</label>
            <input type="text" name="loai_sukien" value="<?= htmlspecialchars($event['loai_sukien']) ?>">

            <label>Tỉnh</label>
            <input type="text" name="tinh" value="<?= htmlspecialchars($event['tinh']) ?>">

            <label>Hình ảnh</label>
            <div class="image-preview">
                <?php if (!empty($event['hinhanh'])): ?>
                    <img src="<?= $event['hinhanh'] ?>" alt="Hình sự kiện">
                <?php else: ?>
                    <p>Chưa có hình ảnh</p>
                <?php endif; ?>
            </div>
            <input type="file" name="hinhanh">

            <button type="submit">💾 Cập nhật sự kiện</button>
        </form>
    </div>
</body>
</html>
