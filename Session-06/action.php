<?php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/schema.php';

$roomId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$statement = $pdo->prepare(
    'SELECT id, name, college, building, capacity, facilities, status, currentUse
     FROM room_detail
     WHERE id = :id'
);
$statement->execute(['id' => $roomId ?: 0]);
$room = $statement->fetch();
if (!$room) {
    http_response_code(404);
}

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$isAvailable = $room && $room['status'] === 'Available';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $room ? $escape($room['name']) . ' | Room Details' : 'Room Not Found' ?> | Lecture Venue Finder</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="room_details.css" />
  <script src="app.js" defer></script>
</head>
<body>
  <header class="header">
    <div class="container header-inner">
      <div class="brand">
        <div class="brand-badge"><i class="fa-regular fa-building"></i></div>
        <div><h2>UNIVERSITY OF DODOMA</h2><p>Lecture Venue Finder</p></div>
      </div>
      <nav class="navigation">
        <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-table-columns"></i><span>Dashboard</span></a>
        <a href="logout.php" class="nav-link logout"><i class="fa-solid fa-right-from-bracket"></i><span>Log Out</span></a>
      </nav>
    </div>
  </header>

  <main class="action-container">
    <div class="room-card">
      <?php if ($room): ?>
        <section class="room-heading">
          <div class="heading-top">
            <span class="college-tag"><i class="fa-solid fa-location-dot"></i> <?= $escape($room['college']) ?></span>
            <span class="status <?= $isAvailable ? 'available' : 'occupied' ?>">
              <i class="fa-solid <?= $isAvailable ? 'fa-circle-check' : 'fa-circle-xmark' ?>"></i>
              STATUS: <?= $escape(strtoupper($room['status'])) ?>
            </span>
          </div>
          <h1><?= $escape($room['name']) ?></h1>
        </section>
        <div class="card-body">
          <section class="room-details">
            <article class="details-card">
              <div class="detail-item"><div class="detail-icon"><i class="fa-solid fa-layer-group"></i></div><div><span class="detail-label">BUILDING</span><p><?= $escape($room['building']) ?></p></div></div>
              <div class="detail-item"><div class="detail-icon"><i class="fa-solid fa-users"></i></div><div><span class="detail-label">CAPACITY</span><p><?= (int) $room['capacity'] ?> seats</p></div></div>
              <div class="detail-item"><div class="detail-icon"><i class="fa-solid fa-chalkboard-user"></i></div><div><span class="detail-label">FACILITIES</span><p><?= $escape($room['facilities']) ?></p></div></div>
              <div class="detail-item"><div class="detail-icon"><i class="fa-solid fa-door-open"></i></div><div><span class="detail-label">CURRENT USE</span><p><?= $escape($room['currentUse']) ?></p></div></div>
            </article>
          </section>
          <section class="action-buttons">
            <button type="button" class="btn" data-booking-button <?= $isAvailable ? '' : 'disabled' ?>>
              <i class="fa-solid fa-calendar-check"></i><span>Request Booking</span>
            </button>
            <a href="dashboard.php#room-search" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i><span>Back to Search</span></a>
          </section>
          <p class="notice"><i class="fa-solid fa-shield-halved"></i><span>Room status is managed and updated by campus security.</span></p>
        </div>
      <?php else: ?>
        <div class="card-body">
          <h1>Room not found</h1>
          <p>The requested room does not exist in the database.</p>
          <a href="dashboard.php" class="btn">Back to Dashboard</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <p><strong>UDOM</strong> <span>/ University of Dodoma</span></p>
      <p>Lecture Venue Finder</p>
    </div>
  </footer>
</body>
</html>
