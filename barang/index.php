<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'barang';
$pageTitle = 'Manajemen Produk';

// Get all products with category
$stmt = $conn->query("
    SELECT p.*, k.nama_kategori 
    FROM produk p 
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
    ORDER BY p.nama_produk ASC
");
$products = $stmt->fetchAll();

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
                        <i class="fas fa-box"></i> Daftar Produk
                    </h3>
                    <a href="add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </a>
                </div>
                
                <div class="card-body">
                    <div style="margin-bottom: 20px;">
                        <input type="text" id="searchInput" class="form-control" 
                               placeholder="Cari produk..." 
                               onkeyup="searchTable('searchInput', 'productTable')"
                               style="max-width: 300px;">
                    </div>
                    
                    <div class="table-container">
                        <table class="table" id="productTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga Beli</th>
                                    <th>Harga Jual</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($products) > 0): ?>
                                    <?php foreach ($products as $index => $product): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><code><?= $product['kode_produk'] ?></code></td>
                                            <td><strong><?= $product['nama_produk'] ?></strong></td>
                                            <td><?= $product['nama_kategori'] ?: '-' ?></td>
                                            <td><?= formatRupiah($product['harga_beli']) ?></td>
                                            <td><?= formatRupiah($product['harga_jual']) ?></td>
                                            <td><?= $product['stok'] ?> <?= $product['satuan'] ?></td>
                                            <td>
                                                <?php if ($product['stok'] < 5): ?>
                                                    <span class="badge badge-danger">Kritis</span>
                                                <?php elseif ($product['stok'] < 10): ?>
                                                    <span class="badge badge-warning">Rendah</span>
                                                <?php else: ?>
                                                    <span class="badge badge-success">Tersedia</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="edit.php?id=<?= $product['id_produk'] ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="delete.php?id=<?= $product['id_produk'] ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirmDelete('Yakin hapus produk ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" style="text-align: center; padding: 40px;">
                                            <i class="fas fa-box-open" style="font-size: 48px; color: #cbd5e1;"></i>
                                            <p style="margin-top: 15px; color: #64748b;">Belum ada produk</p>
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