<?php $reopenTambah = ($formLama && ($formLama['mode'] ?? '') === 'tambah') ? $formLama : null; ?>
<div class="modal" id="modal-tambah-produk" <?= $reopenTambah ? 'data-reopen=\'' . e(json_encode($reopenTambah)) . '\'' : '' ?>>
    <div class="modal-box modal-sm">
        <div class="modal-head">
            <span class="modal-icon"><?= icon('plus', 20) ?></span>
            <div>
                <h3 class="serif">Tambah Produk</h3>
                <p>Tambahkan produk baru ke katalog Lomoland</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup"><?= icon('x', 20) ?></button>
        </div>
        <form method="POST" action="<?= hal('admin_produk_proses') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">
            <div class="field">
                <label>ID Produk <span class="req">*</span></label>
                <input class="input" type="text" name="kode_produk" value="<?= e($reopenTambah['kode_produk'] ?? $kodeBaru) ?>" required pattern="[A-Za-z]{3}-[0-9]{3}" maxlength="10" placeholder="LOM-009">
            </div>
            <div class="field">
                <label>Gambar Produk</label>
                <label class="file-input">
                    <span class="file-btn">Pilih Gambar</span>
                    <span class="file-label" data-file-name>Pilih file gambar (JPG/PNG maks 2 MB)</span>
                    <input type="file" name="gambar" accept="image/png,image/jpeg">
                </label>
            </div>
            <div class="field">
                <label>Nama Produk <span class="req">*</span></label>
                <input class="input" type="text" name="nama_produk" value="<?= e($reopenTambah['nama_produk'] ?? '') ?>" required maxlength="100" placeholder="Contoh: Kamera Film Klasik">
            </div>
            <div class="field">
                <label>Kategori <span class="req">*</span></label>
                <div class="select-wrap select-block">
                    <select class="input" name="id_kategori" required>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= (int) $k['id_kategori'] ?>" <?= ((int) ($reopenTambah['id_kategori'] ?? 0) === (int) $k['id_kategori']) ? 'selected' : '' ?>>
                                <?= e(kode_kategori($k['id_kategori']) . ' · ' . $k['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= icon('chevron-down', 14) ?>
                </div>
            </div>
            <div class="field">
                <label>Stok <span class="req">*</span></label>
                <input class="input" type="number" name="stok" value="<?= e($reopenTambah['stok'] ?? 1) ?>" min="0" max="99999" required>
            </div>
            <div class="field">
                <label>Harga (IDR) <span class="req">*</span></label>
                <div class="input-prefix"><span>Rp</span><input class="input" type="text" name="harga" value="<?= !empty($reopenTambah['harga']) ? number_format((int) $reopenTambah['harga'], 0, ',', '.') : '' ?>" inputmode="numeric" data-rupiah required placeholder="0"></div>
            </div>
            <button type="submit" class="btn btn-blue btn-block btn-lg">Simpan produk <?= icon('arrow-right', 17) ?></button>
        </form>
    </div>
</div>
