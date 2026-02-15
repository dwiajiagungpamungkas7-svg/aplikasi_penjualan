<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'barang';
$pageTitle = 'Edit Produk';

$id = $_GET['id'] ?? 0;

// Get product data
$stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) {
    setFlashMessage('danger', 'Produk tidak ditemukan');
    header('Location: index.php');
    exit;
}

// Get categories
$stmt = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$categories = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_produk = sanitize($_POST['kode_produk']);
    $nama_produk = sanitize($_POST['nama_produk']);
    $id_kategori = $_POST['id_kategori'];
    $harga_beli = str_replace('.', '', $_POST['harga_beli']);
    $harga_jual = str_replace('.', '', $_POST['harga_jual']);
    $stok = $_POST['stok'];
    $satuan = sanitize($_POST['satuan']);
    
    $gambar = $produk['gambar'];
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $upload = uploadImage($_FILES['gambar']);
        if ($upload['success']) {
            if ($produk['gambar']) {
                deleteImage($produk['gambar']);
            }
            $gambar = $upload['filename'];
        }
    }
    
    if (empty($kode_produk) || empty($nama_produk)) {
        setFlashMessage('danger', 'Kode dan nama produk harus diisi');
    } else {
        try {
            $stmt = $conn->prepare("
                UPDATE produk 
                SET kode_produk = ?, nama_produk = ?, id_kategori = ?, 
                    harga_beli = ?, harga_jual = ?, stok = ?, satuan = ?, gambar = ?
                WHERE id_produk = ?
            ");
            $stmt->execute([$kode_produk, $nama_produk, $id_kategori, $harga_beli, $harga_jual, $stok, $satuan, $gambar, $id]);
            
            setFlashMessage('success', 'Produk berhasil diupdate');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                setFlashMessage('danger', 'Kode produk sudah ada');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate produk');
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
                        <i class="fas fa-edit"></i> Edit Produk
                    </h3>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="kode_produk">
                                    Kode Produk <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="kode_produk" name="kode_produk" 
                                       class="form-control" required autofocus
                                       value="<?= $produk['kode_produk'] ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="nama_produk">
                                    Nama Produk <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="nama_produk" name="nama_produk" 
                                       class="form-control" required
                                       value="<?= $produk['nama_produk'] ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="id_kategori">Kategori</label>
                                <select id="id_kategori" name="id_kategori" class="form-control">
                                    <option value="">- Pilih Kategori -</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id_kategori'] ?>" 
                                            <?= $cat['id_kategori'] == $produk['id_kategori'] ? 'selected' : '' ?>>
                                            <?= $cat['nama_kategori'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="satuan">Satuan</label>
                                <input type="text" id="satuan" name="satuan" 
                                       class="form-control" value="<?= $produk['satuan'] ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="harga_beli">
                                    Harga Beli <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="harga_beli" name="harga_beli" 
                                       class="form-control" required
                                       oninput="formatRupiahInput(this)"
                                       value="<?= number_format($produk['harga_beli'], 0, ',', '.') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="harga_jual">
                                    Harga Jual <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="harga_jual" name="harga_jual" 
                                       class="form-control" required
                                       oninput="formatRupiahInput(this)"
                                       value="<?= number_format($produk['harga_jual'], 0, ',', '.') ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="stok">
                                    Stok <span style="color: red;">*</span>
                                </label>
                                <input type="number" id="stok" name="stok" 
                                       class="form-control" required min="0" 
                                       value="<?= $produk['stok'] ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="gambar">Gambar Produk</label>
                                <input type="file" id="gambar" name="gambar" 
                                       class="form-control" accept="image/*"
                                       onchange="previewImage(this)">
                                <?php if ($produk['gambar']): ?>
                                    <img src="<?= APP_URL ?>/images/<?= $produk['gambar'] ?>" 
                                         alt="Gambar Produk" id="image-preview"
                                         style="display:block; margin-top:10px; max-width:200px; border-radius:10px;">
                                <?php else: ?>
                                    <img id="image-preview" src="" alt="" 
                                         style="display:none; margin-top:10px; max-width:200px; border-radius:10px;">
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Update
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