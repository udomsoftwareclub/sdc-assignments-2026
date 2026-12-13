<?php
require_once 'db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DormNet — Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a href="index.php" class="brand">Dorm<span>Net</span></a>
    <span class="nav-tagline">Affordable Wi-Fi in your dormitory block.</span>
  </header>

  <main class="main-center">
    <article class="form-card">
      <div class="welcome-card">
        <h1>Welcome back</h1>
        <p>Log in to manage or connect to dorm Wi-Fi.</p>
      </div>

      <?php if ($error != ""): ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <form method="POST" action="index.php">
        <div class="form-parts">
          <label for="email">Student Email</label>
          <input type="email" id="email" name="email" placeholder="amina@udom.ac.tz" required>
        </div>

        <div class="form-parts">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="btn-login">Log in</button>
        <p class="helper">Don't have an account? <a href="register.php">Create one</a></p>
      </form>
    </article>
  </main>
</body>
</html>
