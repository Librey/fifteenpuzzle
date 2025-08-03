<?php
require 'db.php';
session_start();
if ($_SESSION['role'] !== 'admin') { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['image_id'];
    $result = $conn->query("SELECT image_url FROM background_images WHERE image_id=$id")->fetch_assoc();
    unlink($result['image_url']); // remove file
    $conn->query("DELETE FROM background_images WHERE image_id=$id");
}
header("Location: admin.php");
exit;
?>
