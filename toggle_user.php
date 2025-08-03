<?php
require 'db.php';
session_start();
if ($_SESSION['role'] !== 'admin') { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];

    $status = $conn->query("SELECT is_active FROM users WHERE user_id=$user_id")->fetch_assoc()['is_active'];
    $new_status = !$status;

    $stmt = $conn->prepare("UPDATE users SET is_active=? WHERE user_id=?");
    $stmt->bind_param("ii", $new_status, $user_id);
    $stmt->execute();
}
header("Location: admin.php");
exit;
?>
