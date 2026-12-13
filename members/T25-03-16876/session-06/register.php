<?php
require __DIR__ . '/auth.php';

$errors = [];
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'That email is already registered.';
        }
    }
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Study Space Finder</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1>Create account</h1></header>
  <main>
    <form class="card" method="post" action="register.php">
      <?php foreach ($errors as $msg): ?><p class="notice bad"><?= e($msg) ?></p><?php endforeach; ?>
      <div class="field">
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" required value="<?= e($name) ?>">
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?= e($email) ?>">
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required minlength="6">
      </div>
      <div class="row">
        <a class="btn btn-secondary" href="index.php">Back to login</a>
        <button class="btn" type="submit">Register</button>
      </div>
    </form>
  </main>
  <footer><p>UDOM-SDC</p></footer>
</body>
</html>
