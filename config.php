<?php
declare(strict_types=1);
session_start();

$host = 'localhost';
$db   = 'supermarket_pos';
$user = 'root';
$pass = ''; // WAMP default; update if your MySQL password is different.
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and import database.sql. Details: ' . htmlspecialchars($e->getMessage()));
}
