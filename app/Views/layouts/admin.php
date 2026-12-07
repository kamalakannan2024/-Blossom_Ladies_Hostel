<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title) ?> | Blossom Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
    <script src="<?= base_url('assets/js/navigation.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/confirm-popup.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/auth.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/admin-menu.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/password-rules.js') ?>" defer></script>
<link rel="icon" type="image/webp" href="<?= base_url('assets/img/logo-flowers.webp') ?>">
<link rel="apple-touch-icon" href="<?= base_url('assets/img/logo-flowers.webp') ?>">
</head>
<body class="admin">
    <div class="admin-wrapper">
    <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Show menu">
    <header class="topbar">
        <a class="brand" href="<?= site_url('admin') ?>">
            <img src="<?= base_url('assets/img/logo-flowers.webp') ?>" alt="">
            <span><strong>BLOSSOM Ladies Hostel</strong><small>Admin Panel</small></span>
        </a>
        <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true"><span class="icon-open"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="4.6" rx="2.3"/><rect x="3" y="9.7" width="18" height="4.6" rx="2.3"/><rect x="3" y="16.4" width="18" height="4.6" rx="2.3"/></svg></span><span class="icon-close">&#10005;</span></label>
        <div class="actions">
            <a href="<?= site_url('/') ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>View Website</a>
            <?= form_open('admin/logout') ?>
                <button type="submit" class="btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M15 8l4 4-4 4M19 12H9"/></svg>Logout</button>
            <?= form_close() ?>
        </div>
    </header>

    <?php $path = trim(uri_string(), '/'); ?>
    <?php
    // Line icons for the menu, drawn in the current text colour.
    $icon = static function (string $name): string {
        $paths = [
            'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
            'rooms'     => '<path d="M3 19V6M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11" r="2"/>',
            'photos'    => '<rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.6"/><path d="m4 18 5-5 4 4 3-3 4 4"/>',
            'text'      => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5M9 13h6M9 17h6"/>',
            'password'  => '<rect x="5" y="11" width="14" height="10" rx="3"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
            'home'      => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
            'about'     => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
            'roomsText' => '<path d="M3 19V6M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11" r="2"/>',
            'contact'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        ];

        return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
    };
    ?>
    <div class="shell">
        <nav class="sidebar" aria-label="Admin" data-spa-nav="admin">
            <a href="<?= site_url('admin') ?>" class="<?= $path === 'admin' ? 'active' : '' ?>"><?= $icon('dashboard') ?>Dashboard</a>
            <a href="<?= site_url('admin/rooms') ?>" class="<?= $path === 'admin/rooms' ? 'active' : '' ?>"><?= $icon('rooms') ?>Rooms &amp; Availability</a>
            <a href="<?= site_url('admin/photos') ?>" class="<?= $path === 'admin/photos' ? 'active' : '' ?>"><?= $icon('photos') ?>Photos</a>
            <p class="group">Website text</p>
            <?php foreach (config('SiteContent')->groups as $key => $group): ?>
                <?php $contentIcon = ['home' => 'home', 'about' => 'about', 'rooms' => 'roomsText', 'contact' => 'contact'][$key] ?? 'text'; ?>
                <a href="<?= site_url('admin/content/' . $key) ?>" class="<?= $path === 'admin/content/' . $key ? 'active' : '' ?>"><?= $icon($contentIcon) ?><?= esc($group['title']) ?></a>
            <?php endforeach ?>
            <p class="group">Account</p>
            <a href="<?= site_url('admin/password') ?>" class="<?= $path === 'admin/password' ? 'active' : '' ?>"><?= $icon('password') ?>Change Password</a>
        </nav>

        <main class="main" data-spa-view="admin" tabindex="-1">
            <h1><?= esc($title) ?></h1>
            <?= view('admin/alerts') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
    </div>
</body>
</html>
