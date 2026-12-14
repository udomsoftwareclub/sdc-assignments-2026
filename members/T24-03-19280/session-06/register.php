<?php
session_start();
require_once "db.php";

$message = "";
$name = "";
$email = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $profilePicture = null;

    if ($name === "" || $email === "" || $password === "") {
        $message = "All registration fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
    } else {
        $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->execute([$email]);

        if ($checkEmail->fetch()) {
            $message = "This email is already registered.";
        } else {
            if (
                isset($_FILES["profile_picture"]) &&
                $_FILES["profile_picture"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {
                $file = $_FILES["profile_picture"];

                if ($file["error"] !== UPLOAD_ERR_OK) {
                    $message = "File upload failed.";
                } elseif ($file["size"] > 2 * 1024 * 1024) {
                    $message = "Profile picture must not exceed 2MB.";
                } else {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->file($file["tmp_name"]);
                    $allowedTypes = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ];

                    if (!isset($allowedTypes[$mimeType])) {
                        $message = "Only JPG, PNG and WEBP images are allowed.";
                    } else {
                        $extension = $allowedTypes[$mimeType];
                        $fileName = bin2hex(random_bytes(16)) . "." . $extension;
                        $uploadPath = "uploads/" . $fileName;

                        if (move_uploaded_file($file["tmp_name"], $uploadPath)) {
                            $profilePicture = $fileName;
                        } else {
                            $message = "Unable to save the uploaded picture.";
                        }
                    }
                }
            }

            if ($message === "") {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    "INSERT INTO users
                    (name, email, password_hash, profile_picture)
                    VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([
                    $name,
                    $email,
                    $passwordHash,
                    $profilePicture
                ]);

                header("Location: index.php?registered=1");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Food Point & Delivery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container auth-container">
        <h1>Food Point & Delivery</h1>
        <p class="intro">Create an account to start ordering meals.</p>

        <?php if ($message !== ""): ?>
            <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <section id="register-section">
            <h2>Create an Account</h2>

            <form method="POST" action="register.php" enctype="multipart/form-data">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>"
                       required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"
                       required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       required minlength="6">

                <label for="profile_picture">Profile Picture</label>
                <input type="file" id="profile_picture" name="profile_picture"
                       accept="image/jpeg,image/png,image/webp">

                <button type="submit">Register</button>
            </form>

            <p class="switch-text">
                Already have an account?
                <a href="index.php">Login</a>
            </p>
        </section>
    </main>
</body>
</html>
