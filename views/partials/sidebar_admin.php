<?php $active = $active ?? ''; ?>
<div class="sidebar-backdrop" data-close-sidebar></div>
<aside class="sidebar" id="app-sidebar">
    <div class="sidebar-head">
        <a class="brand" href="<?= hal('admin_beranda') ?>">
            <span class="brand-logo"><?= icon('camera', 20) ?></span>
            <span class="brand-text">
                <small>System Access</small>
                <strong class="serif">LOMOLAND</strong>
            </span>
        </a>
        <button type="button" class="icon-btn sidebar-close" data-close-sidebar aria-label="Tutup menu"><?= icon('x', 19) ?></button>
    </div>
    <div class="nav-label">NAVIGASI</div>
    <nav class="nav">
        <a href="<?= hal('admin_beranda') ?>" class="nav-item <?= $active === 'beranda' ? 'active' : '' ?>">
            <?= icon('store', 18) ?><span>Beranda</span>
        </a>
        <a href="<?= hal('admin_produk') ?>" class="nav-item <?= $active === 'produk' ? 'active' : '' ?>">
            <?= icon('box', 18) ?><span>Data Produk</span>
        </a>
    </nav>
    <div class="sidebar-user">
        <span class="avatar avatar-sm">A</span>
        <strong class="serif">Admin</strong>
        <a href="<?= hal('logout') ?>" class="icon-btn" title="Keluar" data-confirm="Yakin ingin keluar?"><?= icon('logout', 18) ?></a>
    </div>
</aside>
