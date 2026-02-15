<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'dashboard';
$pageTitle = 'Dashboard';

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as total FROM produk");
$totalProduk = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM pelanggan");
$totalPelanggan = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM penjualan WHERE DATE(tanggal_penjualan) = CURDATE()");
$penjualanHariIni = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM penjualan WHERE DATE(tanggal_penjualan) = CURDATE()");
$pendapatanHariIni = $stmt->fetch()['total'];

// Get recent transactions
$stmt = $conn->query("
    SELECT p.*, pl.nama as nama_pelanggan 
    FROM penjualan p 
    LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan 
    ORDER BY p.tanggal_penjualan DESC 
    LIMIT 5
");
$recentTransactions = $stmt->fetchAll();

// Get low stock products
$stmt = $conn->query("
    SELECT * FROM produk 
    WHERE stok < 10 
    ORDER BY stok ASC 
    LIMIT 5
");
$lowStock = $stmt->fetchAll();

include '../views/default/header.php';
?>

<div class="dashboard-wrapper">
    <?php include '../views/default/sidebar.php'; ?>
    
    <main class="main-content">
        <?php include '../views/default/topnav.php'; ?>
        
        <div class="content-area">
            <?php 
            $flash = getFlashMessage();
            if ($flash): 
            ?>
                <div class="alert alert-<?= $flash['type'] ?>">
                    <i class="fas fa-check-circle"></i>
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>
            
            <!-- Statistics -->
            <div class="stat-grid">
                <div class="stat-box">
                    <div class="stat-icon primary">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?= $totalProduk ?></h3>
                        <p>Total Produk</p>
                    </div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-icon success">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?= $totalPelanggan ?></h3>
                        <p>Total Pelanggan</p>
                    </div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-icon warning">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?= $penjualanHariIni ?></h3>
                        <p>Penjualan Hari Ini</p>
                    </div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-icon info">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?= formatRupiah($pendapatanHariIni) ?></h3>
                        <p>Pendapatan Hari Ini</p>
                    </div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px;">
                <!-- Recent Transactions -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-clock"></i> Transaksi Terbaru
                        </h3>
                        <a href="<?= APP_URL ?>/penjualan/index.php" class="btn btn-sm btn-primary">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (count($recentTransactions) > 0): ?>
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Pelanggan</th>
                                            <th>Total</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentTransactions as $trans): ?>
                                            <tr>
                                                <td>#<?= $trans['id_penjualan'] ?></td>
                                                <td><?= $trans['nama_pelanggan'] ?></td>
                                                <td><?= formatRupiah($trans['total_harga']) ?></td>
                                                <td><?= formatTanggal($trans['tanggal_penjualan']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p style="text-align: center; color: #64748b; padding: 20px;">
                                Belum ada transaksi
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Low Stock Products -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-exclamation-triangle"></i> Stok Menipis
                        </h3>
                        <a href="<?= APP_URL ?>/barang/index.php" class="btn btn-sm btn-warning">
                            Kelola Stok
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (count($lowStock) > 0): ?>
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Stok</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($lowStock as $product): ?>
                                            <tr>
                                                <td><?= $product['nama_produk'] ?></td>
                                                <td><?= $product['stok'] ?> <?= $product['satuan'] ?></td>
                                                <td>
                                                    <span class="badge badge-<?= $product['stok'] < 5 ? 'danger' : 'warning' ?>">
                                                        <?= $product['stok'] < 5 ? 'Kritis' : 'Rendah' ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p style="text-align: center; color: #64748b; padding: 20px;">
                                <i class="fas fa-check-circle" style="font-size: 24px; color: #10b981;"></i><br>
                                Semua produk stoknya aman
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include '../views/default/footer.php'; ?>