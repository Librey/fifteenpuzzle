<?php
require 'db.php';
session_start();

if ($_SESSION['role'] !== 'admin') { 
    header("Location: login.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['image_name'];
    $file = $_FILES['background_image'];

    // Absolute path to uploads folder on the server
    $targetDir = __DIR__ . "/uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $filename = basename($file['name']);
    $targetFile = $targetDir . $filename;       // Server file path
    $dbPath = "uploads/" . $filename;           // Relative path for DB (web use)

    // Debugging output
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Upload error code: " . $file['error']);
    }
    if ($file['size'] > 2000000) { // Limit to ~2MB
        die("File too large! Must be under 2MB.");
    }

    // Move file to server directory
    if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
        die("File upload failed! Could not move file. Target: $targetFile");
    }

    // Insert record into DB
    $stmt = $conn->prepare("INSERT INTO background_images (image_name, image_url, is_active) VALUES (?, ?, 1)");
    $stmt->bind_param("ss", $name, $dbPath);
    $stmt->execute();

    // Redirect back to Background Images tab
    header("Location: admin.php?tab=backgrounds");
    exit;
}
?>
