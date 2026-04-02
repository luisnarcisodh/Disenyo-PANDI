<?php
/**
 * ==========================================
 * config.php (Database Connection - Improved)
 * ==========================================
 * Gumamit tayo ng PDO (PHP Data Objects) dahil ito ang mas 
 * professional at mas secure na way para maiwasan ang SQL Injection.
 */
$host = 'localhost';
$db   = 'disenyodb';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Return JSON error imbes na mag-crash ang page
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}