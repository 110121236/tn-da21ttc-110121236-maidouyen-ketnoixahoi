<?php
session_start();
include '../../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../dangnhap.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$thongbao = "";

// Lấy danh sách nhóm mà user đã tạo
$stmt = $conn->prepare("SELECT id, name FROM nhom WHERE ngTao = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$nhom_result = $stmt->get_result();
$nhom_list = $nhom_result->fetch_all(MYSQLI_ASSOC);

// Lấy danh sách tất cả user (trừ mình)
$stmt = $conn->prepare("SELECT id, full_name FROM users WHERE id != ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$users = $user_result->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_id = intval($_POST['nhom_id']);
    $thanh_vien = $_POST['thanh_vien'] ?? [];

    foreach ($thanh_vien as $tv_id) {
        $tv_id = intval($tv_id);

        // Kiểm tra nếu chưa có mới thêm vào
        $check = $conn->prepare("SELECT * FROM group_members WHERE group_id = ? AND user_id = ?");
        $check->bind_param("ii", $group_id, $tv_id);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows == 0) {
            $stmt = $conn->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $group_id, $tv_id);
            $stmt->execute();
        }
    }

    $thongbao = "Thêm thành viên thành công!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm thành viên vào nhóm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fffde7;
            padding: 20px;
        }
        form {
            background-color: #f0f4c3;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
        }
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 2px solid #c0ca33;
            border-radius: 5px;
            background-color: #ffffff;
        }
        button {
            background-color: #c0ca33;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #afb42b;
        }
        h2 {
            text-align: center;
            color: #33691e;
        }
        .alert {
            text-align: center;
            margin-bottom: 15px;
            color: green;
        }
        .back-link {
            display: block;
            margin-bottom: 20px;
            text-align: center;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <a class="back-link" href="nhomchat.php">⬅ Quay lại nhóm chat</a>

    <form method="post">
        <h2>Thêm thành viên vào nhóm</h2>

        <?php if ($thongbao): ?>
            <div class="alert"><?= htmlspecialchars($thongbao) ?></div>
        <?php endif; ?>

        <label>Chọn nhóm:</label>
        <select name="nhom_id" required>
            <?php foreach ($nhom_list as $nhom): ?>
                <option value="<?= $nhom['id'] ?>"><?= htmlspecialchars($nhom['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Chọn thành viên cần thêm:</label>
        <select name="thanh_vien[]" multiple size="6">
            <?php foreach ($users as $user): ?>
                <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['full_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Thêm thành viên</button>
    </form>
</body>
</html>
