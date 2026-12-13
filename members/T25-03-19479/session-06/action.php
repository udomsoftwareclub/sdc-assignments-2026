<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$existing = null;

// Load existing router if editing
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM routers WHERE id = ? AND user_id = ?');
    $stmt->execute([$editId, $_SESSION['user_id']]);
    $existing = $stmt->fetch();

    if (!$existing) {
        header('Location: dashboard.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postEditId = (int)($_POST['edit_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $block = trim($_POST['block'] ?? '');
    $speed = trim($_POST['speed'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $imagePath = $_POST['current_image'] ?? null;

    if ($title === '' || $block === '' || $speed === '' || $price === '') {
        $error = 'All router fields are required.';
    } else {
        // Optional image upload
        if (!empty($_FILES['router_image']['name'])) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = mime_content_type($_FILES['router_image']['tmp_name']);
            $fileSize = $_FILES['router_image']['size'];

            if (!in_array($fileType, $allowedTypes, true)) {
                $error = 'Only JPG, PNG, or WebP images are allowed.';
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $error = 'Image must be smaller than 2MB.';
            } else {
                $ext = pathinfo($_FILES['router_image']['name'], PATHINFO_EXTENSION);
                $safeName = uniqid('router_', true) . '.' . strtolower($ext);
                $destination = 'uploads/' . $safeName;

                if (move_uploaded_file($_FILES['router_image']['tmp_name'], $destination)) {
                    $imagePath = $destination;
                } else {
                    $error = 'Failed to save uploaded image.';
                }
            }
        }

        if ($error === '') {
            if ($postEditId > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE routers SET title = ?, block = ?, speed = ?, price = ?, image_path = ? WHERE id = ? AND user_id = ?'
                );
                $stmt->execute([$title, $block, $speed, $price, $imagePath, $postEditId, $_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO routers (user_id, title, block, speed, price, image_path) VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$_SESSION['user_id'], $title, $block, $speed, $price, $imagePath]);
            }

            header('Location: dashboard.php');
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
  <title>DormNet — <?= $existing ? 'Edit Router' : 'Register Router' ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a href="dashboard.php" class="back-button">&larr; Back</a>
    <a href="dashboard.php" class="brand">Dorm<span>Net</span></a>
  </header>

  <main class="purchase-container">
    <h1 class="page-title"><?= $existing ? 'Edit Router Listing' : 'Register Your Router' ?></h1>

    <?php if ($error): ?>
      <p class="error-msg" style="margin-bottom: 16px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="action.php" enctype="multipart/form-data">
      <input type="hidden" name="edit_id" value="<?= $existing ? (int)$existing['id'] : 0 ?>">
      <input type="hidden" name="current_image" value="<?= $existing ? htmlspecialchars($existing['image_path'] ?? '') : '' ?>">

      <div class="form-parts">
        <label for="title">Router / Hotspot Name (SSID)</label>
        <input type="text" id="title" name="title" value="<?= $existing ? htmlspecialchars($existing['title']) : '' ?>" placeholder="e.g., Room 12 — Fiber Fast" required>
      </div>

      <div class="form-parts">
        <label for="block">Dormitory Block</label>
        <select id="block" name="block" required>
          <option value="">Select block...</option>
          <?php foreach (['Block A', 'Block B', 'Block C'] as $b): ?>
            <option value="<?= $b ?>" <?= ($existing && $existing['block'] === $b) ? 'selected' : '' ?>><?= $b ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-parts">
        <label for="speed">Estimated Speed</label>
        <input type="text" id="speed" name="speed" value="<?= $existing ? htmlspecialchars($existing['speed']) : '' ?>" placeholder="e.g., Up to 20 Mbps" required>
      </div>

      <div class="form-parts">
        <label for="price">Bundle Price</label>
        <input type="text" id="price" name="price" value="<?= $existing ? htmlspecialchars($existing['price']) : '' ?>" placeholder="e.g., 500 TZS / 2 Hours" required>
      </div>

      <div class="form-parts">
        <label for="router_image">Router / Signal Photo (Optional, JPG/PNG, max 2MB)</label>
        <input type="file" id="router_image" name="router_image" accept="image/jpeg,image/png,image/webp">
      </div>

      <button type="submit" class="pay-button" style="margin-top: 16px;">
        <?= $existing ? 'Save Changes' : 'Publish Router' ?>
      </button>
      <a href="dashboard.php" class="cancel-button">Cancel</a>
    </form>
  </main>
</body>
</html>
