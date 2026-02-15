<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'pelanggan';
$pageTitle = 'Tambah Pelanggan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama']);
    $alamat = sanitize($_POST['alamat']);
    $telepon = sanitize($_POST['telepon']);
    $email = sanitize($_POST['email']);
    
    if (empty($nama)) {
        setFlashMessage('danger', 'Nama pelanggan harus diisi');
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO pelanggan (nama, alamat, telepon, email) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama, $alamat, $telepon, $email]);
            
            setFlashMessage('success', 'Pelanggan berhasil ditambahkan');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                setFlashMessage('danger', 'Email sudah terdaftar');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan pelanggan');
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
                        <i class="fas fa-plus"></i> Tambah Pelanggan Baru
                    </h3>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">
                                    Nama Pelanggan <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="nama" name="nama" 
                                       class="form-control" required autofocus
                                       placeholder="Nama lengkap pelanggan">
                            </div>
                            
                            <div class="form-group">
                                <label for="telepon">Telepon</label>
                                <input type="text" id="telepon" name="telepon" 
                                       class="form-control" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" 
                                       class="form-control" placeholder="email@example.com">
                            </div>
                            
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control" 
                                          placeholder="Alamat lengkap"></textarea>
                            </div>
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