<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$id = $_GET['id'] ?? 0;

try {
    // Check if category has products
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM produk WHERE id_kategori = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetch()['total'];
    
    if ($count > 0) {
        setFlashMessage('danger', 'Kategori tidak bisa dihapus karena masih memiliki produk');
    } else {
        $stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        $stmt->execute([$id]);
        setFlashMessage('success', 'Kategori berhasil dihapus');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Gagal menghapus kategori');
}

header('Location: index.php');
exit;
?>