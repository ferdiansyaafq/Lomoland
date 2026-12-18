<?php $breadcrumb = $breadcrumb ?? []; ?>
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="icon-btn menu-toggle" data-toggle-sidebar aria-label="Buka menu" aria-expanded="false"><?= icon('menu', 20) ?></button>
        <nav class="breadcrumb">
            <?php foreach ($breadcrumb as $i => $item): ?>
                <?php if ($i > 0): ?><?= icon('chevron-right', 14) ?><?php endif; ?>
                <?php
                $label = is_array($item) ? $item[0] : $item;
                $href  = is_array($item) ? ($item[1] ?? null) : null;
                $isLast = ($i === count($breadcrumb) - 1);
                ?>
                <?php if ($href && !$isLast): ?>
                    <a href="<?= e($href) ?>" class="crumb-link"><?= e($label) ?></a>
                <?php else: ?>
                    <span class="<?= $isLast ? 'current' : '' ?>"><?= e($label) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="topbar-right">
        <span class="date"><?= icon('calendar', 15) ?> <?= e(tanggal_indo()) ?></span>
        <?php if (($role ?? '') === 'customer'): ?>
            <?php $mc = $jumlahKeranjang ?? cart_count(); ?>
            <a href="<?= hal('keranjang') ?>" class="icon-btn mobile-cart-btn" aria-label="Keranjang Belanja">
                <?= icon('cart', 19) ?>
                <?php if ($mc > 0): ?><span class="mobile-cart-badge"><?= (int) $mc ?></span><?php endif; ?>
            </a>
        <?php endif; ?>
        <?php if (($role ?? '') === 'admin'): ?>
            <div class="dropdown">
                <button type="button" class="avatar-btn" data-dropdown>
                    <span class="avatar avatar-light">A</span><?= icon('chevron-down', 14) ?>
                </button>
                <div class="dropdown-menu">
                    <span class="dropdown-head"><?= e($_SESSION['user'] ?? 'Admin') ?></span>
                    <a href="<?= hal('logout') ?>"><?= icon('logout', 16) ?> Keluar</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</header>
