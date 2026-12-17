<div class="page-head">
    <div>
        <h1 class="page-title">Katalog Produk</h1>
        <p class="page-sub">Temukan kamera analog &amp; aksesori Lomo terbaikmu</p>
    </div>
</div>

<div class="cat-pills">
    <a href="<?= hal('beranda', array_filter(['q' => $cari ?: null])) ?>" class="cat-pill <?= $filterKat === 0 ? 'active' : '' ?>">Semua</a>
    <?php foreach ($kategori as $k): ?>
        <a href="<?= hal('beranda', array_filter(['kategori' => (int) $k['id_kategori'], 'q' => $cari ?: null])) ?>" class="cat-pill <?= $filterKat === (int) $k['id_kategori'] ? 'active' : '' ?>">
            <?= e($k['nama_kategori']) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="catalog-bar">
    <span class="muted">Menampilkan <strong class="text-navy"><?= count($produk) ?> produk</strong></span>
    <form method="GET" action="<?= url('index.php') ?>" class="search">
        <input type="hidden" name="hal" value="beranda">
        <?php if ($filterKat > 0): ?><input type="hidden" name="kategori" value="<?= $filterKat ?>"><?php endif; ?>
        <?= icon('search', 16) ?>
        <input type="search" name="q" value="<?= e($cari) ?>" placeholder="Cari produk..." data-auto-submit>
    </form>
</div>

<?php if (!$produk): ?>
    <div class="card empty-state">
        <p class="muted">Produk tidak ditemukan.</p>
        <a href="<?= hal('beranda') ?>" class="btn btn-navy">Lihat Semua Produk</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($produk as $p): ?>
            <?php
            $stok = (int) $p['stok'];
            $detailJson = json_encode([
                'kode_produk'   => $p['kode_produk'],
                'nama_produk'   => $p['nama_produk'],
                'nama_kategori' => $p['nama_kategori'],
                'harga'         => (int) $p['harga'],
                'harga_fmt'     => rupiah($p['harga']),
                'stok'          => $stok,
                'gambar'        => url($p['gambar']),
            ]);
            ?>
            <div class="card product-card">
                <div class="product-img">
                    <img src="<?= url($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>">
                </div>
                <div class="product-cat-bar"><?= e(strtoupper($p['nama_kategori'])) ?></div>
                <div class="product-body">
                    <h3 class="product-name"><?= e($p['nama_produk']) ?></h3>
                    <p class="product-sku <?= $stok <= 0 ? 'text-danger fw-bold' : '' ?>">
                        <?= $stok > 0 ? "{$stok} stok tersisa" : 'Stok Habis' ?>
                    </p>
                    <p class="product-price"><?= rupiah($p['harga']) ?></p>
                    <div class="product-actions">
                        <button type="button" class="btn btn-outline-navy btn-sm" data-open-detail='<?= e($detailJson) ?>'>Detail</button>
                        <form method="POST" action="<?= hal('keranjang_proses') ?>" class="flex-1">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="hidden" name="kode_produk" value="<?= e($p['kode_produk']) ?>">
                            <input type="hidden" name="jumlah" value="1">
                            <button type="submit" class="btn btn-navy btn-sm btn-block" <?= $stok <= 0 ? 'disabled' : '' ?>>
                                <?= $stok <= 0 ? 'Stok Habis' : '+ Keranjang' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require BASE_PATH . '/views/customer/modal_detail_produk.php'; ?>
