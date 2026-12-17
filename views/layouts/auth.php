<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Masuk') ?> | Lomoland</title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/auth.css') ?>">
</head>
<body class="theme-auth">
<div class="auth">
    <div class="auth-side">
        <div class="auth-brand">
            <span class="brand-logo brand-logo-glass"><?= icon('camera', 20) ?></span>
            <span class="brand-text"><strong>LOMOLAND</strong><small>Analog Camera &amp; Film</small></span>
        </div>
        <h1 class="auth-headline <?= !empty($headlineSm) ? 'auth-headline-sm' : '' ?>"><?= $headline ?? '' ?></h1>
        <p class="auth-lead"><?= e($lead ?? '') ?></p>
        <img class="auth-hero" src="<?= asset('assets/images/auth-camera.png') ?>" alt="Kamera analog Lomoland">
        <p class="auth-foot"><?= icon('camera', 14) ?> Solusi Operasional Kamera Analog, Digital &amp; Aksesoris Lomography</p>
    </div>

    <div class="auth-panel">
        <?= $content ?>
    </div>
</div>
<script src="<?= asset('assets/js/modal.js') ?>"></script>
</body>
</html>
