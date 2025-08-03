<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $bg_id = $_POST['background_id']; // Background ID from dropdown

    // Get user ID
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $user_id = $result['user_id'];

    // Insert or update user preference
    $stmt = $conn->prepare("
        INSERT INTO user_preferences (user_id, preferred_background_image_id)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE preferred_background_image_id = VALUES(preferred_background_image_id)
    ");
    $stmt->bind_param("ii", $user_id, $bg_id);
    $stmt->execute();

    echo "Preference saved successfully!";
}
?>
