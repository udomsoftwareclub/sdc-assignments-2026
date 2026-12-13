<?php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['user_id'])) {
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

$rooms = $pdo->query(
    'SELECT id, name, college, building, capacity, facilities, status, currentUse
     FROM room_detail
     ORDER BY college, building, name'
)->fetchAll();

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$availableRooms = array_slice($rooms, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lecture Venue Finder - University of Dodoma</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="landing.css" />
  <script src="app.js" defer></script>
</head>
<body>
  <nav class="navbar">
    <div class="container nav-container">
      <a href="dashboard.php" class="brand">
        <div class="brand-badge"><i class="fa-regular fa-building"></i></div>
        <div class="brand-text">
          <span class="brand-uni">UNIVERSITY OF DODOMA</span>
          <span class="brand-app">Lecture Venue Finder</span>
        </div>
      </a>
      <div class="nav-links"><a href="#workflow">How It Works</a></div>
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
      <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>" />
      <input type="hidden" name="MAX_FILE_SIZE" value="2097152" />
      <label for="profile-photo">Choose image</label>
      <input type="file" id="profile-photo" name="profile_photo" accept="image/jpeg,image/png,image/gif,image/webp" required />
      <p class="profile-client-error" id="profile-upload-error" aria-live="polite"></p>
      <button type="submit" class="btn-primary">Upload photo</button>
    </form>
  </section>

  <header class="hero">
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-pill"><i class="fa-solid fa-location-dot"></i><span>UDOM Campus Room Availability</span></div>
        <h1 class="hero-title">Find a free lecture room at UDOM, <span>fast.</span></h1>
        <p class="hero-description">Check room occupancy, seating capacity, and building locations for private study and group discussions.</p>
        <div class="hero-trust">
          <span><i class="fa-solid fa-circle-check"></i> Live Occupancy Updates</span>
          <span><i class="fa-solid fa-circle-check"></i> Search by Building</span>
          <span><i class="fa-solid fa-circle-check"></i> Room Details from Database</span>
        </div>
      </div>
      <div class="hero-preview">
        <div class="preview-card">
          <div class="preview-header">
            <div class="preview-header-top">
              <span class="preview-tag">CAMPUS ROOM PREVIEW</span>
              <span class="preview-live-dot"><i class="fa-solid fa-circle"></i> Database</span>
            </div>
            <h3>Lecture Rooms</h3>
            <p>Room status and capacity</p>
          </div>
          <div class="preview-body">
            <?php foreach ($availableRooms as $room): ?>
              <?php $isAvailable = $room['status'] === 'Available'; ?>
              <a class="room-row" href="action.php?id=<?= (int) $room['id'] ?>">
                <div class="room-info">
                  <div class="room-icon <?= $isAvailable ? 'free' : 'occupied' ?>">
                    <i class="fa-solid <?= $isAvailable ? 'fa-door-open' : 'fa-door-closed' ?>"></i>
                  </div>
                  <div>
                    <h4><?= $escape($room['name']) ?> — <?= $escape($room['building']) ?></h4>
                    <span><i class="fa-solid fa-users"></i> Capacity: <?= (int) $room['capacity'] ?> Seats</span>
                  </div>
                </div>
                <span class="status-badge <?= $isAvailable ? 'available' : 'occupied' ?>"><?= $escape($room['status']) ?></span>
              </a>
            <?php endforeach; ?>
            <?php if ($rooms === []): ?>
              <p>No rooms have been added to the room database yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="section room-search-section" id="room-search">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">ROOM DIRECTORY</span>
        <h2>Search lecture rooms</h2>
        <p>Search by room, building, college, facilities, or availability.</p>
      </div>
      <label class="room-search-field" for="room-search-input">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" id="room-search-input" placeholder="Try “CIVE”, “LRB”, or “Available”" autocomplete="off" />
      </label>
      <p class="room-search-count" id="room-search-count" aria-live="polite"></p>
      <div class="room-search-results" id="room-search-results" aria-live="polite">
        <?php foreach ($rooms as $room): ?>
          <?php $isAvailable = $room['status'] === 'Available'; ?>
          <a class="room-search-card" href="action.php?id=<?= (int) $room['id'] ?>"
             data-search="<?= $escape(implode(' ', [$room['name'], $room['building'], $room['college'], $room['facilities'], $room['status'], $room['currentUse']])) ?>">
            <div class="room-search-info">
              <h3><?= $escape($room['name']) ?></h3>
              <p><?= $escape($room['building']) ?> · <?= $escape($room['college']) ?></p>
              <p><?= (int) $room['capacity'] ?> seats · <?= $escape($room['facilities']) ?></p>
            </div>
            <span class="status-badge <?= $isAvailable ? 'available' : 'occupied' ?>"><?= $escape($room['status']) ?></span>
          </a>
        <?php endforeach; ?>
        <?php if ($rooms === []): ?>
          <p class="room-search-empty">No rooms are available yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section id="workflow" class="section section-white">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">USER FLOW</span>
        <h2>How it works</h2>
        <p>Find a room and check its latest details.</p>
      </div>
      <div class="flow-grid">
        <div class="flow-card">
          <div class="flow-header"><i class="fa-solid fa-graduation-cap"></i><h3>Student &amp; Group Rep Flow</h3></div>
          <ol class="flow-steps">
            <li><span class="step-num">1</span><div><strong>Search Rooms</strong><p>Filter rooms by building, college, capacity, or availability.</p></div></li>
            <li><span class="step-num">2</span><div><strong>Inspect Room Details</strong><p>Check facilities, location, and current occupancy.</p></div></li>
            <li><span class="step-num">3</span><div><strong>Choose an Available Room</strong><p>Visit a room that is marked available.</p></div></li>
          </ol>
        </div>
        <div class="flow-card">
          <div class="flow-header slate"><i class="fa-solid fa-user-shield"></i><h3>Room Status</h3></div>
          <ol class="flow-steps">
            <li><span class="step-num">1</span><div><strong>Check the Database</strong><p>Room information is read directly from the venue database.</p></div></li>
            <li><span class="step-num">2</span><div><strong>Confirm Availability</strong><p>Review the latest saved use and status before choosing a room.</p></div></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <footer class="page-footer">
    <div class="container footer-inner">
      <div class="footer-left"><strong>UDOM</strong> <span>/ University of Dodoma</span></div>
      <div class="footer-right">Lecture Venue Finder</div>
    </div>
  </footer>
</body>
</html>
