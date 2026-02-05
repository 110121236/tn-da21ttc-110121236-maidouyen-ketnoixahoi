<?php 
session_start();
include '../ketnoi/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../dangnhap.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$friends = [];
$stmt = $conn->prepare("
    SELECT u.id, u.full_name, u.avatar
    FROM banbe f
    JOIN users u ON u.id = f.friend_id
    WHERE f.user_id = ? AND f.tinhTrang = 'accepted'
    UNION
    SELECT u.id, u.full_name, u.avatar
    FROM banbe f
    JOIN users u ON u.id = f.user_id
    WHERE f.friend_id = ? AND f.tinhTrang = 'accepted'
");

$stmt->bind_param('ii', $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $friends[] = $row;
}


$chat = [];
if (isset($_GET['friend_id'])) {
    $friend_id = intval($_GET['friend_id']);
    $stmt = $conn->prepare("SELECT * FROM tinnhan WHERE (ngGui_id = ? AND ngNhan_id = ?) OR (ngGui_id = ? AND ngNhan_id = ?) ORDER BY ngayGui ASC");
    $stmt->bind_param('iiii', $user_id, $friend_id, $friend_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $chat[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chat với bạn bè</title>
    <style>
    body { 
            display: flex; 
            font-family: sans-serif; 
            background-color: #fff8e1; 
            position: relative; }
   .button-group {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin: 20px 0;
}
.back-button {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    background-color: #007bff;
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 16px;
    white-space: nowrap; /* giữ nội dung trên một dòng */
    margin-right: 10px;
}

.back-button span {
    display: inline;
    margin-left: 8px; 
        margin-left: 8px;
    vertical-align: middle;
}
        #back-button:hover { 
            background: linear-gradient(45deg, #afb42b, #fbc02d); 
            transform: scale(1.05); }
        #back-button span { 
            margin-left: 8px; 
            margin-left: 8px;
    vertical-align: middle;
    display: inline;
        }
        #friends { 
            width: 250px; 
            border-right: 3px solid #c0ca33; 
            padding: 10px; 
            background-color: #fdd835; }
        #chatbox { 
            flex: 1; 
            padding: 10px; 
            display: flex; 
            flex-direction: column; 
            background-color: #f0f4c3; }
        #messages { 
            flex: 1; 
            border: 2px solid #c0ca33; 
            padding: 10px; 
            overflow-y: scroll; 
            background-color: #ffffff; }
        #input { 
            display: flex; 
            margin-top: 10px; }
        #input textarea { 
            flex: 1; 
            border: 2px solid #c0ca33; 
            border-radius: 5px; 
            padding: 5px; }
        #input button { 
            background-color: #c0ca33; 
            color: white; 
            border: none;
             padding: 10px 15px; 
             border-radius: 5px; 
             cursor: pointer; }
        #input button:hover { 
            background-color: #afb42b; }
        .friend {  
            display: flex;  
            align-items: center;  
            margin-bottom: 10px; 
            background-color: #fff59d;  
            padding: 5px; 
            border-radius: 5px; }
        .friend img {  
            width: 40px; 
            height: 40px; 
            border-radius: 50%; 
            margin-right: 10px; 
            border: 2px solid #c0ca33; }
        .friend a { 
            text-decoration: none; 
            color: #33691e; 
            font-weight: bold; }
        .friend a:hover { 
            text-decoration: underline; }
        .message { 
            margin-bottom: 5px; 
            padding: 5px; 
            border-radius: 5px; 
            max-width: 60%; }
        .me { 
            text-align: right; 
            color: #33691e; 
            background-color: #fff59d; 
            margin-left: auto; }
        .message:not(.me) { 
            background-color: #e6ee9c; 
            color: #33691e; }
        .search-box {
    display: flex;
    justify-content: center;
    margin: 0 10px 20px 10px;
}

.search-box input {
    width: 100%;
    padding: 10px 12px;
    font-size: 16px;
    border: 2px solid #c0ca33;
    border-radius: 8px;
    background-color: #fffde7;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
}

    </style>
</head>

<script>
function searchFriends() {
    var input = document.getElementById('searchInput');
    var filter = input.value.toLowerCase();
    var friends = document.querySelectorAll('.friend');

    friends.forEach(function(friend) {
        var name = friend.textContent || friend.innerText;
        friend.style.display = name.toLowerCase().includes(filter) ? "" : "none";
    });
}
</script>

<body>
   <div class="sidebar">
        <div class="button-group">
            <a class="back-button" href="../trangchu.php">⬅ <span>Quay lại</span></a>
            <a class="back-button" href="nhom/nhomchat.php"><span>Tin nhắn nhóm</span></a>
        </div>
        <div class="search-box">
    <input type="text" id="searchInput" placeholder="Tìm bạn bè..." onkeyup="searchFriends()">
</div>

        <?php foreach ($friends as $f): ?>
            <div class="friend">
                <img src="../uploads/<?= htmlspecialchars(!empty($f['avatar']) ? $f['avatar'] : 'default-avatar.jpg') ?>" 
     alt="avatar" 
     style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #c0ca33;">

                <a href="?friend_id=<?= $f['id'] ?>"> <?= htmlspecialchars($f['full_name']) ?> </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="chatbox">
        <div id="messages">
            <?php if (!empty($chat)): ?>
                <?php foreach ($chat as $msg): ?>
                    <div class="message <?= $msg['ngGui_id'] == $user_id ? 'me' : '' ?>">
                        <?= htmlspecialchars($msg['noiDung']) ?> <br>
                        <small><?= $msg['ngayGui'] ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Chọn bạn để bắt đầu trò chuyện.</p>
            <?php endif; ?>
        </div>

        <?php if (isset($friend_id)): ?>
        <form id="input" method="post" action="guitn.php">
            <textarea name="message" rows="2" required></textarea>
            <input type="hidden" name="friend_id" value="<?= $friend_id ?>">
            <button type="submit">Gửi</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
