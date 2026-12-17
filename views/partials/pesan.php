<?php if ($f = ambil_flash()): ?>
    <div class="alert alert-<?= e($f['tipe']) ?>" data-autohide><?= e($f['pesan']) ?></div>
<?php endif; ?>
