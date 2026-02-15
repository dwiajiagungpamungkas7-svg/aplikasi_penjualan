<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$id = $_GET['id'] ?? 0;

try {
    $conn->beginTransaction();
    
    // Get transaction details to restore stock
    $stmt = $conn->prepare("SELECT * FROM detail_penjualan WHERE id_penjualan = ?");
    $stmt->execute([$id]);
    $items = $stmt->fetchAll();
    
    // Restore stock
    foreach ($items as $item) {
        $stmt = $conn->prepare("UPDATE produk SET stok = stok + ? WHERE id_produk = ?");
        $stmt->execute([$item['jumlah'], $item['id_produk']]);
    }
    
    // Delete transaction (cascade will delete details)
    $stmt = $conn->prepare("DELETE FROM penjualan WHERE id_penjualan = ?");
    $stmt->execute([$id]);
    
    $conn->commit();
    setFlashMessage('success', 'Transaksi berhasil dihapus dan stok dikembalikan');
} catch (Exception $e) {
    $conn->rollBack();
    setFlashMessage('danger', 'Gagal menghapus transaksi');
}

header('Location: index.php');
exit;
?>