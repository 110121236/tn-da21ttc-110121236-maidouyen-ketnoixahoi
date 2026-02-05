<?php 
session_start();
include '../../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../dangnhap.php");
    exit;
}
$user_id = $_SESSION['user_id'];

/* ===== LẤY DANH SÁCH NHÓM ===== */
$groups = [];
$stmt = $conn->prepare("
    SELECT g.id, g.name 
    FROM nhom g 
    JOIN group_members gm ON g.id = gm.group_id 
    WHERE gm.user_id = ?
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $groups[] = $row;
}

/* ===== LẤY TIN NHẮN NHÓM ===== */
$chat = [];
$group_id = null;

if (isset($_GET['group_id'])) {
    $group_id = (int)$_GET['group_id'];

    $stmt = $conn->prepare("
        SELECT gm.group_id, gm.sender_id, gm.message, gm.sent_at, u.full_name
        FROM group_messages gm
        JOIN users u ON gm.sender_id = u.id
        WHERE gm.group_id = ?
        ORDER BY gm.sent_at ASC
    ");
    $stmt->bind_param('i', $group_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $chat[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Nhóm Chat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {display:flex;background:#fff8e1}
.sidebar{width:260px;background:#fdd835;padding:10px}
.friend{background:#fff59d;padding:6px;border-radius:6px;margin-bottom:6px}
#chatbox{flex:1;padding:10px;background:#f0f4c3;display:flex;flex-direction:column}
#messages{flex:1;background:#fff;border:2px solid #c0ca33;padding:10px;overflow-y:auto}
.message{margin-bottom:8px;padding:6px;border-radius:6px;max-width:60%}
.me{margin-left:auto;background:#fff59d;text-align:right}
.other{background:#e6ee9c}
#input{display:flex;gap:6px;margin-top:10px}
</style>
</head>

<body>

<div class="sidebar">
    <a href="../../trangchu.php" class="btn btn-primary w-100 mb-2">⬅ Quay lại</a>
    <a href="../tinnhan.php" class="btn btn-info w-100 mb-2">Chat cá nhân</a>
    <a href="taonhom.php" class="btn btn-success w-100 mb-3">➕ Tạo nhóm</a>

    <?php foreach ($groups as $g): ?>
        <div class="friend">
            <a href="?group_id=<?= $g['id'] ?>">
                <?= htmlspecialchars($g['name']) ?>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div id="chatbox">
    <div id="messages">
        <?php if (!empty($chat)): ?>
            <?php foreach ($chat as $msg): ?>
                <div class="message <?= $msg['sender_id'] == $user_id ? 'me' : 'other' ?>">
                    <strong><?= htmlspecialchars($msg['full_name']) ?>:</strong><br>
                    <?= nl2br(htmlspecialchars($msg['message'])) ?><br>
                    <small><?= date('d/m/Y H:i', strtotime($msg['sent_at'])) ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Chọn nhóm để bắt đầu trò chuyện.</p>
        <?php endif; ?>
    </div>

    <?php if (!empty($group_id)): ?>
    <form id="input" method="post" action="guinhom.php">
        <textarea name="message" class="form-control" rows="2" required></textarea>
        <input type="hidden" name="group_id" value="<?= $group_id ?>">
        <button type="submit" class="btn btn-warning">Gửi</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
