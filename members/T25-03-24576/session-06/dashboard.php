 
<?php
session_start();
require "db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Get logged-in user's name
$userStmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$userStmt->execute([$user_id]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);

// Get clubs belonging to this user
$clubStmt = $pdo->prepare(
    "SELECT * FROM clubs WHERE user_id = ? ORDER BY created_at DESC"
);
$clubStmt->execute([$user_id]);
$clubs = $clubStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - UDOM ClubHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="dashboard-page">

    <header>
        <h1>
            Hello,
            <?= htmlspecialchars($user["name"] ?? "User") ?>!
        </h1>

        <p>Explore and manage your UDOM clubs.</p>
    </header>

    <div class="dashboard-actions">
        <a href="action.php" class="login-btn">
            + Create New Club
        </a>

        <a href="logout.php">Logout</a>
    </div>

    <section>
        <h2>My Clubs</h2>

        <input
            type="search"
            id="searchInput"
            placeholder="Search your clubs..."
        >

        <div id="clubList">

            <?php if (count($clubs) > 0): ?>

                <?php foreach ($clubs as $club): ?>

                    <article class="club-card">

                        <h3>
                            <?= htmlspecialchars($club["name"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($club["description"] ?? "") ?>
                        </p>

                        <p>
                            Members: <?= (int)$club["members"] ?>
                        </p>

                        <a href="edit.php?id=<?= (int)$club["id"] ?>">
                            Edit Club
                        </a>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p id="emptyMessage">
                    You have not created any clubs yet.
                </p>

            <?php endif; ?>

        </div>
    </section>

</main>

<script>
const searchInput = document.getElementById("searchInput");
const clubList = document.getElementById("clubList");

searchInput.addEventListener("input", function () {
    const searchValue = this.value.toLowerCase();

    const cards = clubList.querySelectorAll(".club-card");
    let visibleCount = 0;

    cards.forEach(function (card) {
        const text = card.textContent.toLowerCase();
        const matches = text.includes(searchValue);

        card.style.display = matches ? "" : "none";

        if (matches) {
            visibleCount++;
        }
    });

    let emptyMessage = document.getElementById("searchEmpty");

    if (!emptyMessage) {
        emptyMessage = document.createElement("p");
        emptyMessage.id = "searchEmpty";
        emptyMessage.textContent = "No clubs found.";
        clubList.appendChild(emptyMessage);
    }

    emptyMessage.hidden = visibleCount !== 0;
});
</script>

</body>
</html>
