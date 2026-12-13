<?php
require __DIR__ . '/auth.php';
require_login();
$uid = (int) $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$space = ['title' => '', 'location' => '', 'noise' => 'Quiet', 'seats' => 0, 'photo' => null];
if ($id) {
    // Only load the row if it belongs to the signed-in user.
    $stmt = $pdo->prepare('SELECT * FROM spaces WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $uid]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Space not found.');
    }
    $space = $row;
}
$oldPhoto = $space['photo'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $noise = $_POST['noise'] ?? '';
    $seats = (int) ($_POST['seats'] ?? 0);

    if ($title === '') $errors['title'] = 'Place name is required.';
    if ($location === '') $errors['location'] = 'Location is required.';
    if (!in_array($noise, ['Quiet', 'Moderate', 'Busy'], true)) $errors['noise'] = 'Choose a status.';
    if ($seats < 0) $errors['seats'] = 'Seats cannot be negative.';

    if (!$errors) {
        try {
            $photo = save_upload($_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
            if ($id) {
                $stmt = $pdo->prepare(
                    'UPDATE spaces SET title = ?, location = ?, noise = ?, seats = ?, photo = COALESCE(?, photo)
                     WHERE id = ? AND user_id = ?'
                );
                $stmt->execute([$title, $location, $noise, $seats, $photo, $id, $uid]);
                if ($photo && $oldPhoto) {
                    @unlink(__DIR__ . '/uploads/' . $oldPhoto);
                }
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO spaces (user_id, title, location, noise, seats, photo) VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$uid, $title, $location, $noise, $seats, $photo]);
            }
            header('Location: dashboard.php');
            exit;
        } catch (RuntimeException $ex) {
            $errors['photo'] = $ex->getMessage();
        }
    }
    // Keep what the user typed so the form is not wiped on error.
    $space = ['title' => $title, 'location' => $location, 'noise' => $noise, 'seats' => $seats, 'photo' => $oldPhoto];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $id ? 'Edit' : 'Report' ?> a space - Study Space Finder</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1><?= $id ? 'Edit space' : 'Report a space' ?></h1></header>
  <main>
    <form class="card" method="post" enctype="multipart/form-data"
          action="action.php<?= $id ? '?id=' . $id : '' ?>">
      <div class="field">
        <label for="title">Place name</label>
        <input id="title" name="title" type="text" required value="<?= e($space['title']) ?>">
        <?php if (isset($errors['title'])): ?><small class="error"><?= e($errors['title']) ?></small><?php endif; ?>
      </div>
      <div class="field">
        <label for="location">Location</label>
        <input id="location" name="location" type="text" required value="<?= e($space['location']) ?>">
        <?php if (isset($errors['location'])): ?><small class="error"><?= e($errors['location']) ?></small><?php endif; ?>
      </div>
      <div class="field">
        <label for="noise">Status</label>
        <select id="noise" name="noise" required>
          <?php foreach (['Quiet', 'Moderate', 'Busy'] as $opt): ?>
            <option <?= $space['noise'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['noise'])): ?><small class="error"><?= e($errors['noise']) ?></small><?php endif; ?>
      </div>
      <div class="field">
        <label for="seats">Number of seats</label>
        <input id="seats" name="seats" type="number" min="0" value="<?= e($space['seats']) ?>">
        <?php if (isset($errors['seats'])): ?><small class="error"><?= e($errors['seats']) ?></small><?php endif; ?>
      </div>
      <div class="field">
        <label for="photo">Photo (JPG, PNG or WEBP, max 2 MB)</label>
        <?php if ($space['photo']): ?>
          <img class="thumb" src="uploads/<?= e($space['photo']) ?>" alt="Current photo">
        <?php endif; ?>
        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
        <?php if (isset($errors['photo'])): ?><small class="error"><?= e($errors['photo']) ?></small><?php endif; ?>
      </div>
      <div class="row">
        <a class="btn btn-secondary" href="dashboard.php">Cancel</a>
        <button class="btn" type="submit">Submit</button>
      </div>
    </form>
  </main>
  <footer><p>UDOM-SDC</p></footer>
</body>
</html>
