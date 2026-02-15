<?php
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatTanggal($tanggal) {
    return date('d/m/Y H:i', strtotime($tanggal));
}

function uploadImage($file, $folder = 'images/') {
    $target_dir = __DIR__ . '/../' . $folder;
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($imageFileType, $allowed)) {
        return ['success' => false, 'message' => 'Format file tidak didukung'];
    }
    
    if ($file["size"] > 5000000) {
        return ['success' => false, 'message' => 'Ukuran file terlalu besar (max 5MB)'];
    }
    
    $filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Gagal upload file'];
}

function deleteImage($filename, $folder = 'images/') {
    if ($filename && file_exists(__DIR__ . '/../' . $folder . $filename)) {
        unlink(__DIR__ . '/../' . $folder . $filename);
    }
}

function generateKodeProduk() {
    return 'PRD' . date('Ymd') . rand(1000, 9999);
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getPageTitle($page) {
    $titles = [
        'dashboard' => 'Dashboard',
        'barang' => 'Manajemen Produk',
        'kategori' => 'Manajemen Kategori',
        'pelanggan' => 'Manajemen Pelanggan',
        'penjualan' => 'Transaksi Penjualan'
    ];
    return $titles[$page] ?? 'Halaman';
}
?>