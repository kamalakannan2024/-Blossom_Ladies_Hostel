<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | Blossom Ladies Hostel</title>
    <meta name="description" content="Blossom Ladies Hostel, Tiruppur: safe, comfortable accommodation for women with homely food.">
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
    <script src="<?= base_url('assets/js/onepage.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/gallery-carousel.js') ?>" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="<?= site_url('/') ?>#home"><strong>BLOSSOM</strong> Ladies Hostel</a>

            <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Show menu">
            <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true">&#9776;</label>

            <nav class="site-nav" aria-label="Main" data-spa-nav="site">
                <?php foreach (['home' => 'HOME', 'about' => 'ABOUT US', 'rooms' => 'OUR ROOMS', 'gallery' => 'GALLERY', 'contact' => 'CONTACT US'] as $key => $label): ?>
                    <a href="<?= site_url('/') ?>#<?= $key ?>"><?= $label ?></a>
                <?php endforeach ?>
                <?php if (config('SiteContent')->showLoginButton): ?>
                    <a class="login-button" href="<?= site_url('admin/login') ?>" data-spa-ignore>LOGIN</a>
                <?php endif ?>
            </nav>
        </div>
    </header>

    <main data-spa-view="site" tabindex="-1">
        <?= $this->renderSection('content') ?>
    </main>

    <?php $callNumber = preg_replace('/[^0-9+]/', '', (string) ($content['contact_phone'] ?? '')); ?>
    <?php if ($callNumber !== ''): ?>
        <a class="call-fab" href="tel:<?= esc($callNumber, 'attr') ?>" aria-label="Call us: <?= esc($content['contact_phone'], 'attr') ?>" title="Call us" data-spa-ignore>
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg>
            <span>Call Us</span>
        </a>
    <?php endif ?>

    <dialog class="gallery-lightbox" id="photo-lightbox" aria-label="Photo viewer">
        <button class="gallery-lightbox-close" type="button" aria-label="Close photo"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m3 3 10 10M13 3 3 13" /></svg></button>
        <img src="" alt="">
    </dialog>
</body>
</html>
