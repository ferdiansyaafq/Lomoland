<?php $breadcrumb = $breadcrumb ?? []; ?>
<header class="topbar">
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
    <div class="topbar-right">
        <span class="date"><?= icon('calendar', 15) ?> <?= e(tanggal_indo()) ?></span>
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
