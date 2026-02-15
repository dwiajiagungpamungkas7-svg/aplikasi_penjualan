<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'kategori';
$pageTitle = 'Tambah Kategori';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kategori = sanitize($_POST['nama_kategori']);
    $deskripsi = sanitize($_POST['deskripsi']);
    
    if (empty($nama_kategori)) {
        setFlashMessage('danger', 'Nama kategori harus diisi');
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
            $stmt->execute([$nama_kategori, $deskripsi]);
            
            setFlashMessage('success', 'Kategori berhasil ditambahkan');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                setFlashMessage('danger', 'Nama kategori sudah ada');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan kategori');
            }
        }
    }
}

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
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus"></i> Tambah Kategori Baru
                    </h3>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama_kategori">
                                    Nama Kategori <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="nama_kategori" name="nama_kategori" 
                                       class="form-control" required autofocus
                                       placeholder="Contoh: Elektronik">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control" 
                                      placeholder="Deskripsi kategori (opsional)"></textarea>
                        </div>
                        
                        <div class="action-buttons">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include '../views/default/footer.php'; ?>