
<?php
require_once "db.php";
require_once "auth.php";

require_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request!");
}

$user_id = $_SESSION['user_id'];
$points = isset($_POST['points']) ? (int) $_POST['points'] : 0;

if ($points < 0) {
    exit("Invalid score!");
}

try {

    $sql = "UPDATE users
            SET total_points = COALESCE(total_points, 0) + ?,
                games_played = COALESCE(games_played, 0) + 1
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$points, $user_id]);

    if ($stmt->rowCount() > 0) {
        echo "Score saved successfully!";
    } else {
        echo "User not found!";
    }

} catch (PDOException $e) {

    echo "Database Error: " . $e->getMessage();

}
?>
