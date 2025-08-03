<?php
session_start();
require 'db.php';

// Restrict access to admins only
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Determine active tab (default: users)
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f4f4; }
        .top-bar { background: #3498db; color: white; padding: 10px; display: flex; justify-content: space-between; align-items: center; }
        .top-bar a { color: white; margin-left: 15px; text-decoration: none; font-weight: bold; }
        .container { width: 90%; margin: 20px auto; }
        nav { margin-bottom: 20px; }
        nav a button { margin: 5px; padding: 10px; background: #3498db; color: white; border: none; cursor: pointer; border-radius: 5px; }
        nav a button:hover { background: #217dbb; }
        section { display: none; }
        section.active { display: block; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #3498db; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        form { margin-top: 15px; }
    </style>
</head>
<body>
    <div class="top-bar">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
        <div>
            <a href="index.php">Go to Puzzle</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <nav>
            <a href="admin.php?tab=users"><button>User Management</button></a>
            <a href="admin.php?tab=backgrounds"><button>Background Images</button></a>
            <a href="admin.php?tab=stats"><button>Game Statistics</button></a>
        </nav>

        <!-- User Management Section -->
        <section id="users" class="<?= $tab === 'users' ? 'active' : '' ?>">
            <h2>User Management</h2>
            <?php
            $users = $conn->query("SELECT user_id, username, email, role, is_active, registration_date FROM users");
            ?>
            <table>
                <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr>
                <?php while ($user = $users->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $user['user_id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= $user['role'] ?></td>
                        <td><?= $user['is_active'] ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <form action="edit_user.php" method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                <button type="submit">Edit</button>
                            </form>
                            <form action="toggle_user.php" method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                <button type="submit"><?= $user['is_active'] ? 'Deactivate' : 'Activate' ?></button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </section>

        <!-- Background Image Management Section -->
        <section id="backgrounds" class="<?= $tab === 'backgrounds' ? 'active' : '' ?>">
            <h2>Background Image Management</h2>
            <?php
            $backgrounds = $conn->query("SELECT * FROM background_images");
            ?>
            <form action="upload_background.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="image_name" placeholder="Image Name" required>
                <input type="file" name="background_image" accept=".png,.jpg,.jpeg" required>
                <button type="submit">Upload</button>
            </form>
            <table>
                <tr><th>ID</th><th>Name</th><th>URL</th><th>Status</th><th>Actions</th></tr>
                <?php while ($bg = $backgrounds->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $bg['image_id'] ?></td>
                        <td><?= htmlspecialchars($bg['image_name']) ?></td>
                        <td><?= htmlspecialchars($bg['image_url']) ?></td>
                        <td><?= $bg['is_active'] ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <form action="edit_background.php" method="POST" style="display:inline;">
                                <input type="hidden" name="image_id" value="<?= $bg['image_id'] ?>">
                                <button type="submit">Edit</button>
                            </form>
                            <form action="delete_background.php" method="POST" style="display:inline;">
                                <input type="hidden" name="image_id" value="<?= $bg['image_id'] ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </section>

        <!-- Game Statistics Section -->
        <section id="stats" class="<?= $tab === 'stats' ? 'active' : '' ?>">
            <h2>Game Statistics</h2>
            <?php
            $stats = $conn->query("SELECT COUNT(*) AS total_games, AVG(time_taken_seconds) AS avg_time FROM game_stats")->fetch_assoc();
            ?>
            <p><strong>Total Games Played:</strong> <?= $stats['total_games'] ?></p>
            <p><strong>Average Completion Time:</strong> <?= round($stats['avg_time'], 2) ?> seconds</p>
            <h3>Top Players</h3>
            <?php
            $topPlayers = $conn->query("SELECT u.username, COUNT(*) AS games_played, MIN(g.time_taken_seconds) AS best_time
                            FROM game_stats g
                            JOIN users u ON g.user_id = u.user_id
                            GROUP BY u.username
                            ORDER BY best_time ASC
                            LIMIT 10");

            ?>
            <table>
                <tr><th>Username</th><th>Games Played</th><th>Best Time (s)</th></tr>
                <?php while ($player = $topPlayers->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($player['username']) ?></td>
                        <td><?= $player['games_played'] ?></td>
                        <td><?= $player['best_time'] ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>
    </div>
</body>
</html>
