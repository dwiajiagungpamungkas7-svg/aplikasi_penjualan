<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'barang';
$pageTitle = 'Tambah Produk';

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
    
    $gambar = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $upload = uploadImage($_FILES['gambar']);
        if ($upload['success']) {
            $gambar = $upload['filename'];
        }
    }
    
    if (empty($kode_produk) || empty($nama_produk)) {
        setFlashMessage('danger', 'Kode dan nama produk harus diisi');
    } else {
        try {
            $stmt = $conn->prepare("
                INSERT INTO produk (kode_produk, nama_produk, id_kategori, harga_beli, harga_jual, stok, satuan, gambar) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$kode_produk, $nama_produk, $id_kategori, $harga_beli, $harga_jual, $stok, $satuan, $gambar]);
            
            setFlashMessage('success', 'Produk berhasil ditambahkan');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                setFlashMessage('danger', 'Kode produk sudah ada');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan produk');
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
                        <i class="fas fa-plus"></i> Tambah Produk Baru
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
                                       value="<?= generateKodeProduk() ?>"
                                       placeholder="PRD20250122xxxx">
                            </div>
                            
                            <div class="form-group">
                                <label for="nama_produk">
                                    Nama Produk <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="nama_produk" name="nama_produk" 
                                       class="form-control" required
                                       placeholder="Nama produk">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="id_kategori">Kategori</label>
                                <select id="id_kategori" name="id_kategori" class="form-control">
                                    <option value="">- Pilih Kategori -</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id_kategori'] ?>">
                                            <?= $cat['nama_kategori'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="satuan">Satuan</label>
                                <input type="text" id="satuan" name="satuan" 
                                       class="form-control" placeholder="pcs, kg, liter, dll">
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
                                       placeholder="0">
                            </div>
                            
                            <div class="form-group">
                                <label for="harga_jual">
                                    Harga Jual <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="harga_jual" name="harga_jual" 
                                       class="form-control" required
                                       oninput="formatRupiahInput(this)"
                                       placeholder="0">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="stok">
                                    Stok <span style="color: red;">*</span>
                                </label>
                                <input type="number" id="stok" name="stok" 
                                       class="form-control" required min="0" value="0">
                            </div>
                            
                            <div class="form-group">
                                <label for="gambar">Gambar Produk</label>
                                <input type="file" id="gambar" name="gambar" 
                                       class="form-control" accept="image/*"
                                       onchange="previewImage(this)">
                                <img id="image-preview" src="" alt="" 
                                     style="display:none; margin-top:10px; max-width:200px; border-radius:10px;">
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