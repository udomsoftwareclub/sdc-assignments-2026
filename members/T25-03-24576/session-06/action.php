 
<?php
session_start();
require "db.php";

// Protect page: user must login first
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $venue = trim($_POST["venue"] ?? "");
    $user_id = $_SESSION["user_id"];

    if ($title === "") {
        $error = "Club name is required.";
    } elseif ($venue === "") {
        $error = "Club description is required.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO clubs (user_id, name, description)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$user_id, $title, $venue]);

            header("Location: dashboard.php?success=created");
            exit;

        } catch (PDOException $e) {
            $error = "Unable to create club. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Club - UDOM ClubHub</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>

<body>

<main class="club-details">

    <h1>Create New Club</h1>
    <p>Add a new club to UDOM ClubHub.</p>

    <?php if ($error !== ""): ?>
        <p class="error-text">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form id="actionForm" action="action.php" method="POST" novalidate>

        <div class="input-box">
            <input
                type="text"
                name="title"
                id="actionTitle"
                placeholder="Club Name"
                required
            >
        </div>

        <p id="titleerror" class="error-text"></p>

        <div class="input-box">
            <textarea
                name="venue"
                id="actionVenue"
                placeholder="Club Description"
                required
            ></textarea>
        </div>

        <p id="venueerror" class="error-text"></p>

        <button type="submit" class="login-btn">
            Create Club
        </button>

    </form>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>

</main>

</body>
</html>
