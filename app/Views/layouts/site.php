<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | Blossom Ladies Hostel</title>
    <meta name="description" content="Blossom Ladies Hostel, Tiruppur: safe, comfortable accommodation for women with homely food.">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="<?= site_url('/') ?>"><strong>BLOSSOM</strong> Ladies Hostel</a>

            <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Show menu">
            <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true">&#9776;</label>

            <nav class="site-nav" aria-label="Main">
                <?php foreach (['home' => ['HOME', '/'], 'about' => ['ABOUT US', 'about'], 'rooms' => ['OUR ROOMS', 'rooms'], 'gallery' => ['GALLERY', 'gallery'], 'contact' => ['CONTACT US', 'contact']] as $key => [$label, $path]): ?>
                    <a href="<?= site_url($path) ?>"<?= $active === $key && $key !== 'home' ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                <?php endforeach ?>
                <?php if (config('SiteContent')->showLoginButton): ?>
                    <a class="login-button" href="<?= site_url('admin/login') ?>">LOGIN</a>
                <?php endif ?>
            </nav>
        </div>
    </header>

    <main>
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
