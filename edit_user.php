<?php
require 'db.php';
session_start();

if ($_SESSION['role'] !== 'admin') { 
    header("Location: login.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id']) && !isset($_POST['update'])) {
    // Show edit form
    $user_id = $_POST['user_id'];
    $stmt = $conn->prepare("SELECT username, email FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>
    <div class="container">
        <h2>Edit User</h2>
        <form method="POST">
            <input type="hidden" name="user_id" value="<?= $user_id ?>">
            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" required><br>
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required><br>
            <label>New Password (optional):</label>
            <input type="password" name="password" placeholder="Leave blank to keep existing"><br>
            <button type="submit" name="update">Save Changes</button>
        </form>
        <br>
        <a href="admin.php">Cancel</a>
    </div>
</body>
</html>
<?php
} elseif (isset($_POST['update'])) {
    // Update user details
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password_hash=? WHERE user_id=?");
        $stmt->bind_param("sssi", $username, $email, $hashed, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE user_id=?");
        $stmt->bind_param("ssi", $username, $email, $user_id);
    }
    $stmt->execute();

    header("Location: admin.php");
    exit;
}
?>
