<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title) ?> | Blossom Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
    <script src="<?= base_url('assets/js/navigation.js') ?>" defer></script>
</head>
<body class="admin">
    <header class="topbar">
        <a href="<?= site_url('admin') ?>"><strong>BLOSSOM</strong> Admin Panel</a>
        <div class="actions">
            <a href="<?= site_url('/') ?>" target="_blank" rel="noopener">View website</a>
            <?= form_open('admin/logout') ?>
                <button type="submit" class="btn">Logout</button>
            <?= form_close() ?>
        </div>
    </header>

    <?php $path = trim(uri_string(), '/'); ?>
    <div class="shell">
        <nav class="sidebar" aria-label="Admin" data-spa-nav="admin">
            <a href="<?= site_url('admin') ?>" class="<?= $path === 'admin' ? 'active' : '' ?>">Dashboard</a>
            <a href="<?= site_url('admin/rooms') ?>" class="<?= $path === 'admin/rooms' ? 'active' : '' ?>">Rooms &amp; Availability</a>
            <a href="<?= site_url('admin/photos') ?>" class="<?= $path === 'admin/photos' ? 'active' : '' ?>">Photos</a>
            <p class="group">Website text</p>
            <?php foreach (config('SiteContent')->groups as $key => $group): ?>
                <a href="<?= site_url('admin/content/' . $key) ?>" class="<?= $path === 'admin/content/' . $key ? 'active' : '' ?>"><?= esc($group['title']) ?></a>
            <?php endforeach ?>
            <p class="group">Account</p>
            <a href="<?= site_url('admin/password') ?>" class="<?= $path === 'admin/password' ? 'active' : '' ?>">Change Password</a>
        </nav>

        <main class="main" data-spa-view="admin" tabindex="-1">
            <h1><?= esc($title) ?></h1>
            <?= view('admin/alerts') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</body>
</html>
