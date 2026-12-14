 <?php
session_start();
require_once "db.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$success = "";
$mode = $_POST["mode"] ?? "login";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($mode === "register") {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($name === "" || $email === "" || $password === "") {
            $error = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Enter a valid email address.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkStmt->execute([$email]);

            if ($checkStmt->fetch()) {
                $error = "Email is already registered.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insertStmt = $pdo->prepare(
                    "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)"
                );
                $insertStmt->execute([$name, $email, $hash]);
                $success = "Account created! You can log in now.";
                $mode = "login";
            }
        }
    } else {
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($email === "" || $password === "") {
            $error = "Email and password are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Enter a valid email address.";
        } else {
            $stmt = $pdo->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = (int) $user["id"];
                $_SESSION["user_name"] = $user["name"];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UDOM ClubHub - Account</title>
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
            <h2><?php echo $mode === "register" ? "Create Account" : "Welcome to ClubHub"; ?></h2>
            <p>Your UDOM club platform</p>
        </section>

        <?php if ($error !== ""): ?>
            <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($success !== ""): ?>
            <p class="success-text"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <?php if ($mode === "register"): ?>
            <form id="authForm" method="POST" action="index.php" novalidate>
                <input type="hidden" name="mode" value="register">

                <div class="input-box form-border">
                    <span>👤</span>
                    <input type="text" id="nameInput" name="name" placeholder="Full Name" required>
                </div>
                <p id="nameErr" class="error-text"></p>

                <div class="input-box form-border">
                    <span>✉</span>
                    <input type="email" id="emailInput" name="email" placeholder="Email (e.g. john@udom.ac.tz)" required>
                </div>
                <p id="emailErr" class="error-text"></p>

                <div class="input-box form-border">
                    <span>🔒</span>
                    <input type="password" id="passwordInput" name="password" placeholder="Password (min 6 chars)" required>
                </div>
                <p id="passwordErr" class="error-text"></p>

                <button type="submit" class="login-btn">Register</button>
            </form>

            <h2 class="or">OR</h2>

            <form method="POST" action="index.php">
                <input type="hidden" name="mode" value="login">
                <button type="submit" class="create-account">Back to Login</button>
            </form>
        <?php else: ?>
            <form id="authForm" method="POST" action="index.php" novalidate>
                <input type="hidden" name="mode" value="login">

                <div class="input-box form-border">
                    <span>✉</span>
                    <input type="email" id="emailInput" name="email" placeholder="Email" required>
                </div>
                <p id="emailErr" class="error-text"></p>

                <div class="input-box form-border">
                    <span>🔒</span>
                    <input type="password" id="passwordInput" name="password" placeholder="Password" required>
                </div>
                <p id="passwordErr" class="error-text"></p>

                <button type="submit" class="login-btn">Login</button>
            </form>

            <h2 class="or">OR</h2>

            <form method="POST" action="index.php">
                <input type="hidden" name="mode" value="register">
                <button type="submit" class="create-account">Create Account</button>
            </form>
        <?php endif; ?>

    </main>

</body>
</html>