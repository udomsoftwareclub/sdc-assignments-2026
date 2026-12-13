<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// For delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deletedId = (int)$_POST['delete_id'];
    $stmt = $pdo->prepare('DELETE FROM routers WHERE id = ? AND user_id = ?');
    $stmt->execute([$deletedId, $_SESSION['user_id']]);
    header('Location: dashboard.php');
    exit;
}

// For search
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $pdo->prepare(
        'SELECT routers.*, users.name AS owner_name
         FROM routers
         JOIN users ON routers.user_id = users.id
         WHERE routers.title LIKE ? OR routers.block LIKE ?
         ORDER BY routers.created_at DESC'
    );
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query(
        'SELECT routers.*, users.name AS owner_name
         FROM routers
         JOIN users ON routers.user_id = users.id
         ORDER BY routers.created_at DESC'
    );
}
$routers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DormNet — Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a href="dashboard.php" class="brand">Dorm<span>Net</span></a>
    <div style="display: flex; gap: 16px; align-items: center;">
      <span>Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="logout.php" class="back-button">Logout</a>
    </div>
  </header>

  <main class="container">
    <section class="status-banner" style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;">
      <div>
        <p class="small-title">CAMPUS HOTSPOT MARKETPLACE</p>
        <h3>Browse or Register Dormitory Wi-Fi Routers</h3>
      </div>
      <a href="action.php" class="btn btn-sm">+ Add New Router</a>
    </section>

    <form method="GET" action="dashboard.php" class="search-bar-wrap" style="display: flex; gap: 8px;">
      <input type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by router name or block (e.g., Block A)...">
      <button type="submit" class="btn btn-sm">Search</button>
    </form>

    <?php if (empty($routers)): ?>
      <div class="state-box">
        <p>No routers found. Click "+ Add New Router" to list your hotspot!</p>
      </div>
    <?php else: ?>
      <div class="card-row">
        <?php foreach ($routers as $router): ?>
          <article class="router-card">
            <?php if (!empty($router['image_path'])): ?>
              <img src="<?= htmlspecialchars($router['image_path']) ?>" alt="Router photo" style="height: 160px; width: 100%; object-fit: cover; border-radius: 8px;">
            <?php endif; ?>

            <div class="card-header">
              <h3><?= htmlspecialchars($router['title']) ?></h3>
              <span class="signal strong"><?= htmlspecialchars($router['block']) ?></span>
            </div>

            <p class="router-meta">Speed: <?= htmlspecialchars($router['speed']) ?> · Host: <?= htmlspecialchars($router['owner_name']) ?></p>
            <p class="price-tag">Rate: <?= htmlspecialchars($router['price']) ?></p>

            <?php if ((int)$router['user_id'] === (int)$_SESSION['user_id']): ?>
              <div style="display: flex; gap: 8px; margin-top: 8px;">
                <a href="action.php?edit=<?= (int)$router['id'] ?>" class="btn btn-sm" style="background-color: var(--navy); flex: 1;">Edit</a>
                <form method="POST" action="dashboard.php" style="flex: 1;" onsubmit="return confirm('Delete this router?');">
                  <input type="hidden" name="delete_id" value="<?= (int)$router['id'] ?>">
                  <button type="submit" class="btn btn-sm" style="background-color: #DC2626; width: 100%;">Delete</button>
                </form>
              </div>
            <?php else: ?>
              <a href="action.php?connect=<?= (int)$router['id'] ?>" class="buy-button">Buy Bundle</a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <p>&copy; 2026 DormNet · UDOM-SDC</p>
  </footer>
</body>
</html>
