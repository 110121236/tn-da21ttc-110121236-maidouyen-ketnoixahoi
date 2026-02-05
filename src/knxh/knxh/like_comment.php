<?php
session_start();
include 'ketnoi/config.php';

$userId = $_SESSION['user_id'] ?? 0;
$action = $_POST['action'] ?? '';
$postId = intval($_POST['post_id'] ?? 0);

if (!$userId || !$postId) {
    echo json_encode(["error" => "Dữ liệu không hợp lệ"]);
    exit;
}

if ($action === "like") {
    // Toggle like
    $check = $conn->prepare("SELECT 1 FROM like_post WHERE user_id=? AND post_id=?");
    $check->bind_param("ii", $userId, $postId);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $conn->query("DELETE FROM like_post WHERE user_id=$userId AND post_id=$postId");
    } else {
        $stmt = $conn->prepare("INSERT INTO like_post(user_id, post_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $userId, $postId);
        $stmt->execute();
    }

    $count = $conn->query("SELECT COUNT(*) AS total FROM like_post WHERE post_id=$postId")->fetch_assoc()['total'];
    echo json_encode(["likes" => $count]);
}

if ($action === "comment") {
    $content = trim($_POST['content'] ?? '');
    if ($content !== '') {
        $stmt = $conn->prepare("INSERT INTO comments(user_id, post_id, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $userId, $postId, $content);
        $stmt->execute();
    }

    // Lấy lại danh sách bình luận
    $result = $conn->query("SELECT c.content, c.created_at, u.full_name, u.avatar 
                            FROM comments c JOIN users u ON c.user_id=u.id 
                            WHERE c.post_id=$postId ORDER BY c.created_at DESC");
    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }

    echo json_encode($comments);
}
?>
