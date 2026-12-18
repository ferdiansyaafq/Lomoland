<?php
$linkHal = function ($p) use ($cari, $filter) {
    return hal('admin_produk', array_filter(['q' => $cari ?: null, 'kategori' => $filter ?: null, 'page' => $p]));
};
$kelasStok = function ($stok) {
    if ($stok <= 0) return 'pill-red';
    if ($stok <= 5) return 'pill-yellow';
    return 'pill-green';
};
?>
<div class="page-head">
    <div>
        <h1 class="page-title serif">Manajemen Produk</h1>
        <p class="page-sub">Kelola katalog, tipe, dan harga produk Lomoland.</p>
    </div>
    <button type="button" class="btn btn-blue" data-open-modal="modal-tambah-produk"><?= icon('plus', 16) ?> Tambah produk</button>
</div>

<div class="stats">
    <div class="card stat"><span>Total produk</span><strong><?= (int) $stat['total'] ?></strong></div>
    <div class="card stat"><span>Tipe produk</span><strong><?= (int) $stat['tipe'] ?></strong></div>
    <div class="card stat"><span>Nilai katalog</span><strong><?= rupiah($stat['nilai'], false) ?></strong></div>
</div>

<div class="card table-card">
    <form class="table-toolbar" method="GET" action="<?= url('index.php') ?>">
        <input type="hidden" name="hal" value="admin_produk">
        <div class="search">
            <?= icon('search', 16) ?>
            <input type="search" name="q" value="<?= e($cari) ?>" placeholder="Cari kode, tipe, atau ID produk..." data-auto-submit>
        </div>
    </form>

    <div class="table-scroll">
        <table class="table table-responsive">
            <thead>
                <tr>
                    <th>ID Produk</th>
                    <th>Produk</th>
                    <th class="center">Kategori</th>
                    <th class="center">Stok</th>
                    <th class="center">Harga</th>
                    <th class="center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$produk): ?>
                <tr><td colspan="6" class="empty-row">Produk tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php foreach ($produk as $p): ?>
                <?php $json = json_encode([
                    'kode_produk' => $p['kode_produk'],
                    'nama_produk' => $p['nama_produk'],
                    'id_kategori' => (int) $p['id_kategori'],
                    'stok'        => (int) $p['stok'],
                    'harga'       => (int) $p['harga'],
                    'gambar'      => $p['gambar'],
                ]); ?>
                <tr>
                    <td class="fw-bold text-navy" data-label="ID Produk"><?= e($p['kode_produk']) ?></td>
                    <td data-label="Produk">
                        <div class="product-cell">
                            <span class="thumb"><img src="<?= url($p['gambar']) ?>" alt=""></span>
                            <span class="fw-semibold text-navy"><?= e($p['nama_produk']) ?></span>
                        </div>
                    </td>
                    <td class="center" data-label="Kategori"><span class="pill pill-blue" title="<?= e($p['nama_kategori']) ?>"><?= e(kode_kategori($p['id_kategori'])) ?></span></td>
                    <td class="center" data-label="Stok"><span class="pill <?= $kelasStok((int) $p['stok']) ?>"><?= (int) $p['stok'] ?></span></td>
                    <td class="center fw-bold text-navy" data-label="Harga"><?= rupiah($p['harga'], false) ?></td>
                    <td class="center" data-label="Aksi">
                        <div class="actions">
                            <button type="button" class="btn-xs btn-edit" data-open-edit='<?= e($json) ?>'><?= icon('edit', 13) ?> Update</button>
                            <form method="POST" action="<?= hal('admin_produk_proses') ?>" data-confirm="Hapus produk <?= e($p['nama_produk']) ?> (<?= e($p['kode_produk']) ?>)?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="kode_produk" value="<?= e($p['kode_produk']) ?>">
                                <button type="submit" class="btn-xs btn-delete"><?= icon('trash', 13) ?> Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="table-foot">
        <span class="muted">
            <?php if ($total): ?>
                Menampilkan <?= $offset + 1 ?>–<?= $offset + count($produk) ?> dari <?= $total ?> produk
            <?php else: ?>Menampilkan 0 produk<?php endif; ?>
        </span>
        <div class="pagination">
            <a class="page-btn <?= $halaman <= 1 ? 'disabled' : '' ?>" href="<?= e($linkHal($halaman - 1)) ?>"><?= icon('chevron-left', 14) ?></a>
            <?php for ($i = 1; $i <= $jumlahHal; $i++): ?>
                <a class="page-btn <?= $i === $halaman ? 'active' : '' ?>" href="<?= e($linkHal($i)) ?>"><?= $i ?></a>
            <?php endfor; ?>
            <a class="page-btn <?= $halaman >= $jumlahHal ? 'disabled' : '' ?>" href="<?= e($linkHal($halaman + 1)) ?>"><?= icon('chevron-right', 14) ?></a>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/admin/modal_edit_produk.php'; ?>
<?php require BASE_PATH . '/views/admin/modal_tambah_produk.php'; ?>
