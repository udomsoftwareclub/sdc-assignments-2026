<?php
session_start();
require_once "db.php";

$message = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $message = "Email and password are required.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, name, email, password_hash
             FROM users WHERE email = ?"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            header("Location: dashboard.php");
            exit;
        }

        $message = "Invalid email or password.";
    }
} elseif (isset($_GET["registered"])) {
    $message = "Registration successful. You can now log in.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Food Point & Delivery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container auth-container">
        <h1>Food Point & Delivery</h1>
        <p class="intro">Order your favourite meals from UDOM food vendors.</p>

        <?php if ($message !== ""): ?>
            <p class="message<?= isset($_GET["registered"]) ? " success" : "" ?>">
                <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php endif; ?>

        <section id="login-section">
            <h2>Login</h2>

            <form method="POST" action="index.php">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars(trim($_POST["email"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                       required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Login</button>
            </form>

            <p class="switch-text">
                Don't have an account?
                <a href="register.php">Create an Account</a>
            </p>
        </section>
    </main>
</body>
</html>
