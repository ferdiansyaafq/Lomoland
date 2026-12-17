<?php $reopenEdit = ($formLama && ($formLama['mode'] ?? '') === 'edit') ? $formLama : null; ?>
<div class="modal" id="modal-edit-produk" <?= $reopenEdit ? 'data-reopen=\'' . e(json_encode($reopenEdit)) . '\'' : '' ?>>
    <div class="modal-box modal-sm">
        <div class="modal-head">
            <span class="modal-icon"><?= icon('copy-plus', 20) ?></span>
            <div>
                <h3 class="serif">Update Produk</h3>
                <p>Perbarui data produk ke sistem</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup"><?= icon('x', 20) ?></button>
        </div>
        <form method="POST" action="<?= hal('admin_produk_proses') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="update">
            <div class="field">
                <label>ID Produk <span class="req">*</span></label>
                <input class="input" type="text" name="kode_produk" readonly required>
            </div>
            <div class="field">
                <label>Gambar Produk</label>
                <label class="file-input">
                    <span class="file-btn">Pilih Gambar</span>
                    <span class="file-label" data-file-name>Pilih file untuk mengubah gambar</span>
                    <input type="file" name="gambar" accept="image/png,image/jpeg">
                </label>
            </div>
            <div class="field">
                <label>Nama Produk <span class="req">*</span></label>
                <input class="input" type="text" name="nama_produk" required maxlength="100" placeholder="Nama produk">
            </div>
            <div class="field">
                <label>Kategori <span class="req">*</span></label>
                <div class="select-wrap select-block">
                    <select class="input" name="id_kategori" required>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= (int) $k['id_kategori'] ?>"><?= e(kode_kategori($k['id_kategori']) . ' · ' . $k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= icon('chevron-down', 14) ?>
                </div>
            </div>
            <div class="field">
                <label>Stok <span class="req">*</span></label>
                <input class="input" type="number" name="stok" min="0" max="99999" required placeholder="0">
            </div>
            <div class="field">
                <label>Harga (IDR) <span class="req">*</span></label>
                <div class="input-prefix"><span>Rp</span><input class="input" type="text" name="harga" inputmode="numeric" data-rupiah required placeholder="0"></div>
            </div>
            <button type="submit" class="btn btn-blue btn-block btn-lg">Update produk <?= icon('arrow-right', 17) ?></button>
        </form>
    </div>
</div>
