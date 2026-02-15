<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'pelanggan';
$pageTitle = 'Manajemen Pelanggan';

// Get all customers
$stmt = $conn->query("SELECT * FROM pelanggan ORDER BY nama ASC");
$customers = $stmt->fetchAll();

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
                        <i class="fas fa-users"></i> Daftar Pelanggan
                    </h3>
                    <a href="add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Pelanggan
                    </a>
                </div>
                
                <div class="card-body">
                    <div style="margin-bottom: 20px;">
                        <input type="text" id="searchInput" class="form-control" 
                               placeholder="Cari pelanggan..." 
                               onkeyup="searchTable('searchInput', 'customerTable')"
                               style="max-width: 300px;">
                    </div>
                    
                    <div class="table-container">
                        <table class="table" id="customerTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($customers) > 0): ?>
                                    <?php foreach ($customers as $index => $customer): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><strong><?= $customer['nama'] ?></strong></td>
                                            <td><?= $customer['alamat'] ?: '-' ?></td>
                                            <td><?= $customer['telepon'] ?: '-' ?></td>
                                            <td><?= $customer['email'] ?: '-' ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="edit.php?id=<?= $customer['id_pelanggan'] ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="delete.php?id=<?= $customer['id_pelanggan'] ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirmDelete('Yakin hapus pelanggan ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 40px;">
                                            <i class="fas fa-users" style="font-size: 48px; color: #cbd5e1;"></i>
                                            <p style="margin-top: 15px; color: #64748b;">Belum ada pelanggan</p>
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