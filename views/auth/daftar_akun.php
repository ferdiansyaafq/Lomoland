<?php
$err = function ($key) use ($errors) {
    return isset($errors[$key]) ? '<small class="field-error">' . e($errors[$key]) . '</small>' : '';
};
?>
<div class="auth-form-wrap">
    <div class="auth-heading">
        <span class="auth-heading-icon"><?= icon('user', 24) ?></span>
        <div>
            <h2 class="auth-title auth-title-navy">Daftar Akun</h2>
            <p class="auth-sub">Isi data diri Anda untuk membuat akun di Lomoland.</p>
        </div>
    </div>

    <form method="POST" action="<?= hal('daftar') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
            <div class="input-icon <?= isset($errors['nama_lengkap']) ? 'has-error' : '' ?>">
                <?= icon('user', 17) ?>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= e($old['nama_lengkap'] ?? '') ?>" placeholder="Masukkan nama lengkap Anda" required>
            </div>
            <?= $err('nama_lengkap') ?>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="email">Email <span class="req">*</span></label>
                <div class="input-icon <?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <?= icon('mail', 17) ?>
                    <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="contoh@email.com" required>
                </div>
                <?= $err('email') ?>
            </div>
            <div class="field">
                <label for="telepon">No. Handphone / WhatsApp <span class="req">*</span></label>
                <div class="input-icon <?= isset($errors['telepon']) ? 'has-error' : '' ?>">
                    <?= icon('phone', 17) ?>
                    <input type="tel" id="telepon" name="telepon" value="<?= e($old['telepon'] ?? '') ?>" placeholder="081234567890" required>
                </div>
                <?= $err('telepon') ?>
            </div>
        </div>
        <div class="field">
            <label for="password">Password <span class="req">*</span></label>
            <div class="input-icon <?= isset($errors['password']) ? 'has-error' : '' ?>">
                <?= icon('lock', 17) ?>
                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                <button type="button" class="toggle-pass" data-toggle-pass aria-label="Tampilkan password"><?= icon('eye-off', 18) ?></button>
            </div>
            <?= $err('password') ?>
        </div>
        <div class="field">
            <label for="konfirmasi">Konfirmasi Password <span class="req">*</span></label>
            <div class="input-icon <?= isset($errors['konfirmasi']) ? 'has-error' : '' ?>">
                <?= icon('lock', 17) ?>
                <input type="password" id="konfirmasi" name="konfirmasi" placeholder="Konfirmasi password Anda" required>
                <button type="button" class="toggle-pass" data-toggle-pass aria-label="Tampilkan password"><?= icon('eye-off', 18) ?></button>
            </div>
            <?= $err('konfirmasi') ?>
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg"><?= icon('user-plus', 18) ?> Daftar Sekarang <?= icon('arrow-right', 17) ?></button>
        <p class="auth-switch">Sudah punya akun? <a href="<?= hal('login') ?>">Masuk</a></p>
    </form>
</div>
