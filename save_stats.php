<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $moves = $_POST['moves'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $stmt = $conn->prepare("INSERT INTO game_stats (user_id, puzzle_size, time_taken_seconds, moves_count, win_status, game_date) VALUES (?, '4x4', ?, ?, 1, NOW())");
        $stmt->bind_param("iii", $user['user_id'], $time, $moves);
        if ($stmt->execute()) {
            echo "Stats saved successfully!";
        } else {
            echo "Error saving stats.";
        }
    } else {
        echo "User not found.";
    }
} else {
    echo "Unauthorized or invalid request.";
}
?>
