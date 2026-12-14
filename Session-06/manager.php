<?php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'manager') {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/schema.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$profileQuery = $pdo->prepare('SELECT profile_photo FROM users WHERE id = :id');
$profileQuery->execute(['id' => $_SESSION['user_id']]);
$profilePhoto = $profileQuery->fetchColumn();
$profileMessage = $_SESSION['profile_message'] ?? null;
unset($_SESSION['profile_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $_SESSION['manager_message'] = ['type' => 'error', 'text' => 'Your session expired. Please try again.'];
        header('Location: manager.php');
        exit;
    }

    $operation = (string) ($_POST['operation'] ?? '');
    if ($operation === 'delete') {
        $roomId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($roomId === false) {
            $_SESSION['manager_message'] = ['type' => 'error', 'text' => 'Select a valid room to delete.'];
        } else {
            $deleteRoom = $pdo->prepare('DELETE FROM room_detail WHERE id = :id');
            $deleteRoom->execute(['id' => $roomId]);
            $_SESSION['manager_message'] = $deleteRoom->rowCount() > 0
                ? ['type' => 'success', 'text' => 'Room deleted.']
                : ['type' => 'error', 'text' => 'The room was not found.'];
        }
    } elseif ($operation === 'add' || $operation === 'update') {
        $roomId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $room = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'college' => trim((string) ($_POST['college'] ?? '')),
            'building' => trim((string) ($_POST['building'] ?? '')),
            'capacity' => filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]),
            'facilities' => trim((string) ($_POST['facilities'] ?? '')),
            'status' => (string) ($_POST['status'] ?? ''),
            'currentUse' => trim((string) ($_POST['currentUse'] ?? '')),
        ];

        $validRoom = $room['name'] !== ''
            && strlen($room['name']) <= 100
            && $room['college'] !== ''
            && strlen($room['college']) <= 180
            && $room['building'] !== ''
            && strlen($room['building']) <= 120
            && $room['capacity'] !== false
            && $room['facilities'] !== ''
            && $room['status'] !== ''
            && in_array($room['status'], ['Available', 'In Use'], true)
            && $room['currentUse'] !== ''
            && strlen($room['currentUse']) <= 180;

        if ($operation === 'update' && $roomId === false) {
            $validRoom = false;
        }

        if (!$validRoom) {
            $_SESSION['manager_message'] = ['type' => 'error', 'text' => 'Enter valid values for every room field.'];
        } elseif ($operation === 'add') {
            $insertRoom = $pdo->prepare(
                'INSERT INTO room_detail (name, college, building, capacity, facilities, status, currentUse)
                 VALUES (:name, :college, :building, :capacity, :facilities, :status, :currentUse)'
            );
            $insertRoom->execute($room);
            $_SESSION['manager_message'] = ['type' => 'success', 'text' => 'Room added.'];
        } else {
            $room['id'] = $roomId;
            $updateRoom = $pdo->prepare(
                'UPDATE room_detail
                 SET name = :name, college = :college, building = :building, capacity = :capacity,
                     facilities = :facilities, status = :status, currentUse = :currentUse
                 WHERE id = :id'
            );
            $updateRoom->execute($room);
            if ($updateRoom->rowCount() > 0) {
                $_SESSION['manager_message'] = ['type' => 'success', 'text' => 'Room updated.'];
            } else {
                $roomExists = $pdo->prepare('SELECT 1 FROM room_detail WHERE id = :id');
                $roomExists->execute(['id' => $roomId]);
                $_SESSION['manager_message'] = $roomExists->fetchColumn()
                    ? ['type' => 'success', 'text' => 'Room information is unchanged.']
                    : ['type' => 'error', 'text' => 'The room was not found.'];
            }
        }
    } else {
        $_SESSION['manager_message'] = ['type' => 'error', 'text' => 'Unknown room operation.'];
    }

    header('Location: manager.php');
    exit;
}

$rooms = $pdo->query(
    'SELECT id, name, college, building, capacity, facilities, status, currentUse
     FROM room_detail ORDER BY name'
)->fetchAll();
$users = $pdo->query(
    'SELECT id, name, email, `role`, created_at FROM users ORDER BY created_at DESC'
)->fetchAll();
$message = $_SESSION['manager_message'] ?? null;
unset($_SESSION['manager_message']);
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$csrfToken = $escape($_SESSION['csrf_token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Room Manager | Lecture Venue Finder</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="landing.css" />
  <link rel="stylesheet" href="manager.css" />
  <script src="app.js" defer></script>
</head>
<body>
  <nav class="navbar">
    <div class="container nav-container">
      <a href="manager.php" class="brand">
        <div class="brand-badge"><i class="fa-regular fa-building"></i></div>
        <div class="brand-text">
          <span class="brand-uni">UNIVERSITY OF DODOMA</span>
          <span class="brand-app">Room Manager</span>
        </div>
      </a>
      <div class="nav-actions">
        <span><?= $escape((string) $_SESSION['user_name']) ?></span>
        <a href="logout.php" class="btn-primary">Log Out <i class="fa-solid fa-right-from-bracket"></i></a>
      </div>
    </div>
  </nav>

  <section class="profile-section container">
    <div class="profile-summary">
      <?php if (is_string($profilePhoto) && $profilePhoto !== ''): ?>
        <img class="profile-avatar" src="uploads/<?= $escape(basename($profilePhoto)) ?>" alt="Your profile photo" />
      <?php else: ?>
        <span class="profile-avatar profile-avatar-placeholder"><i class="fa-regular fa-user"></i></span>
      <?php endif; ?>
      <div>
        <h2>Your profile photo</h2>
        <p>Upload a JPEG, PNG, GIF, or WebP image up to 2 MB.</p>
        <?php if ($profileMessage): ?>
          <p class="profile-message <?= $profileMessage['type'] === 'success' ? 'success' : 'error' ?>" role="status"><?= $escape($profileMessage['text']) ?></p>
        <?php endif; ?>
      </div>
    </div>
    <form class="profile-upload-form" action="upload_profile.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>" />
      <input type="hidden" name="MAX_FILE_SIZE" value="2097152" />
      <label for="profile-photo">Choose image</label>
      <input type="file" id="profile-photo" name="profile_photo" accept="image/jpeg,image/png,image/gif,image/webp" required />
      <p class="profile-client-error" id="profile-upload-error" aria-live="polite"></p>
      <button type="submit" class="btn-primary">Upload photo</button>
    </form>
  </section>

  <main class="manager-page container">
    <header class="manager-heading">
      <div>
        <span class="section-eyebrow">ADMINISTRATION</span>
        <h1>Room management</h1>
        <p>Add rooms, update their details, remove rooms, and view registered users.</p>
      </div>
      <a class="btn-secondary" href="dashboard.php">View student dashboard</a>
    </header>

    <?php if ($message): ?>
      <p class="manager-message <?= $message['type'] === 'success' ? 'success' : 'error' ?>" role="status"><?= $escape($message['text']) ?></p>
    <?php endif; ?>

    <section class="manager-panel">
      <h2>Add a room</h2>
      <form method="POST" class="manager-form room-add-form">
        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>" />
        <input type="hidden" name="operation" value="add" />
        <label>Room name<input name="name" maxlength="100" required /></label>
        <label>College<input name="college" maxlength="180" required /></label>
        <label>Building<input name="building" maxlength="120" required /></label>
        <label>Capacity<input type="number" name="capacity" min="1" max="4294967295" required /></label>
        <label>Facilities<input name="facilities" required /></label>
        <label>Status<select name="status" required><option value="Available">Available</option><option value="In Use">In Use</option></select></label>
        <label>Current use<input name="currentUse" maxlength="180" value="Free" required /></label>
        <button type="submit" class="btn-primary">Add room</button>
      </form>
    </section>

    <section class="manager-panel">
      <div class="panel-heading">
        <h2>Rooms <span class="manager-count"><?= count($rooms) ?></span></h2>
      </div>
      <?php if ($rooms === []): ?>
        <p class="manager-empty">There are no rooms in the database.</p>
      <?php else: ?>
        <div class="managed-room-list">
          <?php foreach ($rooms as $room): ?>
            <article class="managed-room">
              <form method="POST" class="manager-form room-edit-form">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>" />
                <input type="hidden" name="operation" value="update" />
                <input type="hidden" name="id" value="<?= (int) $room['id'] ?>" />
                <label>Room name<input name="name" value="<?= $escape($room['name']) ?>" maxlength="100" required /></label>
                <label>College<input name="college" value="<?= $escape($room['college']) ?>" maxlength="180" required /></label>
                <label>Building<input name="building" value="<?= $escape($room['building']) ?>" maxlength="120" required /></label>
                <label>Capacity<input type="number" name="capacity" value="<?= (int) $room['capacity'] ?>" min="1" max="4294967295" required /></label>
                <label>Facilities<input name="facilities" value="<?= $escape($room['facilities']) ?>" required /></label>
                <label>Status<select name="status" required>
                  <option value="Available" <?= $room['status'] === 'Available' ? 'selected' : '' ?>>Available</option>
                  <option value="In Use" <?= $room['status'] === 'In Use' ? 'selected' : '' ?>>In Use</option>
                </select></label>
                <label>Current use<input name="currentUse" value="<?= $escape($room['currentUse']) ?>" maxlength="180" required /></label>
                <div class="room-form-actions">
                  <button type="submit" class="btn-primary">Save changes</button>
                  <a class="btn-secondary" href="action.php?id=<?= (int) $room['id'] ?>">View room</a>
                </div>
              </form>
              <form method="POST" class="room-delete-form" onsubmit="return confirm('Delete this room?')">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>" />
                <input type="hidden" name="operation" value="delete" />
                <input type="hidden" name="id" value="<?= (int) $room['id'] ?>" />
                <button type="submit" class="btn-delete"><i class="fa-solid fa-trash"></i> Delete</button>
              </form>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="manager-panel" id="users">
      <div class="panel-heading">
        <div><h2>Registered users</h2><p>Passwords are never shown.</p></div>
        <span class="manager-count"><?= count($users) ?> users</span>
      </div>
      <div class="users-table-wrap">
        <table class="users-table">
          <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
          <tbody>
            <?php foreach ($users as $user): ?>
              <tr>
                <td><?= (int) $user['id'] ?></td>
                <td><?= $escape($user['name']) ?></td>
                <td><?= $escape($user['email']) ?></td>
                <td><span class="role-badge <?= $user['role'] === 'manager' ? 'manager' : '' ?>"><?= $escape(ucfirst($user['role'])) ?></span></td>
                <td><?= $escape($user['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
