<?php
$active = $active ?? '';
$jumlahKeranjang = cart_count();
$menu = [
    'beranda'   => ['Beranda', 'store', hal('beranda')],
    'keranjang' => ['Keranjang', 'cart', hal('keranjang')],
    'transaksi' => ['Transaksi', 'receipt', hal('transaksi')],
    'profil'    => ['Profil', 'user', hal('profil')],
];
?>
<div class="sidebar-backdrop" data-close-sidebar></div>
<aside class="sidebar" id="app-sidebar">
    <div class="sidebar-head">
        <a class="brand" href="<?= hal('beranda') ?>">
            <span class="brand-logo"><?= icon('camera', 20) ?></span>
            <span class="brand-text">
                <strong>LOMOLAND</strong>
                <small>Analog Camera &amp; Film</small>
            </span>
        </a>
        <button type="button" class="icon-btn sidebar-close" data-close-sidebar aria-label="Tutup menu"><?= icon('x', 19) ?></button>
    </div>
    <nav class="nav">
        <?php foreach ($menu as $key => [$label, $ic, $href]): ?>
            <a href="<?= $href ?>" class="nav-item <?= $active === $key ? 'active' : '' ?>">
                <?= icon($ic, 18) ?>
                <span><?= e($label) ?></span>
                <?php if ($key === 'keranjang' && $jumlahKeranjang > 0): ?>
                    <span class="nav-badge"><?= $jumlahKeranjang ?></span>
                <?php elseif ($key === 'transaksi' && $active === 'transaksi'): ?>
                    <span class="nav-dot"></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-user">
        <span class="avatar"><?= icon('user', 16) ?></span>
        <span class="sidebar-user-text">
            <strong><?= e($_SESSION['customer_nama'] ?? 'Customer') ?></strong>
            <small>Customer</small>
        </span>
        <a href="<?= hal('logout') ?>" class="icon-btn" title="Keluar" data-confirm="Yakin ingin keluar?"><?= icon('logout', 18) ?></a>
    </div>
</aside>
