<?php
require_once "auth.php"; require_login(); require_once "db.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $allowed=["Tic Tac Toe","Rock Paper Scissors","Number Guess","Quick Quiz","Memory Match"];
    $game=$_POST["game"]??""; $score=(int)($_POST["score"]??0);
    if (in_array($game,$allowed,true)) {
        $score=max(0,min(10000,$score));
        $stmt=$pdo->prepare("INSERT INTO scores(user_id,game_name,score) VALUES(?,?,?)");
        $stmt->execute([$_SESSION["user_id"],$game,$score]);
    }
}
header("Location: dashboard.php"); exit;
?>