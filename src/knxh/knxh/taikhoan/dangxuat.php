<?php
session_start();
include '../ketnoi/config.php';

if (isset($_SESSION['user_id'])) {
    unset($_SESSION['user_id']);
    unset($_SESSION['full_name']);
    unset($_SESSION['avatar']);
}

header("Location: ../index.php");
exit;
?>
