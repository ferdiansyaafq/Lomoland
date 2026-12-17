<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin') ?> | Lomoland</title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head>
<body class="theme-admin">
<div class="app">
    <?php require BASE_PATH . '/views/partials/sidebar_admin.php'; ?>
    <div class="main">
        <?php $role = 'admin'; require BASE_PATH . '/views/partials/topbar.php'; ?>
        <main class="content">
            <?php require BASE_PATH . '/views/partials/pesan.php'; ?>
            <?= $content ?>
        </main>
        <?php require BASE_PATH . '/views/partials/footer.php'; ?>
    </div>
</div>
<script src="<?= asset('assets/js/modal.js') ?>"></script>
</body>
</html>
