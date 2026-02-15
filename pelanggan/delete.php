<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$id = $_GET['id'] ?? 0;

try {
    // Check if customer has transactions
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM penjualan WHERE id_pelanggan = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetch()['total'];
    
    if ($count > 0) {
        setFlashMessage('danger', 'Pelanggan tidak bisa dihapus karena memiliki riwayat transaksi');
    } else {
        $stmt = $conn->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
        $stmt->execute([$id]);
        setFlashMessage('success', 'Pelanggan berhasil dihapus');
    }
} catch (PDOException $e) {
    setFlashMessage('danger', 'Gagal menghapus pelanggan');
}

header('Location: index.php');
exit;
?>