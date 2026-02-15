<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'kategori';
$pageTitle = 'Manajemen Kategori';

// Get all categories
$stmt = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$categories = $stmt->fetchAll();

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
                        <i class="fas fa-tags"></i> Daftar Kategori
                    </h3>
                    <a href="add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Kategori
                    </a>
                </div>
                
                <div class="card-body">
                    <div style="margin-bottom: 20px;">
                        <input type="text" id="searchInput" class="form-control" 
                               placeholder="Cari kategori..." 
                               onkeyup="searchTable('searchInput', 'categoryTable')"
                               style="max-width: 300px;">
                    </div>
                    
                    <div class="table-container">
                        <table class="table" id="categoryTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($categories) > 0): ?>
                                    <?php foreach ($categories as $index => $cat): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><strong><?= $cat['nama_kategori'] ?></strong></td>
                                            <td><?= $cat['deskripsi'] ?: '-' ?></td>
                                            <td><?= formatTanggal($cat['created_at']) ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="edit.php?id=<?= $cat['id_kategori'] ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="delete.php?id=<?= $cat['id_kategori'] ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirmDelete('Yakin hapus kategori ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 40px;">
                                            <i class="fas fa-inbox" style="font-size: 48px; color: #cbd5e1;"></i>
                                            <p style="margin-top: 15px; color: #64748b;">Belum ada kategori</p>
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