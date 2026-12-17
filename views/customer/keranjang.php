<div class="page-head">
    <div>
        <h1 class="page-title">Keranjang Belanja Anda</h1>
        <p class="page-sub">Kelola barang pilihan Anda sebelum melanjutkan ke proses checkout transaksi.</p>
    </div>
    <span class="pill-dark"><?= icon('bag', 15) ?> Keranjang Aktif (<?= count($items) ?>)</span>
</div>

<?php if (!$items): ?>
    <div class="card empty-state">
        <div class="empty-icon"><?= icon('cart', 36) ?></div>
        <h3>Keranjang Anda Masih Kosong</h3>
        <p class="muted">Jelajahi katalog kamera analog dan tambahkan produk pilihan Anda.</p>
        <a href="<?= hal('beranda') ?>" class="btn btn-navy">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="cart-layout" data-min-ongkir="<?= (int) $minOngkir ?>">
        <div class="cart-box">
            <div class="cart-box-head">
                <label class="check-label">
                    <input type="checkbox" class="chk" data-check-all <?= $jumlahTerpilih === count($items) ? 'checked' : '' ?>>
                    <strong>Pilih Semua (<?= count($items) ?>)</strong>
                </label>
                <span class="pill pill-blue" data-selected-badge><?= $jumlahTerpilih ?> Produk Terpilih</span>
            </div>

            <div class="cart-list">
                <?php foreach ($items as $it): ?>
                    <?php $sub = (int) $it['harga'] * (int) $it['jumlah']; ?>
                    <div class="cart-item" data-cart-item data-price="<?= (int) $it['harga'] ?>" data-qty="<?= (int) $it['jumlah'] ?>">
                        <input type="checkbox" class="chk" name="pilih[]" value="<?= e($it['kode_produk']) ?>" form="form-cart-checkout" data-check-item <?= (int) $it['dipilih'] === 1 ? 'checked' : '' ?>>
                        <span class="cart-thumb"><img src="<?= url($it['gambar']) ?>" alt="<?= e($it['nama_produk']) ?>"></span>
                        <div class="cart-info">
                            <strong class="cart-name"><?= e($it['nama_produk']) ?></strong>
                            <div class="cart-meta">
                                <span>Tersedia <?= (int) $it['stok'] ?> unit</span>
                            </div>
                            <div class="cart-unit-price"><?= rupiah($it['harga']) ?></div>
                        </div>

                        <div class="qty-stepper">
                            <form method="POST" action="<?= hal('keranjang_proses') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="update">
                                <input type="hidden" name="kode_produk" value="<?= e($it['kode_produk']) ?>">
                                <input type="hidden" name="jumlah" value="<?= max(1, (int) $it['jumlah'] - 1) ?>">
                                <button type="submit" aria-label="Kurangi" <?= (int) $it['jumlah'] <= 1 ? 'disabled' : '' ?>><?= icon('minus', 14) ?></button>
                            </form>
                            <span class="qty-val"><?= (int) $it['jumlah'] ?></span>
                            <form method="POST" action="<?= hal('keranjang_proses') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="update">
                                <input type="hidden" name="kode_produk" value="<?= e($it['kode_produk']) ?>">
                                <input type="hidden" name="jumlah" value="<?= min(max(1, (int) $it['stok']), (int) $it['jumlah'] + 1) ?>">
                                <button type="submit" aria-label="Tambah" <?= (int) $it['jumlah'] >= (int) $it['stok'] ? 'disabled' : '' ?>><?= icon('plus', 14) ?></button>
                            </form>
                        </div>

                        <div class="cart-sub">
                            <small>Subtotal</small>
                            <strong><?= rupiah($sub) ?></strong>
                        </div>

                        <form method="POST" action="<?= hal('keranjang_proses') ?>" data-confirm="Hapus <?= e($it['nama_produk']) ?> dari keranjang?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="kode_produk" value="<?= e($it['kode_produk']) ?>">
                            <button type="submit" class="icon-btn icon-btn-muted" title="Hapus"><?= icon('trash', 17) ?></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-box-foot">
                <div class="cart-foot-left">
                    <label class="check-label">
                        <input type="checkbox" class="chk" data-check-all <?= $jumlahTerpilih === count($items) ? 'checked' : '' ?>>
                        <strong>Pilih Semua (<?= count($items) ?>)</strong>
                    </label>
                    <button type="submit" form="form-cart-checkout" name="aksi" value="hapus_terpilih" class="link-muted" data-confirm="Hapus semua produk yang dipilih?">Hapus</button>
                </div>
                <div class="cart-foot-right">
                    <div class="cart-foot-total">
                        <small data-total-label>Total (<?= $jumlahTerpilih ?> produk):</small>
                        <strong data-total-produk><?= rupiah($totalTerpilih) ?></strong>
                    </div>
                    <button type="submit" form="form-cart-checkout" name="aksi" value="checkout" class="btn btn-navy btn-lg">
                        <?= icon('cart', 17) ?> Lanjutkan Transaksi
                    </button>
                </div>
            </div>
        </div>

        <aside class="card summary-card">
            <div class="summary-head">
                <h3>Ringkasan Belanja</h3>
                <span class="pill pill-blue" data-selected-short><?= $jumlahTerpilih ?> Terpilih</span>
            </div>
            <div class="summary-rows">
                <div class="summary-row">
                    <span data-summary-qty>Total Harga (<?= $jumlahTerpilih ?> barang)</span>
                    <strong data-summary-sub><?= rupiah($totalTerpilih) ?></strong>
                </div>
                <div class="summary-row">
                    <span>Diskon Promo</span>
                    <span class="text-blue">- Rp 0</span>
                </div>
                <div class="summary-row">
                    <span>Estimasi Ongkir</span>
                    <strong data-summary-ongkir><?= $jumlahTerpilih > 0 ? 'mulai dari ' . rupiah($minOngkir) : 'Rp 0' ?></strong>
                </div>
            </div>
            <div class="summary-total">
                <strong>Total Sementara</strong>
                <strong class="total-blue" data-summary-grand><?= rupiah($totalTerpilih) ?></strong>
            </div>
            <form method="POST" action="<?= hal('keranjang_proses') ?>" id="form-cart-checkout">
                <?= csrf_field() ?>
            </form>
        </aside>
    </div>
<?php endif; ?>
