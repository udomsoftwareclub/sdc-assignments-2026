<?php
require __DIR__ . '/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Wrong email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Study Space Finder</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1>Study Space Finder</h1><p>Find a place to study on campus.</p></header>
  <main>
    <form class="card" method="post" action="index.php">
      <?php if ($error): ?><p class="notice bad"><?= e($error) ?></p><?php endif; ?>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required minlength="6">
      </div>
      <button class="btn" type="submit">Login</button>
    </form>
    <p>No account yet? <a href="register.php">Register</a></p>
  </main>
  <footer><p>UDOM-SDC</p></footer>
</body>
</html>
