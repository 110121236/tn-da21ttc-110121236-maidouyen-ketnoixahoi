<?php
session_start();
include '../../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../dangnhap.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$thongbao = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten_nhom = trim($_POST['ten_nhom']);
    $thanh_vien = $_POST['thanh_vien'] ?? [];

    // Tạo nhóm mới
    $stmt = $conn->prepare("INSERT INTO nhom (name, ngTao) VALUES (?, ?)");
    $stmt->bind_param('si', $ten_nhom, $user_id);
    
    if ($stmt->execute()) {
        $group_id = $stmt->insert_id;

        // Thêm người tạo nhóm
        $conn->query("INSERT INTO group_members (group_id, user_id) VALUES ($group_id, $user_id)");

        // Thêm các thành viên được chọn
        foreach ($thanh_vien as $tv_id) {
            $tv_id = intval($tv_id);
            if ($tv_id != $user_id) {
                $conn->query("INSERT INTO group_members (group_id, user_id) VALUES ($group_id, $tv_id)");
            }
        }

        $thongbao = "✅ Nhóm đã được tạo thành công!";
    } else {
        $thongbao = "❌ Tạo nhóm thất bại. Vui lòng thử lại!";
    }
}

// Lấy danh sách người dùng khác để hiển thị chọn thành viên
// Lấy danh sách bạn bè đã kết bạn
$stmt = $conn->prepare("
    SELECT u.id, u.full_name
    FROM banbe b
    JOIN users u ON u.id = b.friend_id
    WHERE b.user_id = ? AND b.tinhTrang = 'accepted'
    UNION
    SELECT u.id, u.full_name
    FROM banbe b
    JOIN users u ON u.id = b.user_id
    WHERE b.friend_id = ? AND b.tinhTrang = 'accepted'
");
$stmt->bind_param('ii', $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tạo Nhóm Chat</title>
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
        .alert {
            text-align: center;
            margin-bottom: 15px;
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <a class="back-link" href="nhomchat.php">⬅ Quay lại nhóm chat</a>
    <form method="post">
        <h2>Tạo Nhóm Mới</h2>

        <?php if ($thongbao): ?>
            <div class="alert"><?= htmlspecialchars($thongbao) ?></div>
        <?php endif; ?>

        <label for="ten_nhom">Tên nhóm:</label>
        <input type="text" id="ten_nhom" name="ten_nhom" required>

        <label>Chọn thành viên:</label><br>
<?php foreach ($users as $user): ?>
    <label style="display: block; margin-bottom: 5px;">
        <input type="checkbox" name="thanh_vien[]" value="<?= $user['id'] ?>">
        <?= htmlspecialchars($user['full_name']) ?>
    </label>
<?php endforeach; ?>

        </select>

        <button type="submit">Tạo nhóm</button>
    </form>
</body>
</html>
