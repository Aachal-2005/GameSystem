
<?php
require_once "db.php";
require_once "auth.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    // username column used instead of name
    $stmt = $pdo->prepare(
        "SELECT id, username, password FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = (int)$user["id"];
        $_SESSION["user_name"] = $user["username"];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Incorrect email or password.";
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - GameZone</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="auth">
    <div class="panel">

        <h1>Welcome back 👋</h1>
        <p class="muted">Login to continue playing.</p>

        <?php if($error): ?>
            <div class="notice">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post">

            <div class="field">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="field">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button class="btn" type="submit">Login</button>

        </form>

        <p>
            New user?
            <a href="register.php">Create account</a>
        </p>

    </div>
</div>

</body>
</html>
