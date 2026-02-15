<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireLogin();

$currentPage = 'penjualan';
$pageTitle = 'Transaksi Baru';

// Get customers
$stmt = $conn->query("SELECT * FROM pelanggan ORDER BY nama ASC");
$customers = $stmt->fetchAll();

// Get products
$stmt = $conn->query("
    SELECT p.*, k.nama_kategori 
    FROM produk p 
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
    WHERE p.stok > 0
    ORDER BY p.nama_produk ASC
");
$products = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $items = $_POST['items'] ?? [];
    $total_harga = 0;
    
    // Calculate total
    foreach ($items as $item) {
        if (!empty($item['id_produk']) && $item['jumlah'] > 0) {
            $stmt = $conn->prepare("SELECT harga_jual FROM produk WHERE id_produk = ?");
            $stmt->execute([$item['id_produk']]);
            $product = $stmt->fetch();
            $subtotal = $product['harga_jual'] * $item['jumlah'];
            $total_harga += $subtotal;
        }
    }
    
    $dibayar = str_replace('.', '', $_POST['dibayar']);
    $kembalian = $dibayar - $total_harga;
    $catatan = sanitize($_POST['catatan']);
    
    if ($kembalian < 0) {
        setFlashMessage('danger', 'Jumlah pembayaran kurang');
    } elseif (empty($items)) {
        setFlashMessage('danger', 'Pilih minimal 1 produk');
    } else {
        try {
            $conn->beginTransaction();
            
            // Insert penjualan
            $stmt = $conn->prepare("
                INSERT INTO penjualan (id_pelanggan, id_user, total_harga, dibayar, kembalian, catatan) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$id_pelanggan, $_SESSION['user_id'], $total_harga, $dibayar, $kembalian, $catatan]);
            $id_penjualan = $conn->lastInsertId();
            
            // Insert detail and update stock
            foreach ($items as $item) {
                if (!empty($item['id_produk']) && $item['jumlah'] > 0) {
                    $stmt = $conn->prepare("SELECT harga_jual, stok FROM produk WHERE id_produk = ?");
                    $stmt->execute([$item['id_produk']]);
                    $product = $stmt->fetch();
                    
                    if ($product['stok'] < $item['jumlah']) {
                        throw new Exception('Stok tidak cukup');
                    }
                    
                    $subtotal = $product['harga_jual'] * $item['jumlah'];
                    
                    // Insert detail
                    $stmt = $conn->prepare("
                        INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, harga_satuan, subtotal) 
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$id_penjualan, $item['id_produk'], $item['jumlah'], $product['harga_jual'], $subtotal]);
                    
                    // Update stock
                    $stmt = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");
                    $stmt->execute([$item['jumlah'], $item['id_produk']]);
                }
            }
            
            $conn->commit();
            setFlashMessage('success', 'Transaksi berhasil disimpan');
            header('Location: detail.php?id=' . $id_penjualan);
            exit;
        } catch (Exception $e) {
            $conn->rollBack();
            setFlashMessage('danger', 'Gagal menyimpan transaksi: ' . $e->getMessage());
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
                        <i class="fas fa-plus"></i> Transaksi Penjualan Baru
                    </h3>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="" id="salesForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="id_pelanggan">
                                    Pelanggan <span style="color: red;">*</span>
                                </label>
                                <select id="id_pelanggan" name="id_pelanggan" class="form-control" required>
                                    <option value="">- Pilih Pelanggan -</option>
                                    <?php foreach ($customers as $customer): ?>
                                        <option value="<?= $customer['id_pelanggan'] ?>">
                                            <?= $customer['nama'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="tanggal">Tanggal</label>
                                <input type="text" class="form-control" value="<?= date('d/m/Y H:i') ?>" readonly>
                            </div>
                        </div>
                        
                        <hr style="margin: 30px 0;">
                        
                        <h4 style="margin-bottom: 20px;">
                            <i class="fas fa-list"></i> Item Produk
                        </h4>
                        
                        <div id="itemContainer">
                            <div class="form-row item-row" style="align-items: end;">
                                <div class="form-group" style="flex: 2;">
                                    <label>Produk</label>
                                    <select name="items[0][id_produk]" class="form-control product-select" onchange="updatePrice(this, 0)">
                                        <option value="">- Pilih Produk -</option>
                                        <?php foreach ($products as $product): ?>
                                            <option value="<?= $product['id_produk'] ?>" 
                                                    data-price="<?= $product['harga_jual'] ?>"
                                                    data-stock="<?= $product['stok'] ?>">
                                                <?= $product['nama_produk'] ?> (Stok: <?= $product['stok'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Jumlah</label>
                                    <input type="number" name="items[0][jumlah]" class="form-control qty-input" 
                                           min="1" value="1" onchange="calculateTotal()">
                                </div>
                                
                                <div class="form-group">
                                    <label>Harga</label>
                                    <input type="text" class="form-control price-display" readonly>
                                </div>
                                
                                <div class="form-group">
                                    <label>Subtotal</label>
                                    <input type="text" class="form-control subtotal-display" readonly>
                                </div>
                                
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-danger" onclick="removeItem(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-sm btn-secondary" onclick="addItem()" style="margin-top: 10px;">
                            <i class="fas fa-plus"></i> Tambah Item
                        </button>
                        
                        <hr style="margin: 30px 0;">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="total_display">Total Harga</label>
                                <input type="text" id="total_display" class="form-control" 
                                       style="font-size: 20px; font-weight: bold; color: #10b981;" readonly>
                            </div>
                            
                            <div class="form-group">
                                <label for="dibayar">
                                    Dibayar <span style="color: red;">*</span>
                                </label>
                                <input type="text" id="dibayar" name="dibayar" class="form-control" 
                                       required oninput="formatRupiahInput(this); calculateChange()">
                            </div>
                            
                            <div class="form-group">
                                <label for="kembalian_display">Kembalian</label>
                                <input type="text" id="kembalian_display" class="form-control" 
                                       style="font-size: 18px; font-weight: bold; color: #3b82f6;" readonly>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control" 
                                      placeholder="Catatan transaksi (opsional)"></textarea>
                        </div>
                        
                        <div class="action-buttons">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Transaksi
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

<script>
let itemCount = 1;
let totalHarga = 0;

function addItem() {
    const container = document.getElementById('itemContainer');
    const newItem = container.children[0].cloneNode(true);
    
    newItem.querySelectorAll('select, input').forEach(input => {
        if (input.tagName === 'SELECT') {
            input.name = `items[${itemCount}][id_produk]`;
            input.selectedIndex = 0;
            input.onchange = function() { updatePrice(this, itemCount); };
        } else if (input.classList.contains('qty-input')) {
            input.name = `items[${itemCount}][jumlah]`;
            input.value = 1;
        } else {
            input.value = '';
        }
    });
    
    container.appendChild(newItem);
    itemCount++;
}

function removeItem(btn) {
    if (document.querySelectorAll('.item-row').length > 1) {
        btn.closest('.item-row').remove();
        calculateTotal();
    }
}

function updatePrice(select, index) {
    const option = select.options[select.selectedIndex];
    const price = option.getAttribute('data-price') || 0;
    const row = select.closest('.item-row');
    
    row.querySelector('.price-display').value = formatRupiah(price);
    calculateTotal();
}

function calculateTotal() {
    totalHarga = 0;
    
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.qty-input');
        const subtotalDisplay = row.querySelector('.subtotal-display');
        
        if (select.value) {
            const price = parseFloat(select.options[select.selectedIndex].getAttribute('data-price') || 0);
            const qty = parseInt(qtyInput.value) || 0;
            const subtotal = price * qty;
            
            subtotalDisplay.value = formatRupiah(subtotal);
            totalHarga += subtotal;
        } else {
            subtotalDisplay.value = '';
        }
    });
    
    document.getElementById('total_display').value = formatRupiah(totalHarga);
    calculateChange();
}

function calculateChange() {
    const dibayar = parseFloat(document.getElementById('dibayar').value.replace(/\./g, '') || 0);
    const kembalian = dibayar - totalHarga;
    document.getElementById('kembalian_display').value = formatRupiah(kembalian >= 0 ? kembalian : 0);
}

function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
}
</script>

<?php include '../views/default/footer.php'; ?>