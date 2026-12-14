 <?php
session_start();
require_once "db.php";

if (empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];
$error = "";

$editId = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$club = [
    "id" => 0,
    "icon" => "🔐",
    "name" => "",
    "description" => "",
    "members" => 10,
    "attachment" => null,
];

if ($editId > 0) {
    $stmt = $pdo->prepare(
        "SELECT id, icon, name, description, members, attachment
         FROM clubs
         WHERE id = ? AND user_id = ?"
    );
    $stmt->execute([$editId, $userId]);
    $found = $stmt->fetch();

    if (!$found) {
        header("Location: dashboard.php");
        exit;
    }
    $club = $found;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postId = (int) ($_POST["id"] ?? 0);
    $icon = trim($_POST["icon"] ?? "🔐");
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $members = (int) ($_POST["members"] ?? 0);

    if ($icon === "") {
        $icon = "🔐";
    }

    if ($name === "" || $description === "" || $members < 1) {
        $error = "Please enter club name, description, and valid member count.";
    }

    $savedFileName = $club["attachment"];

    if ($error === "" && isset($_FILES["attachment"]) && $_FILES["attachment"]["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES["attachment"]["error"] !== UPLOAD_ERR_OK) {
            $error = "File upload failed.";
        } elseif ($_FILES["attachment"]["size"] > 2 * 1024 * 1024) {
            $error = "File must be 2 MB or smaller.";
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES["attachment"]["tmp_name"]);

            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp",
                "application/pdf" => "pdf",
            ];

            if (!isset($allowedTypes[$mimeType])) {
                $error = "Only JPG, PNG, WEBP, or PDF files are allowed.";
            } else {
                $uploadDir = __DIR__ . "/uploads";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                $randomName = bin2hex(random_bytes(12)) . "." . $allowedTypes[$mimeType];
                $destination = $uploadDir . "/" . $randomName;

                if (!move_uploaded_file($_FILES["attachment"]["tmp_name"], $destination)) {
                    $error = "Could not save uploaded file.";
                } else {
                    $savedFileName = $randomName;
                }
            }
        }
    }

    if ($error === "") {
        if ($postId > 0) {
            $updateStmt = $pdo->prepare(
                "UPDATE clubs
                 SET icon = ?, name = ?, description = ?, members = ?, attachment = ?
                 WHERE id = ? AND user_id = ?"
            );
            $updateStmt->execute([$icon, $name, $description, $members, $savedFileName, $postId, $userId]);
        } else {
            $insertStmt = $pdo->prepare(
                "INSERT INTO clubs (user_id, icon, name, description, members, attachment)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $insertStmt->execute([$userId, $icon, $name, $description, $members, $savedFileName]);
        }

        header("Location: dashboard.php");
        exit;
    }

    $club["id"] = $postId;
    $club["icon"] = $icon;
    $club["name"] = $name;
    $club["description"] = $description;
    $club["members"] = $members;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $club["id"] > 0 ? "Edit Club" : "Add Club"; ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>

    <main class="club-details">

        <header class="club-banner">
            <h2><?php echo $club["id"] > 0 ? "Edit Club" : "Add New Club"; ?></h2>
            <div class="banner-image"></div>
        </header>

        <section class="club-content">

            <?php if ($error !== ""): ?>
                <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form id="clubForm" method="POST" action="<?php echo $club["id"] > 0 ? "action.php?id=" . (int) $club["id"] : "action.php"; ?>" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="id" value="<?php echo (int) $club["id"]; ?>">

                <div class="input-box form-border">
                    <span>🎯</span>
                    <input
                        type="text"
                        name="icon"
                        value="<?php echo htmlspecialchars($club["icon"]); ?>"
                        placeholder="Icon (e.g. 🔐)"
                        required
                    >
                </div>

                <div class="input-box form-border">
                    <span>🏷</span>
                    <input
                        type="text"
                        id="clubNameInput"
                        name="name"
                        value="<?php echo htmlspecialchars($club["name"]); ?>"
                        placeholder="Club Name (e.g. Cyber Security)"
                        required
                    >
                </div>
                <p id="clubNameErr" class="error-text"></p>

                <div class="input-box form-border">
                    <span>📝</span>
                    <input
                        type="text"
                        id="clubDescInput"
                        name="description"
                        value="<?php echo htmlspecialchars($club["description"]); ?>"
                        placeholder="Description (e.g. Learn, Protect, Innovate)"
                        required
                    >
                </div>
                <p id="clubDescErr" class="error-text"></p>

                <div class="input-box form-border">
                    <span>👥</span>
                    <input
                        type="number"
                        id="clubMembersInput"
                        name="members"
                        min="1"
                        value="<?php echo htmlspecialchars((string) $club["members"]); ?>"
                        placeholder="Members count"
                        required
                    >
                </div>
                <p id="clubMembersErr" class="error-text"></p>

                <div class="upload-box">
                    <label for="attachmentInput">Club Flyer / PDF (Max 2 MB)</label>
                    <input type="file" id="attachmentInput" name="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    <p id="fileErr" class="error-text"></p>
                    <?php if (!empty($club["attachment"])): ?>
                        <p class="file-note">Current file: <?php echo htmlspecialchars($club["attachment"]); ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="login-btn">
                    <?php echo $club["id"] > 0 ? "Update Club" : "Save Club"; ?>
                </button>
            </form>

            <a href="dashboard.php" class="resources-btn">Back to Dashboard</a>
            <a href="logout.php" class="logout-btn">Log out</a>

        </section>

    </main>

</body>
</html>