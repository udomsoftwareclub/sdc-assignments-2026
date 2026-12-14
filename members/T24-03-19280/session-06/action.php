<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$message = "";
$meal = [
    "title" => "",
    "price" => "",
    "category" => ""
];

$mealId = $_GET["id"] ?? $_POST["id"] ?? null;

if ($mealId !== null) {
    $stmt = $pdo->prepare(
        "SELECT * FROM meals WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([$mealId, $_SESSION["user_id"]]);
    $existingMeal = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$existingMeal) {
        die("Meal not found or you are not allowed to edit it.");
    }

    $meal = $existingMeal;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $category = trim($_POST["category"] ?? "");

    if ($title === "" || $price === "" || $category === "") {
        $message = "Please fill in all fields.";

    } elseif (!is_numeric($price) || $price <= 0) {
        $message = "Please enter a valid price.";

    } else {

        if ($mealId !== null) {

            $stmt = $pdo->prepare(
                "UPDATE meals
                 SET title = ?, price = ?, category = ?
                 WHERE id = ? AND user_id = ?"
            );

            $stmt->execute([
                $title,
                $price,
                $category,
                $mealId,
                $_SESSION["user_id"]
            ]);

        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO meals (user_id, title, price, category)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $_SESSION["user_id"],
                $title,
                $price,
                $category
            ]);
        }

        header("Location: dashboard.php");
        exit;
    }

    $meal["title"] = $title;
    $meal["price"] = $price;
    $meal["category"] = $category;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $mealId !== null ? "Edit Meal" : "Add Meal" ?> - Food Point</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="container form-page">

        <h1><?= $mealId !== null ? "Edit Meal" : "Add New Meal" ?></h1>

        <?php if ($message !== ""): ?>
            <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <form method="POST" action="action.php<?= $mealId !== null ? "?id=" . urlencode((string)$mealId) : "" ?>">

            <?php if ($mealId !== null): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$mealId, ENT_QUOTES, "UTF-8") ?>">
            <?php endif; ?>

            <label for="title">Meal Name</label>
            <input
                type="text"
                id="title"
                name="title"
                value="<?= htmlspecialchars($meal["title"], ENT_QUOTES, "UTF-8") ?>"
                required
            >

            <label for="price">Price (TZS)</label>
            <input
                type="number"
                id="price"
                name="price"
                min="0.01"
                step="0.01"
                value="<?= htmlspecialchars((string)$meal["price"], ENT_QUOTES, "UTF-8") ?>"
                required
            >

            <label for="category">Category</label>
            <input
                type="text"
                id="category"
                name="category"
                value="<?= htmlspecialchars($meal["category"], ENT_QUOTES, "UTF-8") ?>"
                required
            >

            <button type="submit">
                <?= $mealId !== null ? "Update Meal" : "Save Meal" ?>
            </button>

        </form>

        <p><a href="dashboard.php">Back to Dashboard</a></p>

    </main>

</body>
</html>
