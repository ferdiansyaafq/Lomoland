<?php
$memberSejak = !empty($customer['tanggal_daftar']) ? date('M Y', strtotime($customer['tanggal_daftar'])) : date('M Y');
$utama = $alamatList[0] ?? null;
?>
<div class="profile-layout">
    <aside class="card profile-side">
        <form method="POST" action="<?= hal('profil') ?>" enctype="multipart/form-data" id="form-foto-profil">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="ubah_foto">
            <div class="profile-avatar-wrap">
                <?php if (!empty($customer['foto_profil']) && is_file(BASE_PATH . '/' . $customer['foto_profil'])): ?>
                    <img class="profile-avatar-img" src="<?= asset($customer['foto_profil']) ?>" alt="Foto Profil">
                <?php else: ?>
                    <div class="profile-avatar"><?= e(inisial($customer['nama_lengkap'] ?? 'User')) ?></div>
                <?php endif; ?>
                <label class="profile-cam" title="Ubah foto profil (JPG/PNG maks 2 MB)">
                    <?= icon('camera', 14) ?>
                    <input type="file" name="foto_profil" accept="image/jpeg,image/png" onchange="this.form.submit()" hidden>
                </label>
            </div>
        </form>
        <h2 class="profile-name"><?= e($customer['nama_lengkap'] ?? '-') ?></h2>
        <div class="profile-status">
            <span class="muted">Status Akun</span>
            <span class="status-member"><span class="dot-blue"></span> Member sejak <?= e($memberSejak) ?></span>
        </div>
    </aside>

    <div class="profile-main">
        <form method="POST" action="<?= hal('profil') ?>" class="card profile-card" id="form-profil">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="ubah_profil">
            <div class="profile-card-head">
                <div class="profile-head-left">
                    <span class="head-icon"><?= icon('user', 18) ?></span>
                    <h3>Informasi Pribadi</h3>
                </div>
                <span class="req-note"><span class="req">*</span>Wajib diisi</span>
            </div>

            <div class="field">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input class="input input-soft" type="text" id="nama_lengkap" name="nama_lengkap" value="<?= e($customer['nama_lengkap'] ?? '') ?>" required>
            </div>

            <div class="field-row">
                <div class="field">
                    <div class="field-label">
                        <label for="email">Alamat Email</label>
                        <?php if (!empty($customer['email_terverifikasi'])): ?><span class="field-hint">Terverifikasi</span><?php endif; ?>
                    </div>
                    <input class="input input-soft input-locked" type="email" id="email" value="<?= e($customer['email'] ?? '') ?>" disabled tabindex="-1">
                </div>
                <div class="field">
                    <label for="telepon">No. Handphone (WhatsApp)</label>
                    <input class="input input-soft" type="tel" id="telepon" name="telepon" value="<?= e($customer['telepon'] ?? '') ?>" required>
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input class="input input-soft" type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= e($customer['tanggal_lahir'] ?? '') ?>">
                </div>
                <div class="field">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <div class="select-wrap select-block">
                        <select class="input input-soft" id="jenis_kelamin" name="jenis_kelamin">
                            <option value="Laki-laki" <?= ($customer['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= ($customer['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                        <?= icon('chevron-down', 14) ?>
                    </div>
                </div>
            </div>
        </form>

        <div class="card profile-card">
            <div class="profile-card-head">
                <div class="profile-head-left">
                    <span class="head-icon"><?= icon('map-pin', 18) ?></span>
                    <h3>Alamat Pengiriman Utama</h3>
                </div>
            </div>

            <?php if (!$alamatList): ?>
                <div class="address-box">
                    <div class="address-info">
                        <p class="address-text">Belum ada alamat pengiriman tersimpan.</p>
                    </div>
                    <button type="button" class="btn-soft-blue" data-address-add>Ubah Alamat</button>
                </div>
            <?php else: ?>
                <div class="address-stack">
                    <?php foreach ($alamatList as $al): ?>
                        <?php $alJson = json_encode($al); ?>
                        <div class="address-box">
                            <div class="address-info">
                                <div class="address-title">
                                    <span class="badge-navy"><?= e($al['label_alamat'] . (!empty($al['is_utama']) ? ' (Utama)' : '')) ?></span>
                                    <strong><?= e($al['nama_penerima']) ?></strong>
                                    <span class="muted mono">(<?= e($al['telepon_penerima']) ?>)</span>
                                </div>
                                <p class="address-text"><?= nl2br(e($al['alamat_lengkap'])) ?></p>
                            </div>
                            <button type="button" class="btn-soft-blue" data-address-edit='<?= e($alJson) ?>'>Ubah Alamat</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= hal('profil') ?>" class="address-editor" id="address-editor" hidden>
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="tambah_alamat" data-al-aksi>
                <input type="hidden" name="id_alamat" value="0" data-al-id>
                <div class="field-row">
                    <div class="field">
                        <label>Label Alamat</label>
                        <input class="input input-soft" type="text" name="label_alamat" value="Rumah" data-al-label required>
                    </div>
                    <div class="field">
                        <label>Nama Penerima</label>
                        <input class="input input-soft" type="text" name="nama_penerima" value="<?= e($customer['nama_lengkap'] ?? '') ?>" data-al-nama required>
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label>No. Handphone Penerima</label>
                        <input class="input input-soft" type="tel" name="telepon_penerima" value="<?= e($customer['telepon'] ?? '') ?>" data-al-tel required>
                    </div>
                    <div class="field" style="display:flex;align-items:flex-end;">
                        <label class="check-label"><input type="checkbox" class="chk" name="is_utama" value="1" data-al-utama checked> Jadikan Alamat Utama</label>
                    </div>
                </div>
                <div class="field">
                    <label>Alamat Lengkap</label>
                    <textarea class="input input-soft" name="alamat_lengkap" rows="2" data-al-lengkap required placeholder="Jalan, Kecamatan, Kota, Provinsi, Kode Pos"></textarea>
                </div>
                <div class="profile-actions">
                    <button type="button" class="btn btn-soft" data-address-cancel>Batal</button>
                    <button type="submit" class="btn btn-navy"><?= icon('save', 16) ?> Simpan Alamat</button>
                </div>
            </form>
        </div>

        <div class="profile-actions">
            <a href="<?= hal('profil') ?>" class="btn btn-soft">Batal</a>
            <button type="submit" form="form-profil" class="btn btn-navy"><?= icon('save', 16) ?> Simpan Perubahan</button>
        </div>
    </div>
</div>
