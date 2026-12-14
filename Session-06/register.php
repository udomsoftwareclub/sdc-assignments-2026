<?php
declare(strict_types=1);

session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require __DIR__ . '/schema.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $error = 'Your session expired. Please try again.';
    } elseif (strlen($name) < 2 || strlen($name) > 100) {
        $error = 'Name must be between 2 and 100 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'The passwords do not match.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');

        try {
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password_hash' => $passwordHash,
            ]);
            header('Location: login.php?registered=1');
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            $error = 'An account with this email already exists.';
        }
    }
}

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account | Lecture Venue Finder</title>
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
          <p class="app-subtitle">Create your account.</p>
        </div>
      </header>
      <div class="card-body">
        <h2 class="form-heading">Register</h2>
        <?php if ($error !== ''): ?>
          <p class="form-server-error" role="alert"><?= $escape($error) ?></p>
        <?php endif; ?>
        <form action="register.php" method="POST" class="register-form" novalidate>
          <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>" />
          <div class="form-group">
            <label for="name">Full name</label>
            <div class="input-wrapper">
              <span class="input-icon-left"><i class="fa-regular fa-user"></i></span>
              <input type="text" id="name" name="name" value="<?= $escape($name) ?>" placeholder="Enter your full name" autocomplete="name" maxlength="100" required />
            </div>
          </div>
          <div class="form-group">
            <label for="email">Email address</label>
            <div class="input-wrapper">
              <span class="input-icon-left"><i class="fa-regular fa-envelope"></i></span>
              <input type="email" id="email" name="email" value="<?= $escape($email) ?>" placeholder="Enter your email" autocomplete="email" maxlength="254" required />
            </div>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
              <span class="input-icon-left"><i class="fa-solid fa-lock"></i></span>
              <input type="password" id="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" minlength="8" required />
              <button type="button" class="toggle-password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
            </div>
          </div>
          <div class="form-group">
            <label for="confirm-password">Confirm password</label>
            <div class="input-wrapper">
              <span class="input-icon-left"><i class="fa-solid fa-lock"></i></span>
              <input type="password" id="confirm-password" name="confirm_password" placeholder="Re-enter your password" autocomplete="new-password" minlength="8" required />
            </div>
          </div>
          <button type="submit" class="btn-submit"><span>Create Account</span><i class="fa-solid fa-arrow-right"></i></button>
        </form>
        <p class="auth-switch">Already registered? <a href="login.php">Log in</a></p>
      </div>
    </section>
  </main>
  <footer class="page-footer">
    <div class="footer-left"><strong>UDOM</strong> <span>/ University of Dodoma</span></div>
    <div class="footer-right">Lecture Venue Finder</div>
  </footer>
</body>
</html>
