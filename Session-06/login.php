<?php
declare(strict_types=1);

session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ' . (($_SESSION['user_role'] ?? '') === 'manager' ? 'manager.php' : 'dashboard.php'));
    exit;
}

require __DIR__ . '/schema.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $error = 'Your session expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        $statement = $pdo->prepare('SELECT id, name, email, password_hash, `role` FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: ' . ($user['role'] === 'manager' ? 'manager.php' : 'dashboard.php'));
            exit;
        }

        $error = 'The email or password is incorrect.';
    }
}

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Log In | Lecture Venue Finder</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />
  <script src="app.js" defer></script>
</head>
<body>
  <main class="page-wrapper">
    <section class="login-card">
      <header class="card-header">
        <div class="header-content">
          <div class="brand-row">
            <div class="brand-badge"><i class="fa-regular fa-building"></i></div>
            <span class="university-name">UNIVERSITY OF DODOMA</span>
          </div>
          <h1 class="app-title">Lecture Venue Finder</h1>
          <p class="app-subtitle">Find a free room, fast.</p>
        </div>
      </header>
      <div class="card-body">
        <h2 class="form-heading">Log in</h2>
        <?php if (isset($_GET['registered'])): ?>
          <p class="form-notice">Your account is ready. Log in to continue.</p>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
          <p class="form-server-error" role="alert"><?= $escape($error) ?></p>
        <?php endif; ?>
        <form action="login.php" method="POST" class="login-form" novalidate>
          <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>" />
          <div class="form-group">
            <label for="email">Email address</label>
            <div class="input-wrapper">
              <span class="input-icon-left"><i class="fa-regular fa-envelope"></i></span>
              <input type="email" id="email" name="email" placeholder="Enter your email" autocomplete="email" required />
            </div>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
              <span class="input-icon-left"><i class="fa-solid fa-lock"></i></span>
              <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="current-password" required />
              <button type="button" class="toggle-password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
            </div>
          </div>
          <button type="submit" class="btn-submit"><span>Log In</span><i class="fa-solid fa-arrow-right"></i></button>
        </form>
        <p class="auth-switch">Don't have an account? <a href="register.php">Create one</a></p>
      </div>
    </section>
  </main>
  <footer class="page-footer">
    <div class="footer-left"><strong>UDOM</strong> <span>/ University of Dodoma</span></div>
    <div class="footer-right">Lecture Venue Finder</div>
  </footer>
</body>
</html>
