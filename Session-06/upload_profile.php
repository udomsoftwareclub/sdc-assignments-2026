<?php
declare(strict_types=1);

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/schema.php';

$destination = ($_SESSION['user_role'] ?? '') === 'manager' ? 'manager.php' : 'dashboard.php';
$setMessage = static function (string $type, string $text) use ($destination): void {
    $_SESSION['profile_message'] = ['type' => $type, 'text' => $text];
    header('Location: ' . $destination);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $destination);
    exit;
}

$csrfToken = (string) ($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
    $setMessage('error', 'Your session expired. Please try uploading again.');
}

$photo = $_FILES['profile_photo'] ?? null;
if (!is_array($photo) || !isset($photo['error'], $photo['tmp_name'], $photo['size'])) {
    $setMessage('error', 'Choose an image to upload.');
}

if ($photo['error'] === UPLOAD_ERR_NO_FILE) {
    $setMessage('error', 'Choose an image to upload.');
}

if ($photo['error'] !== UPLOAD_ERR_OK) {
    $setMessage('error', 'The upload failed. Choose an image smaller than 2 MB.');
}

if ((int) $photo['size'] > 2 * 1024 * 1024 || !is_uploaded_file($photo['tmp_name'])) {
    $setMessage('error', 'The image must be no larger than 2 MB.');
}

$imageTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
];
$fileInfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $fileInfo->file($photo['tmp_name']);
$imageInfo = getimagesize($photo['tmp_name']);
if (!isset($imageTypes[$mimeType]) || $imageInfo === false || $imageInfo['mime'] !== $mimeType) {
    $setMessage('error', 'Upload a valid JPEG, PNG, GIF, or WebP image.');
}

$uploadDirectory = __DIR__ . '/uploads';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
    $setMessage('error', 'The upload directory is not available.');
}

$filename = bin2hex(random_bytes(16)) . '.' . $imageTypes[$mimeType];
$destinationPath = $uploadDirectory . '/' . $filename;
if (!move_uploaded_file($photo['tmp_name'], $destinationPath)) {
    $setMessage('error', 'The profile image could not be saved.');
}

$userQuery = $pdo->prepare('SELECT profile_photo FROM users WHERE id = :id');
$userQuery->execute(['id' => $_SESSION['user_id']]);
$previousPhoto = $userQuery->fetchColumn();

try {
    $updatePhoto = $pdo->prepare('UPDATE users SET profile_photo = :profile_photo WHERE id = :id');
    $updatePhoto->execute([
        'profile_photo' => $filename,
        'id' => $_SESSION['user_id'],
    ]);
} catch (PDOException $exception) {
    unlink($destinationPath);
    throw $exception;
}

if (is_string($previousPhoto) && $previousPhoto !== '') {
    $previousPath = $uploadDirectory . '/' . basename($previousPhoto);
    if (is_file($previousPath)) {
        unlink($previousPath);
    }
}

$setMessage('success', 'Your profile photo was uploaded.');
