 <?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password_hash"])) {

        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid email or password";
    }
}
?>
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UDOM ClubHub</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>

    <main class="login-page">

        <div class="logo">
            <div class="cap">🎓</div>
            <h1>ClubHub</h1>
            <p>Connect.Join.Grow</p>
        </div>

        <section class="welcome">
            <h2>Welcome to ClubHub</h2>
            <p>Your UDOM club platform</p>
        </section>

        <form id="loginForm" action="index.php" method = "POST" novalidate>

            <div class="input-box">
                <span>✉</span>
                <input type="text" name = "email" id="loginEmail" placeholder="Email or StudentID" required>
            </div>
            <p id="emailerror" class="error-text"></p>

            <div class="input-box">
                <span>🔒</span>
                <input type="password" name = "password" id="loginPassword" placeholder="Password" required>
            </div>
            <p id="passworderror" class="error-text"></p>

            <button type="submit" class="login-btn">Login</button>

        </form>

        <h2 class="or">OR</h2>

        <a href = "register.php"  class="create-account">
            Create Account
        </a>

    </main>

</body>
</html>