<?php
include '../ketnoi/config.php';
session_start();

$group_id = intval($_POST['group_id']);
$group_name = trim($_POST['group_name']);
$user_id = $_SESSION['user_id'];

// Lấy thông tin nhóm
$stmt = $conn->prepare("SELECT ngTao, avatar FROM nhom WHERE id = ?");
$stmt->bind_param("i", $group_id);
$stmt->execute();
$group = $stmt->get_result()->fetch_assoc();

if ($group['ngTao'] != $user_id) {
    die("<script>alert('❌ Bạn không có quyền chỉnh sửa nhóm này!'); history.back();</script>");
}

// Xử lý upload ảnh
$upload_dir = "../uploads/";
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

if (!empty($_FILES['group_avatar']['name'])) {
    $file_name = time() . '_' . basename($_FILES['group_avatar']['name']);
    $target_path = $upload_dir . $file_name;
    move_uploaded_file($_FILES['group_avatar']['tmp_name'], $target_path);
} else {
    $file_name = $group['avatar'];
}

// Cập nhật nhóm
$stmt = $conn->prepare("UPDATE nhom SET name = ?, avatar = ? WHERE id = ?");
$stmt->bind_param("ssi", $group_name, $file_name, $group_id);
$stmt->execute();
?>

<!-- Hiển thị modal thông báo -->
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Cập nhật nhóm</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background:#f9f9f9; display:flex; align-items:center; justify-content:center; height:100vh;">

<!-- Modal -->
<div class="modal fade show" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true" style="display:block; background-color: rgba(0,0,0,0.5);">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="successModalLabel">✅ Cập nhật thành công</h5>
      </div>
      <div class="modal-body">
        Thông tin nhóm đã được lưu lại thành công!
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" onclick="quayLai()">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
function quayLai() {
  window.location.href = '../trangchu.php?tab=tinnhan&active_tab=nhom';
}
</script>

</body>
</html>
