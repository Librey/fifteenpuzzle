<?php
require 'db.php';
session_start();

if ($_SESSION['role'] !== 'admin') { 
    header("Location: login.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_id']) && !isset($_POST['update'])) {
    // Show edit form
    $image_id = $_POST['image_id'];
    $stmt = $conn->prepare("SELECT image_name FROM background_images WHERE image_id=?");
    $stmt->bind_param("i", $image_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $image = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Background Image</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>
    <div class="container">
        <h2>Edit Background Image</h2>
        <form method="POST">
            <input type="hidden" name="image_id" value="<?= $image_id ?>">
            <label>Image Name:</label>
            <input type="text" name="image_name" value="<?= htmlspecialchars($image['image_name']); ?>" required><br>
            <button type="submit" name="update">Save Changes</button>
        </form>
        <br>
        <a href="admin.php?tab=backgrounds">Cancel</a>
    </div>
</body>
</html>
<?php
} elseif (isset($_POST['update'])) {
    // Process update
    $image_id = $_POST['image_id'];
    $image_name = $_POST['image_name'];

    $stmt = $conn->prepare("UPDATE background_images SET image_name=? WHERE image_id=?");
    $stmt->bind_param("si", $image_name, $image_id);
    $stmt->execute();

    header("Location: admin.php?tab=backgrounds");
    exit;
}
?>
