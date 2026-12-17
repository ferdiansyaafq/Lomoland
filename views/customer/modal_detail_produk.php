<div class="modal" id="modal-detail">
    <div class="modal-box modal-detail">
        <button type="button" class="modal-close modal-close-abs" data-close-modal aria-label="Tutup"><?= icon('x', 20) ?></button>
        <div class="detail-grid">
            <div class="detail-img-wrap">
                <img src="<?= asset('assets/images/Lomo LC-A.png') ?>" alt="" data-d-img>
            </div>
            <div class="detail-info">
                <h2 class="detail-title" data-d-title>-</h2>
                <p class="detail-sku" data-d-stok-sub>- stok tersisa</p>

                <div class="detail-specs">
                    <div class="spec-row"><span>Kategori</span><strong data-d-kat>-</strong></div>
                    <div class="spec-row"><span>Ketersediaan Stok</span><strong data-d-stok-val>-</strong></div>
                    <div class="spec-row"><span>Harga Satuan</span><strong data-d-harga>-</strong></div>
                </div>

                <form method="POST" action="<?= hal('keranjang_proses') ?>" id="form-detail-cart">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="tambah" data-d-aksi>
                    <input type="hidden" name="kode_produk" value="" data-d-kode-input>
                    <div class="detail-qty">
                        <label>Jumlah:</label>
                        <div class="qty-stepper">
                            <button type="button" data-d-minus aria-label="Kurangi"><?= icon('minus', 14) ?></button>
                            <input type="number" name="jumlah" value="1" min="1" max="99" class="qty-val-input" data-d-qty readonly>
                            <button type="button" data-d-plus aria-label="Tambah"><?= icon('plus', 14) ?></button>
                        </div>
                    </div>
                    <div class="detail-btns">
                        <button type="submit" class="btn btn-outline-navy flex-1" data-d-btn-cart>+ Tambah ke Keranjang</button>
                        <button type="submit" class="btn btn-navy flex-1" data-d-btn-buy>Beli Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
