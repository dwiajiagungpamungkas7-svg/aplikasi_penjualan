<?php
// logout.php - Hapus sesi dan redirect ke halaman login

session_start();

// Hancurkan semua data sesi
$_SESSION = [];

// Jika ingin hapus cookie sesi juga (opsional tapi aman)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Akhiri sesi
session_destroy();

// Redirect ke halaman login
header("Location: login.php");
exit;