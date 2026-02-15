<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-chart-line"></i> <?= APP_NAME ?>
        </div>
    </div>
    
    <nav class="sidebar-menu">
        <a href="<?= APP_URL ?>/admin/index.php" class="menu-item <?= $currentPage == 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="<?= APP_URL ?>/barang/index.php" class="menu-item <?= $currentPage == 'barang' ? 'active' : '' ?>">
            <i class="fas fa-box"></i>
            <span>Produk</span>
        </a>
        
        <a href="<?= APP_URL ?>/kategori/index.php" class="menu-item <?= $currentPage == 'kategori' ? 'active' : '' ?>">
            <i class="fas fa-tags"></i>
            <span>Kategori</span>
        </a>
        
        <a href="<?= APP_URL ?>/pelanggan/index.php" class="menu-item <?= $currentPage == 'pelanggan' ? 'active' : '' ?>">
            <i class="fas fa-users"></i>
            <span>Pelanggan</span>
        </a>
        
        <a href="<?= APP_URL ?>/penjualan/index.php" class="menu-item <?= $currentPage == 'penjualan' ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>Penjualan</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <a href="<?= APP_URL ?>/logout.php" class="menu-item" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>