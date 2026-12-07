<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title) ?> | Blossom Ladies Hostel</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
    <script src="<?= base_url('assets/js/auth.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/password-rules.js') ?>" defer></script>
<link rel="icon" type="image/webp" href="<?= base_url('assets/img/logo-flowers.webp') ?>">
<link rel="apple-touch-icon" href="<?= base_url('assets/img/logo-flowers.webp') ?>">
</head>
<body class="auth-page">
    <div class="auth-split">
        <section class="auth-brand">
            <img class="auth-logo" src="<?= base_url('assets/img/blossom_logo.webp') ?>" alt="Blossom Ladies Hostel">
            <h2>A <span>smarter</span> way to manage<br>your hostel's online presence</h2>
        </section>

        <main class="auth-panel">
            <div class="auth-card">
                <h1><?= esc($title) ?></h1>
                <p class="auth-sub"><?= $this->renderSection('subtitle') ?></p>

                <?= view('admin/alerts') ?>
                <?= $this->renderSection('content') ?>

                <p class="auth-back"><a href="<?= site_url('/') ?>">&larr; Back to website</a></p>
            </div>
        </main>
    </div>
</body>
</html>
