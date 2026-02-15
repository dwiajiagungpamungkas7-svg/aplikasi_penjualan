<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$id = $_GET['id'] ?? 0;

try {
    // Get product data
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->execute([$id]);
    $produk = $stmt->fetch();
    
    if ($produk) {
        // Delete image if exists
        if ($produk['gambar']) {
            deleteImage($produk['gambar']);
        }
        
        // Delete product
        $stmt = $conn->prepare("DELETE FROM produk WHERE id_produk = ?");
        $stmt->execute([$id]);
        setFlashMessage('success', 'Produk berhasil dihapus');
    } else {
        setFlashMessage('danger', 'Produk tidak ditemukan');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Gagal menghapus produk');
}

header('Location: index.php');
exit;
?>