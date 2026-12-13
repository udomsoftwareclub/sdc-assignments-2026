<?php
require __DIR__ . '/auth.php';
require_login();
$uid = (int) $_SESSION['user_id'];

$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';
$stmt = $pdo->prepare(
    'SELECT id, title, location, noise, seats, photo FROM spaces
     WHERE user_id = ? AND (title LIKE ? OR location LIKE ?)
     ORDER BY created_at DESC'
);
$stmt->execute([$uid, $like, $like]);
$spaces = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Study Space Finder</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <nav class="row">
      <h1>Dashboard</h1>
      <a class="btn btn-secondary" href="logout.php">Logout</a>
    </nav>
  </header>
  <main>
    <form method="get" action="dashboard.php" class="field">
      <label for="q">Search my spaces</label>
      <div class="row">
        <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Name or location">
        <button class="btn" type="submit">Search</button>
      </div>
    </form>

    <?php if (!$spaces): ?>
      <p class="notice">No spaces yet. Use "Report a space" to add one.</p>
    <?php endif; ?>

    <section class="cards">
      <?php foreach ($spaces as $s): ?>
        <article class="card">
          <?php if ($s['photo']): ?>
            <img class="thumb" src="uploads/<?= e($s['photo']) ?>" alt="Photo of <?= e($s['title']) ?>">
          <?php endif; ?>
          <h2><?= e($s['title']) ?></h2>
          <p class="meta">Location: <?= e($s['location']) ?></p>
          <p class="meta"><?= e($s['noise']) ?> · <?= e($s['seats']) ?> seats</p>
          <div class="actions">
            <a class="btn btn-secondary" href="action.php?id=<?= (int) $s['id'] ?>">Edit</a>
            <form class="inline" method="post" action="delete.php"
                  onsubmit="return confirm('Delete this space?');">
              <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
              <button class="btn btn-danger" type="submit">Delete</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </section>

    <p><a class="btn" href="action.php">Report a space</a></p>
  </main>
  <footer><p>UDOM-SDC</p></footer>
</body>
</html>
