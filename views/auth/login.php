<span class="auth-version">v 2.0.0</span>
<div class="auth-form-wrap">
    <h2 class="auth-title">Selamat Datang</h2>
    <p class="auth-sub">Masuk ke System Access Lomoland untuk mengelola sistem.</p>

    <?php require BASE_PATH . '/views/partials/pesan.php'; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= hal('login') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <div class="field-label"><label for="username">Username atau Email</label><span class="field-hint">Wajib diisi</span></div>
            <div class="input-icon">
                <?= icon('at', 17) ?>
                <input type="text" id="username" name="username" value="<?= e($username ?? '') ?>" placeholder="admin@lomoland.co.id" required autofocus>
            </div>
        </div>
        <div class="field">
            <div class="field-label"><label for="password">Password</label></div>
            <div class="input-icon">
                <?= icon('lock', 17) ?>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                <button type="button" class="toggle-pass" data-toggle-pass aria-label="Tampilkan password"><?= icon('eye', 18) ?></button>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk <?= icon('arrow-right', 17) ?></button>
        <p class="auth-switch">Belum punya akun? <a href="<?= hal('daftar') ?>">Daftar</a></p>
    </form>
</div>
<p class="auth-copy">© <?= date('Y') ?> Lomoland Official. All rights reserved.</p>
