<?php
require __DIR__ . '/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Use the Delete button on the Dashboard.');
}

$uid = (int) $_SESSION['user_id'];
$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT photo FROM spaces WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $uid]);
$row = $stmt->fetch();

if ($row) {
    $del = $pdo->prepare('DELETE FROM spaces WHERE id = ? AND user_id = ?');
    $del->execute([$id, $uid]);
    if ($row['photo']) {
        @unlink(__DIR__ . '/uploads/' . $row['photo']);
    }
}
header('Location: dashboard.php');
exit;
