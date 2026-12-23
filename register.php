<?php
require_once "db.php";
require_once "auth.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Enter a name, valid email and password (minimum 6 characters).";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            $_SESSION["user_id"] = (int)$pdo->lastInsertId();
            $_SESSION["user_name"] = $name;
            header("Location: dashboard.php"); exit;
        } catch (PDOException $e) { $error = "This email is already registered."; }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account</title><link rel="stylesheet" href="style.css"></head><body>
<div class="auth"><div class="panel"><h1>Create account</h1><p class="muted">Join the GameZone and play five mini games.</p>
<?php if($error): ?><div class="notice"><?=htmlspecialchars($error)?></div><?php endif; ?>
<form method="post"><div class="field"><label>Full name</label><input name="name" required maxlength="100"></div><div class="field"><label>Email</label><input type="email" name="email" required></div><div class="field"><label>Password</label><input type="password" name="password" minlength="6" required></div><button class="btn">Register</button></form>
<p>Already registered? <a href="login.php">Login</a></p></div></div></body></html>