<?php if ($detailTrx): ?>
    <div class="step-bar">
        <p class="muted">Pesanan Anda telah diterima dan tersimpan ke sistem Lomoland.</p>
        <div class="step-indicator">
            <span class="muted">Tahap 3 dari 3: Pesanan Dikonfirmasi</span>
            <span class="progress-track"><span class="progress-fill" style="width:100%"></span></span>
        </div>
    </div>

    <div class="card trx-card">
        <div class="confirm-banner">
            <span class="confirm-icon"><?= icon('check-circle', 32) ?></span>
            <div>
                <h2>Pesanan Berhasil Dibuat!</h2>
                <p class="muted">Kode Transaksi: <strong class="text-navy mono">#<?= e($detailTrx['kode_transaksi']) ?></strong> &bull; Status: <span class="pill pill-green"><?= e($detailTrx['status_transaksi']) ?></span></p>
            </div>
        </div>

        <div class="detail-specs" style="margin-bottom:20px;">
            <div class="spec-row"><span>Penerima</span><strong><?= e($detailTrx['nama_penerima']) ?> (<?= e($detailTrx['telepon_penerima']) ?>)</strong></div>
            <div class="spec-row"><span>Email</span><strong><?= e($detailTrx['email_penerima']) ?></strong></div>
            <div class="spec-row"><span>Alamat Pengiriman</span><strong><?= e($detailTrx['alamat_pengiriman']) ?></strong></div>
            <div class="spec-row"><span>Ekspedisi</span><strong><?= e($detailTrx['nama_metode'] . ' — ' . $detailTrx['layanan']) ?></strong></div>
        </div>

        <div class="trx-items" style="margin-bottom:20px;">
            <?php foreach ($detailItems as $it): ?>
                <div class="trx-item">
                    <span class="cart-thumb"><img src="<?= url($it['gambar']) ?>" alt=""></span>
                    <div class="trx-item-info">
                        <small class="muted-upper"><?= e($it['nama_kategori']) ?></small>
                        <strong><?= e($it['nama_produk']) ?></strong>
                        <span class="muted mono"><?= (int) $it['jumlah'] ?> × <?= rupiah($it['harga_satuan']) ?></span>
                    </div>
                    <div class="trx-item-price">
                        <strong><?= rupiah((int) $it['harga_satuan'] * (int) $it['jumlah']) ?></strong>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="trx-summary">
            <div class="trx-sum-row"><span>Subtotal Produk</span><strong class="mono"><?= rupiah($detailTrx['subtotal']) ?></strong></div>
            <div class="trx-sum-row"><span>Diskon Promo</span><strong class="mono">- <?= rupiah($detailTrx['diskon']) ?></strong></div>
            <div class="trx-sum-row"><span>Biaya Ongkir (<?= e($detailTrx['nama_metode']) ?>)</span><strong class="mono"><?= rupiah($detailTrx['ongkir']) ?></strong></div>
            <div class="trx-sum-total"><strong>Total Pesanan</strong><strong class="total-blue mono"><?= rupiah($detailTrx['total']) ?></strong></div>
        </div>

        <div class="trx-foot" style="gap:10px;">
            <a href="<?= hal('transaksi') ?>" class="btn btn-outline-navy">Riwayat Transaksi</a>
            <a href="<?= hal('beranda') ?>" class="btn btn-navy">Kembali ke Beranda</a>
        </div>
    </div>

<?php elseif ($items): ?>
    <?php
    $metodeAktif = $metodeList[0] ?? ['nama_metode' => '-', 'tarif' => 0];
    foreach ($metodeList as $m) {
        if ((int) $m['id_metode'] === (int) $form['id_metode']) {
            $metodeAktif = $m;
            break;
        }
    }
    ?>
    <div class="step-bar">
        <p class="muted">Lengkapi data pengiriman untuk konfirmasi dan proses pesanan.</p>
        <div class="step-indicator">
            <span class="muted">Tahap 2 dari 3: Formulir Pengiriman</span>
            <span class="progress-track"><span class="progress-fill" style="width:66%"></span></span>
        </div>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= hal('transaksi') ?>" class="card trx-card" novalidate>
        <?= csrf_field() ?>
        <div class="trx-head">
            <div>
                <div class="trx-title-row">
                    <h2>Formulir Transaksi</h2>
                    <span class="pill pill-gray mono"><?= e($draftCode) ?></span>
                </div>
                <p class="muted">Pastikan informasi alamat penerima dan kontak sudah sesuai untuk pengiriman ekspedisi.</p>
            </div>
            <span class="pill pill-blue"><?= icon('truck', 15) ?> Pengiriman Domestik</span>
        </div>

        <div class="field">
            <label for="nama_penerima">Nama Lengkap Penerima <span class="req">*</span></label>
            <div class="input-icon">
                <?= icon('user', 16) ?>
                <input type="text" id="nama_penerima" name="nama_penerima" value="<?= e($form['nama_penerima']) ?>" required>
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="email_penerima">Alamat E-mail <span class="req">*</span></label>
                <div class="input-icon">
                    <?= icon('mail', 16) ?>
                    <input type="email" id="email_penerima" name="email_penerima" value="<?= e($form['email_penerima']) ?>" required>
                </div>
            </div>
            <div class="field">
                <label for="telepon_penerima">No. Handphone / WhatsApp <span class="req">*</span></label>
                <div class="input-icon">
                    <?= icon('phone', 16) ?>
                    <input type="tel" id="telepon_penerima" name="telepon_penerima" value="<?= e($form['telepon_penerima']) ?>" required>
                </div>
            </div>
        </div>

        <div class="field">
            <label for="alamat_pengiriman">Alamat Lengkap Pengiriman <span class="req">*</span></label>
            <div class="input-icon input-icon-top">
                <?= icon('map-pin', 16) ?>
                <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required><?= e($form['alamat_pengiriman']) ?></textarea>
            </div>
        </div>

        <div class="trx-section">
            <div class="trx-sec-head">
                <strong>Detail Produk Terpilih</strong>
                <span class="muted"><?= count($items) ?> Jenis Barang</span>
            </div>
            <div class="trx-items">
                <?php foreach ($items as $it): ?>
                    <div class="trx-item">
                        <span class="cart-thumb"><img src="<?= url($it['gambar']) ?>" alt=""></span>
                        <div class="trx-item-info">
                            <small class="muted-upper"><?= e($it['nama_kategori']) ?></small>
                            <strong><?= e($it['nama_produk']) ?></strong>
                            <span class="muted mono"><?= (int) $it['jumlah'] ?> × <?= rupiah($it['harga']) ?></span>
                        </div>
                        <div class="trx-item-price">
                            <strong><?= rupiah((int) $it['harga'] * (int) $it['jumlah']) ?></strong>
                            <span class="badge-ready">Tersedia</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="trx-section">
            <div class="trx-sec-head">
                <strong>Metode Pengiriman / Ekspedisi <span class="req">*</span></strong>
            </div>
            <div class="ship-grid">
                <?php foreach ($metodeList as $m): ?>
                    <?php $aktif = ((int) $form['id_metode'] === (int) $m['id_metode']); ?>
                    <label class="ship-card <?= $aktif ? 'active' : '' ?>" data-ship-card data-name="<?= e($m['nama_metode']) ?>" data-tarif="<?= (int) $m['tarif'] ?>">
                        <input type="radio" name="id_metode" value="<?= (int) $m['id_metode'] ?>" <?= $aktif ? 'checked' : '' ?>>
                        <div class="ship-top">
                            <strong><?= e($m['nama_metode']) ?></strong>
                            <span class="ship-radio"><?= icon('check', 12) ?></span>
                        </div>
                        <small class="muted"><?= e($m['layanan']) ?></small>
                        <div class="ship-price mono"><?= rupiah($m['tarif']) ?></div>
                        <small class="muted">Estimasi <?= (int) $m['estimasi_min_hari'] ?> - <?= (int) $m['estimasi_maks_hari'] ?> Hari</small>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="trx-summary" data-trx-subtotal="<?= (int) $subtotal ?>">
            <div class="trx-sum-row"><span>Subtotal Produk</span><strong class="mono"><?= rupiah($subtotal) ?></strong></div>
            <div class="trx-sum-row"><span>Diskon Promo</span><strong class="mono">- Rp 0</strong></div>
            <div class="trx-sum-row">
                <span>Biaya Ongkir (<span data-ongkir-nama><?= e($metodeAktif['nama_metode']) ?></span>)</span>
                <strong class="mono" data-ongkir-harga><?= rupiah($metodeAktif['tarif']) ?></strong>
            </div>
            <div class="trx-sum-total">
                <strong>Total Pesanan</strong>
                <strong class="total-blue mono" data-trx-total><?= rupiah($subtotal + (int) $metodeAktif['tarif']) ?></strong>
            </div>
        </div>

        <div class="trx-foot">
            <button type="submit" class="btn btn-navy btn-lg">Konfirmasi Pesanan <?= icon('arrow-right', 17) ?></button>
        </div>
    </form>

<?php else: ?>
    <div class="page-head">
        <div>
            <h1 class="page-title">Riwayat Transaksi</h1>
            <p class="page-sub">Belum ada produk di keranjang untuk di-checkout. Berikut riwayat pesanan Anda.</p>
        </div>
        <a href="<?= hal('beranda') ?>" class="btn btn-navy">Belanja Sekarang</a>
    </div>
    <div class="card table-card">
        <div class="table-scroll">
            <table class="table table-responsive">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Penerima</th>
                        <th class="center">Ekspedisi</th>
                        <th class="center">Total</th>
                        <th class="center">Status</th>
                        <th class="center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$riwayat): ?>
                    <tr><td colspan="6" class="empty-row">Belum ada transaksi yang tercatat.</td></tr>
                <?php endif; ?>
                <?php foreach ($riwayat as $r): ?>
                    <tr>
                        <td class="fw-bold text-navy mono" data-label="Kode Transaksi">#<?= e($r['kode_transaksi']) ?></td>
                        <td class="fw-semibold text-navy" data-label="Penerima"><?= e($r['nama_penerima']) ?></td>
                        <td class="center" data-label="Ekspedisi"><span class="pill pill-blue"><?= e($r['nama_metode']) ?></span></td>
                        <td class="center fw-bold text-navy" data-label="Total"><?= rupiah($r['total']) ?></td>
                        <td class="center" data-label="Status"><span class="pill pill-green"><?= e($r['status_transaksi']) ?></span></td>
                        <td class="center" data-label="Aksi"><a class="btn-xs btn-edit" href="<?= hal('transaksi', ['detail' => $r['kode_transaksi']]) ?>">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
