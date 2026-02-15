<?php $user = getUserInfo(); ?>
<header class="topnav">
    <div class="topnav-left">
        <h2><?= $pageTitle ?? 'Dashboard' ?></h2>
    </div>
    
    <div class="topnav-right">
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
            </div>
            <div class="user-details">
                <span class="user-name"><?= $user['nama_lengkap'] ?></span>
                <span class="user-role"><?= ucfirst($user['role']) ?></span>
            </div>
        </div>
    </div>
</header>