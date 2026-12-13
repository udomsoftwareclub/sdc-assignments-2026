<?php
// One shared PDO connection. Change the password if your MySQL user has one.
$pdo = new PDO(
    'mysql:host=localhost;dbname=study_space_finder;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
