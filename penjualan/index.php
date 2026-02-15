<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'penjualan';
$pageTitle = 'Transaksi Penjualan';

// Ambil semua transaksi penjualan TANPA JOIN ke user
$stmt = $conn->query("
    SELECT p.*, pl.nama as nama_pelanggan
    FROM penjualan p 
    LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan 
    ORDER BY p.tanggal_penjualan DESC
");
$sales = $stmt->fetchAll();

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
                    <i class="fas fa-<?= $flash['type'] == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shopping-cart"></i> Daftar Transaksi Penjualan
                    </h3>
                    <a href="add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Transaksi Baru
                    </a>
                </div>
                
                <div class="card-body">
                    <div style="margin-bottom: 20px;">
                        <input type="text" id="searchInput" class="form-control" 
                               placeholder="Cari transaksi..." 
                               onkeyup="searchTable('searchInput', 'salesTable')"
                               style="max-width: 300px;">
                    </div>
                    
                    <div class="table-container">
                        <table class="table" id="salesTable">
                            <thead>
                                <tr>
                                    <th>No Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Dibayar</th>
                                    <th>Kembalian</th>
                                    <!-- Kolom "Kasir" dihapus -->
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($sales) > 0): ?>
                                    <?php foreach ($sales as $sale): ?>
                                        <tr>
                                            <td><strong>#INV-<?= str_pad($sale['id_penjualan'], 6, '0', STR_PAD_LEFT) ?></strong></td>
                                            <td><?= formatTanggal($sale['tanggal_penjualan']) ?></td>
                                            <td><?= htmlspecialchars($sale['nama_pelanggan'] ?? '-') ?></td>
                                            <td><?= formatRupiah($sale['total_harga']) ?></td>
                                            <td><?= formatRupiah($sale['dibayar']) ?></td>
                                            <td><?= formatRupiah($sale['kembalian']) ?></td>
                                            <!-- Kolom "Kasir" dihapus dari sini juga -->
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="detail.php?id=<?= $sale['id_penjualan'] ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>
                                                    <a href="delete.php?id=<?= $sale['id_penjualan'] ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirmDelete('Yakin hapus transaksi ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 40px;"> <!-- ubah colspan jadi 7 -->
                                            <i class="fas fa-shopping-cart" style="font-size: 48px; color: #cbd5e1;"></i>
                                            <p style="margin-top: 15px; color: #64748b;">Belum ada transaksi</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include '../views/default/footer.php'; ?>