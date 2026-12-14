<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete") {

    $mealId = $_POST["meal_id"] ?? "";

    if (filter_var($mealId, FILTER_VALIDATE_INT)) {

        $deleteStmt = $pdo->prepare(
            "DELETE FROM meals WHERE id = ? AND user_id = ?"
        );

        $deleteStmt->execute([
            $mealId,
            $_SESSION["user_id"]
        ]);
    }

    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM meals WHERE user_id = ? ORDER BY created_at DESC"
);

$stmt->execute([$_SESSION["user_id"]]);

$meals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Food Point</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="container dashboard">

        <header class="topbar">
            <h1>Food Point & Delivery</h1>
            <a class="button" href="logout.php">Logout</a>
        </header>

        <div class="toolbar">
            <div>
                <h2>Welcome, <?= htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, "UTF-8") ?>!</h2>
                <p class="intro">Manage your meals below.</p>
            </div>
            <a class="button" href="action.php">Add New Meal</a>
        </div>

        <h2>Your Meals</h2>

        <?php if (count($meals) > 0): ?>

            <div class="meal-grid">
                <?php foreach ($meals as $meal): ?>

                    <section class="meal">
                        <h3>
                            <?= htmlspecialchars($meal["title"], ENT_QUOTES, "UTF-8") ?>
                        </h3>

                        <p class="price">
                            TZS <?= htmlspecialchars($meal["price"], ENT_QUOTES, "UTF-8") ?>
                        </p>

                        <p class="category">
                            <?= htmlspecialchars($meal["category"], ENT_QUOTES, "UTF-8") ?>
                        </p>

                        <div class="meal-actions">
                            <a class="button" href="action.php?id=<?= $meal["id"] ?>">Edit</a>

                            <form method="POST" action="dashboard.php">
                                <input type="hidden" name="meal_id" value="<?= $meal["id"] ?>">
                                <input type="hidden" name="action" value="delete">

                                <button type="submit" onclick="return confirm('Delete this meal?');">Delete</button>
                            </form>
                        </div>
                    </section>

                <?php endforeach; ?>
            </div>

        <?php else: ?>

            <p class="empty">You have not added any meals yet.</p>

        <?php endif; ?>

    </main>

</body>
</html>
