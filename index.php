<?php
session_start();
require 'db.php'; // ✅ Include DB connection

// Redirect users who aren't logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get logged-in user's ID
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$userResult = $stmt->get_result()->fetch_assoc();
$user_id = $userResult['user_id'];

// Fetch user's preferred background (if any)
$prefQuery = $conn->prepare("
    SELECT b.image_id, b.image_url 
    FROM user_preferences p
    JOIN background_images b ON p.preferred_background_image_id = b.image_id
    WHERE p.user_id = ?
");
$prefQuery->bind_param("i", $user_id);
$prefQuery->execute();
$prefResult = $prefQuery->get_result()->fetch_assoc();
$defaultBgId = $prefResult['image_id'] ?? null;

// Fetch all active backgrounds
$bgResult = $conn->query("SELECT image_id, image_name, image_url FROM background_images WHERE is_active = TRUE");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fifteen Puzzle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Fifteen Puzzle</h1>

    <!-- Welcome message and logout link -->
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    <a href="logout.php" style="display:inline-block; margin-bottom: 15px;">Logout</a>

    <div class="controls">
        <label for="background">Background:</label>
        <select id="background">
            <?php while ($bg = $bgResult->fetch_assoc()) { ?>
                <option value="<?= htmlspecialchars($bg['image_url']); ?>"
                        data-id="<?= htmlspecialchars($bg['image_id']); ?>"
                        <?= ($bg['image_id'] == $defaultBgId) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($bg['image_name']); ?>
                </option>
            <?php } ?>
        </select>
        <button id="shuffle">Shuffle</button>
        <span id="moves">Moves: 0</span>
        <span id="timer">Time: 0s</span>
    </div>

    <div id="puzzle"></div>

    <div id="endGameOverlay" class="hidden">
        <div class="popup">
            <h2>🎉 You Solved It!</h2>
            <p id="result"></p>
            <button onclick="location.reload()">Play Again</button>
        </div>
    </div>

    <footer>
        <p>Click tiles adjacent to the blank space to move them.</p>
    </footer>

    <script src="fifteen.js"></script>
    <script>
        // Save background preference when changed
        document.getElementById("background").addEventListener("change", function() {
            const selectedOption = this.options[this.selectedIndex];
            const bgId = selectedOption.getAttribute("data-id");

            fetch("save_preference.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `background_id=${bgId}`
            });
        });
    </script>
</body>
</html>
