<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load .env file
function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            // Hapus tanda kutip jika ada
            $value = trim($value, '"\'');
            $_ENV[$name] = $value;
        }
    }
}

loadEnv(__DIR__ . '/../.env');

// Default fallback values
define('DB_HOST', $_ENV['DB_HOST'] ?? '127.0.0.1'); // gunakan IP untuk port non-default
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? ''); // jika kosong, jadikan null nanti
define('DB_NAME', $_ENV['DB_NAME'] ?? 'penjualan');
define('DB_PORT', $_ENV['DB_PORT'] ?? '3307');

// Konfigurasi aplikasi — SELALU definisikan, jangan bergantung pada .env
define('APP_NAME', $_ENV['APP_NAME'] ?? 'SalesPro'); // ← PASTIKAN INI ADA!
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost/penjualan');

// Koneksi database
try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pass = (DB_PASS === '') ? null : DB_PASS; // Jika kosong, kirim null → tanpa password
    $conn = new PDO($dsn, DB_USER, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("❌ Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}
?>