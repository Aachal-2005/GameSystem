
<?php
require_once "auth.php";
require_login();
require_once "db.php";

// Get logged-in user details
$stmt = $pdo->prepare(
    "SELECT username, total_points, games_played
     FROM users WHERE id = ?"
);
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found!");
}

// Get all active games
$stmt = $pdo->query(
    "SELECT * FROM games
     WHERE status = 'active'
     ORDER BY id ASC"
);
$games = $stmt->fetchAll(PDO::FETCH_ASSOC);

$icons = [
    1 => "🏃",
    2 => "🏛️",
    3 => "🍬",
    4 => "🏹",
    5 => "🏎️",
    6 => "🎯",
    7 => "♟️",
    8 => "🎲",
    9 => "🫧",
    10 => "🔢"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - GameZone</title>

<link rel="stylesheet" href="style.css">

<style>
.dashboard-stats {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin: 25px 0;
}

.stat-box {
    flex: 1;
    min-width: 150px;
    background: #251d46;
    padding: 22px;
    border-radius: 12px;
    text-align: center;
}

.stat-box h2 {
    color: #b58aff;
    margin: 8px 0;
}

.game-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.game-card {
    background: #251d46;
    padding: 22px;
    border-radius: 14px;
    text-align: center;
}

.game-icon {
    font-size: 45px;
}

.game-card h3 {
    margin: 12px 0;
}

.game-card p {
    color: #ccc;
}

.play-btn {
    display: inline-block;
    padding: 11px 22px;
    background: #9657f5;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    margin-top: 10px;
}

.play-btn:hover {
    background: #7438d8;
}
</style>

</head>

<body>

<div class="nav">

    <div class="brand">🎮 GameZone</div>

    <div>
        Hi, <?= htmlspecialchars($user["username"]) ?>
        <a href="home.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

<div class="wrap">

    <div class="hero">

        <h1>Welcome to GameZone! 🎮</h1>

        <p>Choose your favourite game and start playing.</p>

    </div>

    <!-- Statistics -->

    <div class="dashboard-stats">

        <div class="stat-box">
            <h3>Total Points</h3>
            <h2><?= (int)$user["total_points"] ?></h2>
        </div>

        <div class="stat-box">
            <h3>Games Played</h3>
            <h2><?= (int)$user["games_played"] ?></h2>
        </div>

        <div class="stat-box">
            <h3>Available Games</h3>
            <h2><?= count($games) ?></h2>
        </div>

    </div>

    <h2>Explore Games</h2>

    <div class="game-grid">

        <?php foreach ($games as $game): ?>

        <div class="game-card">

            <div class="game-icon">
                <?= $icons[(int)$game["id"]] ?? "🎮" ?>
            </div>

            <h3>
                <?= htmlspecialchars($game["game_name"]) ?>
            </h3>

            <p>
                <?= htmlspecialchars($game["description"] ?? "") ?>
            </p>

            <p>
                Category:
                <?= htmlspecialchars($game["game_category"] ?? "General") ?>
            </p>

            <a class="play-btn"
               href="play_game.php?id=<?= (int)$game["id"] ?>">
                ▶ Play Now
            </a>

        </div>

        <?php endforeach; ?>

    </div>

</div>

<footer>
    GameZone · Play responsibly and enjoy!
</footer>

</body>
</html>
