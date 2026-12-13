<?php
declare(strict_types=1);

$databaseHost =  'localhost';
$databaseUser =  'root';
$databasePassword = '';
$databaseName = 'venue';
$serverDsn = "mysql:host={$databaseHost};charset=utf8mb4";
$databaseDsn = "mysql:host={$databaseHost};dbname={$databaseName};charset=utf8mb4";
$databaseOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($databaseDsn, $databaseUser, $databasePassword, $databaseOptions);
} catch (PDOException $exception) {
    if (($exception->errorInfo[1] ?? null) !== 1049) {
        throw $exception;
    }

    $serverConnection = new PDO($serverDsn, $databaseUser, $databasePassword, $databaseOptions);
    $serverConnection->exec('CREATE DATABASE IF NOT EXISTS `venue` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo = new PDO($databaseDsn, $databaseUser, $databasePassword, $databaseOptions);
}

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(254) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        `role` VARCHAR(20) NOT NULL DEFAULT \'user\',
        profile_photo VARCHAR(255) NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) '
);

$roleColumn = $pdo->query(
    "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'role'"
)->fetchColumn();
if ((int) $roleColumn === 0) {
    $pdo->exec("ALTER TABLE users ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash");
}

$profilePhotoColumn = $pdo->query(
    "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'profile_photo'"
)->fetchColumn();
if ((int) $profilePhotoColumn === 0) {
    $pdo->exec('ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) NULL AFTER `role`');
}

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS room_detail (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        college VARCHAR(180) NOT NULL,
        building VARCHAR(120) NOT NULL,
        capacity INT UNSIGNED NOT NULL,
        facilities TEXT NOT NULL,
        status VARCHAR(30) NOT NULL DEFAULT \'Available\',
        currentUse VARCHAR(180) NOT NULL DEFAULT \'Free\'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$roomCount = (int) $pdo->query('SELECT COUNT(*) FROM room_detail')->fetchColumn();
if ($roomCount === 0) {
    $insertRoom = $pdo->prepare(
        'INSERT INTO room_detail (name, college, building, capacity, facilities, status, currentUse)
         VALUES (:name, :college, :building, :capacity, :facilities, :status, :currentUse)'
    );
    $initialRooms = [
        ['LRB 106', 'College of Informatics and Virtual Education', 'LRB 1st Floor', 700, 'Projector, Whiteboard', 'Available', 'Free'],
        ['LR 104', 'College of Informatics and Virtual Education', 'LRB Ground Floor', 120, 'Projector, Whiteboard', 'Available', 'Free'],
        ['LR 202', 'College of Informatics and Virtual Education', 'LRB 2nd Floor', 80, 'Projector', 'In Use', 'Lecture in progress'],
        ['SR 05', 'College of Informatics and Virtual Education', 'Seminar Wing', 35, 'Projector, Video Conference', 'Available', 'Free'],
        ['LRB 108', 'College of Informatics and Virtual Education', 'LRB 1st Floor', 650, 'Projector, Whiteboard, Public Address', 'Available', 'Free'],
        ['LRB 210', 'College of Informatics and Virtual Education', 'LRB 2nd Floor', 150, 'Computers, Projector', 'In Use', 'Computer lab practical'],
        ['CIVE 001', 'College of Informatics and Virtual Education', 'CIVE Block A', 90, 'Projector, Whiteboard', 'Available', 'Free'],
        ['CIVE 004', 'College of Informatics and Virtual Education', 'CIVE Block A', 75, 'Smart Board', 'Available', 'Free'],
        ['CIVE 102', 'College of Informatics and Virtual Education', 'CIVE Block B', 60, 'Projector', 'In Use', 'Tutorial session'],
        ['CIVE 201', 'College of Informatics and Virtual Education', 'CIVE Block B', 55, 'Projector, Whiteboard', 'Available', 'Free'],
        ['CNMS 101', 'College of Natural and Mathematical Sciences', 'Science Block', 180, 'Laboratory Equipment, Projector', 'Available', 'Free'],
        ['CNMS 205', 'College of Natural and Mathematical Sciences', 'Science Block', 100, 'Projector, Whiteboard', 'In Use', 'Lecture in progress'],
        ['CBE 003', 'College of Business and Economics', 'CBE Building', 120, 'Projector, Whiteboard', 'Available', 'Free'],
        ['CBE 110', 'College of Business and Economics', 'CBE Building', 95, 'Smart Board', 'In Use', 'Group presentation'],
        ['SR 12', 'College of Informatics and Virtual Education', 'Seminar Wing', 40, 'Video Conference, Projector', 'Available', 'Free'],
    ];

    foreach ($initialRooms as [$name, $college, $building, $capacity, $facilities, $status, $currentUse]) {
        $insertRoom->execute(compact('name', 'college', 'building', 'capacity', 'facilities', 'status', 'currentUse'));
    }
}

$managerQuery = $pdo->prepare('SELECT id, password_hash, `role` FROM users WHERE email = :email LIMIT 1');
$managerQuery->execute(['email' => 'security@gmail.com']);
$manager = $managerQuery->fetch();
if (!$manager) {
    $managerInsert = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash, `role`)
         VALUES (:name, :email, :password_hash, :role)'
    );
    $managerInsert->execute([
        'name' => 'Room Manager',
        'email' => 'security@gmail.com',
        'password_hash' => password_hash('12345678', PASSWORD_DEFAULT),
        'role' => 'manager',
    ]);
} elseif ($manager['role'] !== 'manager' || !password_verify('12345678', $manager['password_hash'])) {
    $managerUpdate = $pdo->prepare(
        'UPDATE users SET `role` = :role, password_hash = :password_hash WHERE id = :id'
    );
    $managerUpdate->execute([
        'role' => 'manager',
        'password_hash' => password_hash('12345678', PASSWORD_DEFAULT),
        'id' => $manager['id'],
    ]);
}
