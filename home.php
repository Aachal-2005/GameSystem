
<?php
require_once "db.php";
require_once "auth.php";

$stmt = $pdo->query(
    "SELECT * FROM games WHERE status='active' ORDER BY id ASC"
);
$games = $stmt->fetchAll();

$icons = [
    "Subway Runner" => "🏃",
    "Temple Adventure" => "🏛️",
    "Candy Crush Puzzle" => "🍬",
    "Arrow Escape" => "🏹",
    "Car Racing" => "🏎️",
    "Carrom Board" => "🎯",
    "Chess Master" => "♟️",
    "Ludo Battle" => "🎲",
    "Bubble Shooter" => "🫧",
    "2048 Puzzle" => "🔢"
];
?>

<!DOCTYPE html>
<html>
<head>
<title>GameZone - Home</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    background:#f5f1ff;
    margin:0;
    font-family:Arial;
}

.nav {
    background:#24104e;
    padding:20px 6%;
}

.nav a {
    color:white;
    text-decoration:none;
}

.hero {
    background:linear-gradient(120deg,#37116e,#8950dc);
    color:white;
    padding:65px 20px;
    text-align:center;
}

.hero h1 {
    font-size:45px;
}

.hero p {
    font-size:18px;
}

.section {
    padding:35px 6%;
}

.game-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:22px;
}

.game-card {
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 20px #00000012;
    transition:.3s;
}

.game-card:hover {
    transform:translateY(-6px);
}

.game-image {
    height:145px;
    background:linear-gradient(135deg,#7543c7,#b18aef);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:65px;
}

.game-info {
    padding:18px;
}

.game-info h3 {
    color:#35156b;
}

.game-info p {
    color:#777;
    min-height:40px;
}

.play-btn {
    display:block;
    text-align:center;
    padding:11px;
    background:#673ab7;
    color:white;
    border-radius:8px;
    text-decoration:none;
}

.play-btn:hover {
    background:#432080;
}

.category {
    display:inline-block;
    background:#eee5ff;
    color:#6230a4;
    padding:5px 10px;
    border-radius:15px;
    font-size:12px;
}

footer {
    background:#24104e;
    color:white;
    text-align:center;
    padding:22px;
}

@media(max-width:600px) {
    .hero h1 {font-size:32px;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="nav">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px">

        <h2 style="color:white;margin:0">🎮 GameZone</h2>

        <div>
            <a href="home.php">Home</a>

            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" style="margin-left:15px">Dashboard</a>
                <a href="logout.php" style="margin-left:15px">Logout</a>
            <?php else: ?>
                <a href="login.php" style="margin-left:15px">Login</a>
                <a href="register.php" style="margin-left:15px">Register</a>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- HERO SECTION -->
<section class="hero">

    <h1>Welcome to GameZone 🎮</h1>

    <h2>Play Games. Challenge Friends. Have Fun!</h2>

    <p>
        Explore exciting games and enjoy your favourite gaming experience.
    </p>

    <a href="#games" class="play-btn"
       style="display:inline-block;padding:13px 30px">
       Explore Games
    </a>

</section>

<!-- GAMES SECTION -->
<section class="section" id="games">

    <h1 style="color:#35156b">Explore Our Games</h1>

    <p style="color:#777">
        Choose your favourite game and start playing!
    </p>

    <div class="game-grid">

        <?php foreach($games as $game): ?>

        <div class="game-card">

            <div class="game-image">

                <?php
                if(!empty($game['image'])):
                ?>
                    <img src="<?=htmlspecialchars($game['image'])?>"
                         style="width:100%;height:100%;object-fit:cover">
                <?php else: ?>
                    <?= $icons[$game['game_name']] ?? "🎮" ?>
                <?php endif; ?>

            </div>

            <div class="game-info">

                <span class="category">
                    <?=htmlspecialchars($game['game_category'])?>
                </span>

                <h3><?=htmlspecialchars($game['game_name'])?></h3>

                <p>
                    <?=htmlspecialchars($game['description'] ?? '')?>
                </p>

                <small>
                    Players:
                    <?=$game['min_players']?> -
                    <?=$game['max_players']?>
                </small>

                <br><br>

                <?php if(isset($_SESSION['user_id'])): ?>

                    <a href="play_game.php?id=<?=$game['id']?>"
                       class="play-btn">
                       Play Now →
                    </a>

                <?php else: ?>

                    <a href="login.php" class="play-btn">
                        Login to Play →
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</section>

<footer>
    <h3>🎮 GameZone</h3>
    <p>© 2026 GameZone. All Rights Reserved.</p>
</footer>

</body>
</html>
