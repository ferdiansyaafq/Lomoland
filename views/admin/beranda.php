<div class="page-head">
    <div>
        <h1 class="page-title serif">Beranda Administrator</h1>
        <p class="page-sub">Ringkasan inventaris produk dan transaksi terbaru Lomoland.</p>
    </div>
    <a href="<?= hal('admin_produk') ?>" class="btn btn-blue"><?= icon('box', 16) ?> Kelola Data Produk</a>
</div>

<div class="stats">
    <div class="card stat"><span>Total produk</span><strong><?= (int) $stat['total'] ?></strong></div>
    <div class="card stat"><span>Nilai katalog</span><strong><?= rupiah($stat['nilai'], false) ?></strong></div>
    <div class="card stat"><span>Total transaksi</span><strong><?= (int) ($trxStat['total_trx'] ?? 0) ?></strong></div>
</div>

<div class="card table-card">
    <div class="table-toolbar">
        <div>
            <h3 class="serif text-navy" style="font-size:1.1rem;">Transaksi Terbaru</h3>
            <p class="muted" style="font-size:.85rem;">Pesanan yang masuk dari customer.</p>
        </div>
        <span class="pill pill-blue">Omzet: <?= rupiah($trxStat['total_omzet'] ?? 0, false) ?></span>
    </div>
    <div class="table-scroll">
        <table class="table table-responsive">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Nama Penerima</th>
                    <th class="center">Ekspedisi</th>
                    <th class="center">Total Item</th>
                    <th class="center">Total</th>
                    <th class="center">Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$recent): ?>
                <tr><td colspan="6" class="empty-row">Belum ada transaksi masuk.</td></tr>
            <?php endif; ?>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td class="fw-bold text-navy" data-label="Kode Transaksi">#<?= e($r['kode_transaksi']) ?></td>
                    <td class="fw-semibold text-navy" data-label="Nama Penerima"><?= e($r['nama_penerima']) ?></td>
                    <td class="center" data-label="Ekspedisi"><span class="pill pill-blue"><?= e($r['nama_metode']) ?></span></td>
                    <td class="center" data-label="Total Item"><?= (int) $r['total_item'] ?> unit</td>
                    <td class="center fw-bold text-navy" data-label="Total"><?= rupiah($r['total'], false) ?></td>
                    <td class="center" data-label="Status"><span class="pill pill-green"><?= e($r['status_transaksi']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
