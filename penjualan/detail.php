<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'penjualan';
$pageTitle = 'Detail Transaksi';

$id = $_GET['id'] ?? 0;

// Get transaction data
$stmt = $conn->prepare("
    SELECT p.*, pl.nama as nama_pelanggan, pl.alamat, pl.telepon, u.nama_lengkap 
    FROM penjualan p 
    LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan 
    LEFT JOIN user u ON p.id_user = u.id_user
    WHERE p.id_penjualan = ?
");
$stmt->execute([$id]);
$sale = $stmt->fetch();

if (!$sale) {
    setFlashMessage('danger', 'Transaksi tidak ditemukan');
    header('Location: index.php');
    exit;
}

// Get transaction items
$stmt = $conn->prepare("
    SELECT dp.*, pr.nama_produk, pr.kode_produk, pr.satuan
    FROM detail_penjualan dp 
    JOIN produk pr ON dp.id_produk = pr.id_produk 
    WHERE dp.id_penjualan = ?
");
$stmt->execute([$id]);
$items = $stmt->fetchAll();

include '../views/default/header.php';
?>

<style>
@media print {
    .sidebar, .topnav, .btn, .no-print { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #000; }
}
</style>

<div class="dashboard-wrapper">
    <?php include '../views/default/sidebar.php'; ?>
    
    <main class="main-content">
        <?php include '../views/default/topnav.php'; ?>
        
        <div class="content-area">
            <div class="card">
                <div class="card-header no-print">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice"></i> Detail Transaksi
                    </h3>
                    <div class="action-buttons">
                        <button onclick="window.print()" class="btn btn-sm btn-info">
                            <i class="fas fa-print"></i> Print
                        </button>
                        <a href="index.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Invoice Header -->
                    <div style="text-align: center; margin-bottom: 30px; border-bottom: 3px solid #6366f1; padding-bottom: 20px;">
                        <h1 style="font-size: 32px; margin-bottom: 5px; background: linear-gradient(135deg, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            <?= APP_NAME ?>
                        </h1>
                        <p style="color: #64748b; margin: 0;">Sistem Manajemen Penjualan Modern</p>
                    </div>
                    
                    <!-- Invoice Info -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                        <div>
                            <h3 style="color: #6366f1; margin-bottom: 15px;">
                                <i class="fas fa-file-alt"></i> Informasi Invoice
                            </h3>
                            <table style="width: 100%;">
                                <tr>
                                    <td style="padding: 8px 0;"><strong>No Invoice</strong></td>
                                    <td>: #INV-<?= str_pad($sale['id_penjualan'], 6, '0', STR_PAD_LEFT) ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Tanggal</strong></td>
                                    <td>: <?= formatTanggal($sale['tanggal_penjualan']) ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Kasir</strong></td>
                                    <td>: <?= $sale['nama_lengkap'] ?></td>
                                </tr>
                            </table>
                        </div>
                        
                        <div>
                            <h3 style="color: #6366f1; margin-bottom: 15px;">
                                <i class="fas fa-user"></i> Informasi Pelanggan
                            </h3>
                            <table style="width: 100%;">
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Nama</strong></td>
                                    <td>: <?= $sale['nama_pelanggan'] ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Telepon</strong></td>
                                    <td>: <?= $sale['telepon'] ?: '-' ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Alamat</strong></td>
                                    <td>: <?= $sale['alamat'] ?: '-' ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Items Table -->
                    <div style="margin-bottom: 30px;">
                        <h3 style="color: #6366f1; margin-bottom: 15px;">
                            <i class="fas fa-shopping-cart"></i> Detail Produk
                        </h3>
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th style="text-align: center;">Jumlah</th>
                                        <th style="text-align: right;">Harga</th>
                                        <th style="text-align: right;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $index => $item): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><code><?= $item['kode_produk'] ?></code></td>
                                            <td><?= $item['nama_produk'] ?></td>
                                            <td style="text-align: center;"><?= $item['jumlah'] ?> <?= $item['satuan'] ?></td>
                                            <td style="text-align: right;"><?= formatRupiah($item['harga_satuan']) ?></td>
                                            <td style="text-align: right;"><strong><?= formatRupiah($item['subtotal']) ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Payment Summary -->
                    <div style="max-width: 400px; margin-left: auto;">
                        <table style="width: 100%; font-size: 16px;">
                            <tr style="border-top: 2px solid #e2e8f0;">
                                <td style="padding: 15px 0;"><strong>Total</strong></td>
                                <td style="text-align: right; color: #10b981; font-size: 20px;">
                                    <strong><?= formatRupiah($sale['total_harga']) ?></strong>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0;">Dibayar</td>
                                <td style="text-align: right;"><?= formatRupiah($sale['dibayar']) ?></td>
                            </tr>
                            <tr style="border-bottom: 2px solid #e2e8f0;">
                                <td style="padding: 10px 0 15px 0;">Kembalian</td>
                                <td style="text-align: right; color: #3b82f6; font-size: 18px;">
                                    <strong><?= formatRupiah($sale['kembalian']) ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <?php if ($sale['catatan']): ?>
                        <div style="margin-top: 30px; padding: 15px; background: #f8fafc; border-left: 4px solid #6366f1; border-radius: 5px;">
                            <strong><i class="fas fa-sticky-note"></i> Catatan:</strong><br>
                            <?= nl2br($sale['catatan']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 50px; text-align: center; color: #64748b; font-size: 13px; border-top: 2px solid #e2e8f0; padding-top: 20px;">
                        <p>Terima kasih atas pembelian Anda!</p>
                        <p style="margin: 5px 0;">Invoice ini dicetak pada <?= date('d/m/Y H:i:s') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include '../views/default/footer.php'; ?>