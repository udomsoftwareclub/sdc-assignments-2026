 <?php
session_start();
require_once "db.php";

if (empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];
$userName = $_SESSION["user_name"] ?? "Member";

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete") {
    $clubId = (int) ($_POST["id"] ?? 0);

    if ($clubId > 0) {
        $fileStmt = $pdo->prepare("SELECT attachment FROM clubs WHERE id = ? AND user_id = ?");
        $fileStmt->execute([$clubId, $userId]);
        $row = $fileStmt->fetch();

        $delStmt = $pdo->prepare("DELETE FROM clubs WHERE id = ? AND user_id = ?");
        $delStmt->execute([$clubId, $userId]);

        if ($row && !empty($row["attachment"])) {
            $path = __DIR__ . "/uploads/" . basename($row["attachment"]);
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    header("Location: dashboard.php");
    exit;
}

$search = trim($_GET["q"] ?? "");

if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = $pdo->prepare(
        "SELECT id, icon, name, description, members, attachment
         FROM clubs
         WHERE user_id = ? AND (name LIKE ? OR description LIKE ?)
         ORDER BY id DESC"
    );
    $stmt->execute([$userId, $like, $like]);
} else {
    $stmt = $pdo->prepare(
        "SELECT id, icon, name, description, members, attachment
         FROM clubs
         WHERE user_id = ?
         ORDER BY id DESC"
    );
    $stmt->execute([$userId]);
}

$clubs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubHub Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>

    <main class="dashboard-page">

        <header class="dashboard-header">
            <h2>🎓 ClubHub</h2>
            <a href="logout.php" class="logout-small">Logout</a>
        </header>

        <section class="greeting">
            <h1>Hello <?php echo htmlspecialchars($userName); ?></h1>
            <p>Your clubs at UDOM</p>
        </section>

        <form method="GET" action="dashboard.php" class="search-box">
            <span>🔍</span>
            <input
                type="search"
                id="searchInput"
                name="q"
                value="<?php echo htmlspecialchars($search); ?>"
                placeholder="Search my clubs...."
            >
        </form>

        <section class="available-clubs">

            <div class="section-heading">
                <h3>My clubs (<?php echo count($clubs); ?>)</h3>
                <a href="action.php">+ Add Club</a>
            </div>

            <?php if (count($clubs) === 0): ?>
                <p class="status-text">No clubs found. Click "+ Add Club" to create one.</p>
            <?php else: ?>
                <?php foreach ($clubs as $club): ?>
                    <div class="club-card">
                        <div class="club-image"><?php echo htmlspecialchars($club["icon"]); ?></div>
                        <div class="club-info">
                            <h2><?php echo htmlspecialchars($club["name"]); ?></h2>
                            <p><?php echo htmlspecialchars($club["description"]); ?></p>
                            <p><?php echo htmlspecialchars((string) $club["members"]); ?> members</p>
                            <?php if (!empty($club["attachment"])): ?>
                                <p>
                                    <a href="uploads/<?php echo htmlspecialchars($club["attachment"]); ?>" target="_blank">
                                        View file
                                    </a>
                                </p>
                            <?php endif; ?>
                            <div class="card-actions">
                                <a href="action.php?id=<?php echo (int) $club["id"]; ?>" class="edit-link">Edit</a>
                                <form method="POST" action="dashboard.php" class="inline-form">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int) $club["id"]; ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>

        <nav class="bottom-nav">
            <a href="dashboard.php">🏠<br>Home</a>
            <a href="action.php">➕<br>Add</a>
            <a href="logout.php">🚪<br>Logout</a>
        </nav>

    </main>

</body>
</html>