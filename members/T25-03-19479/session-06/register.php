<?php
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($name == "" || $email == "" || strlen($password) < 6) {
        $error = "Please enter your name, email, and password (at least 6 characters).";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "This email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;

            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DormNet — Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a href="index.php" class="brand">Dorm<span>Net</span></a>
    <span class="nav-tagline">Peer-to-Peer Dorm Wi-Fi</span>
  </header>

  <main class="main-center">
    <article class="form-card">
      <div class="welcome-card">
        <h1>Create Account</h1>
        <p>Sign up to list your router or connect to DormNet Wi-Fi.</p>
      </div>

      <?php if ($error != ""): ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <form method="POST" action="register.php">
        <div class="form-parts">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" placeholder="e.g., Amina Mwacha" required>
        </div>

        <div class="form-parts">
          <label for="email">Student Email</label>
          <input type="email" id="email" name="email" placeholder="amina@udom.ac.tz" required>
        </div>

        <div class="form-parts">
          <label for="password">Password (min 6 characters)</label>
          <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn-login">Register</button>
        <p class="helper">Already have an account? <a href="index.php">Log in here</a></p>
      </form>
    </article>
  </main>
</body>
</html>
