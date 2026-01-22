<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ENVIRONMENT-BASED DATABASE SETTINGS
// For production, use environment variables. For local development, use these defaults.
$host = $_ENV['DB_HOST'] ?? 'localhost';
$db   = $_ENV['DB_NAME'] ?? 'new_ngo_new';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? '';
$charset = 'utf8mb4';

// UPDATE THIS TO YOUR ACTUAL DOMAIN OR SUBFOLDER
// For Localhost: http://localhost/kgvs_site/
// For Production: https://www.kgvs.org/
$base_url = $_ENV['BASE_URL'] ?? 'http://localhost/kgvs_site/';

define('BASE_URL', $base_url);

// Enforce HTTPS in production (only for non-localhost)
if (strpos($base_url, 'https://') === 0 && strpos($_SERVER['HTTP_HOST'], 'localhost') === false) {
    if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
        header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        exit;
    }
}

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     error_log("Database Connection failed: " . $e->getMessage());
     die("Connection failed. Please contact the administrator.");
}
?>