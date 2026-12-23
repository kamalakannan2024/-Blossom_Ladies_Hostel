<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Blossom Ladies Hostel') ?></title>
    <meta name="description" content="<?= esc($description ?? 'Blossom Ladies Hostel in Tiruppur offers safe accommodation for women, comfortable rooms and homely food.', 'attr') ?>">
    <meta name="robots" content="index, follow">
    <meta name="google-site-verification" content="UHROxFETLjA7qD8ATtiolIuiovM0onXduv_6hFyeOYc">
    <link rel="canonical" href="<?= esc($canonical ?? site_url('/'), 'attr') ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Blossom Ladies Hostel">
    <meta property="og:title" content="<?= esc($title ?? 'Blossom Ladies Hostel', 'attr') ?>">
    <meta property="og:description" content="<?= esc($description ?? 'Blossom Ladies Hostel in Tiruppur offers safe accommodation for women, comfortable rooms and homely food.', 'attr') ?>">
    <meta property="og:url" content="<?= esc($canonical ?? site_url('/'), 'attr') ?>">
    <meta property="og:image" content="<?= esc(base_url('assets/img/LOGO-BLOSSOM.webp'), 'attr') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($title ?? 'Blossom Ladies Hostel', 'attr') ?>">
    <meta name="twitter:description" content="<?= esc($description ?? 'Blossom Ladies Hostel in Tiruppur offers safe accommodation for women, comfortable rooms and homely food.', 'attr') ?>">
    <meta name="twitter:image" content="<?= esc(base_url('assets/img/LOGO-BLOSSOM.webp'), 'attr') ?>">
    <?php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'LodgingBusiness',
        'name' => 'Blossom Ladies Hostel',
        'description' => $description ?? 'Safe and comfortable women\'s hostel accommodation in Tiruppur.',
        'url' => $canonical ?? site_url('/'),
        'image' => base_url('assets/img/LOGO-BLOSSOM.webp'),
        'telephone' => $content['contact_phone'] ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => implode(', ', text_lines($content['contact_address'] ?? '')),
            'addressLocality' => 'Tiruppur',
            'addressRegion' => 'Tamil Nadu',
            'postalCode' => '641603',
            'addressCountry' => 'IN',
        ],
    ];
    ?>
    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <link rel="preload" href="<?= base_url('assets/fonts/BebasNeue-Regular.ttf') ?>" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="<?= base_url('assets/fonts/Carlito-Regular.ttf') ?>" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
    <script src="<?= base_url('assets/js/onepage.js') ?>" defer></script>
    <script src="<?= base_url('assets/js/gallery-carousel.js') ?>" defer></script>
<link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="any">
<link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('assets/img/favicon-48.png') ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= base_url('assets/img/favicon-192.png') ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="<?= site_url('/') ?>#home"><img class="brand-flower" src="<?= base_url('assets/img/logo-flowers.webp') ?>" alt=""><span><strong>BLOSSOM</strong> <span class="brand-sub">Ladies Hostel</span></span></a>

            <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Show menu">
            <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true"><span class="icon-open"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="4.6" rx="2.3"/><rect x="3" y="9.7" width="18" height="4.6" rx="2.3"/><rect x="3" y="16.4" width="18" height="4.6" rx="2.3"/></svg></span><span class="icon-close">&#10005;</span></label>

            <nav class="site-nav" aria-label="Main" data-spa-nav="site">
                <?php
                $navIcons = [
                    'home'    => 'M12 3 2 12h3v8h5v-6h4v6h5v-8h3z',
                    'about'   => 'M12 2 2 7v2h20V7zM4 11v7h3v-7zm6.500 0v7h3v-7zM17 11v7h3v-7zM2 20v2h20v-2z',
                    'rooms'   => 'M2 5h2v9h8V7h6a4 4 0 0 1 4 4v8h-2v-3H4v3H2zm6 2a3 3 0 1 1 0 6 3 3 0 0 1 0-6z',
                    'gallery' => 'M3 3h18v18H3zm2 2v14h14V5zm1 12 4-5 3 3 2-2 3 4z',
                    'contact' => 'M2 5h20v14H2zm2 2v1l8 5 8-5V7l-8 5z',
                ];
                ?>
                <?php foreach (['home' => 'HOME', 'about' => 'ABOUT US', 'rooms' => 'OUR ROOMS', 'gallery' => 'GALLERY', 'contact' => 'CONTACT US'] as $key => $label): ?>
                    <a href="<?= site_url('/') ?>#<?= $key ?>"><svg class="nav-icon" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="<?= $navIcons[$key] ?>"/></svg><?= $label ?></a>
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

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <div>
                <p class="footer-brand"><strong>BLOSSOM</strong> Ladies Hostel</p>
                <p>A Place to Stay, A Space to Grow, A Home to Blossom.<br>Your Safety Is Our Promise, Your Comfort Is Our Priority.</p>
            </div>

            <nav aria-label="Footer">
                <h2>Quick Links</h2>
                <ul>
                    <?php foreach (['home' => 'Home', 'about' => 'About Us', 'rooms' => 'Our Rooms', 'gallery' => 'Gallery', 'contact' => 'Contact Us'] as $key => $label): ?>
                        <li><a href="<?= site_url('/') ?>#<?= $key ?>"><svg class="footer-icon" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="<?= $navIcons[$key] ?>"/></svg><?= $label ?></a></li>
                    <?php endforeach ?>
                </ul>
            </nav>

            <div>
                <h2>Get in Touch</h2>
                <?php if ($callNumber !== ''): ?>
                    <p><svg class="footer-icon" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg>Phone: <a href="tel:<?= esc($callNumber, 'attr') ?>"><?= esc($content['contact_phone']) ?></a></p>
                <?php endif ?>
                <address class="footer-address">
                    <svg class="footer-icon" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.500a2.500 2.500 0 1 1 0-5 2.500 2.500 0 0 1 0 5z"/></svg>
                    <span>
                    <?php foreach (text_lines($content['contact_address'] ?? '') as $line): ?>
                        <?= esc($line) ?><br>
                    <?php endforeach ?>
                </span>
                </address>
            </div>
        </div>
        <p class="footer-copy">&copy; <?= date('Y') ?> Blossom Ladies Hostel. All rights reserved.</p>
    </footer>

    <dialog class="gallery-lightbox" id="photo-lightbox" aria-label="Photo viewer">
        <button class="gallery-lightbox-close" type="button" aria-label="Close photo"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m3 3 10 10M13 3 3 13" /></svg></button>
        <button class="gallery-arrow gallery-arrow-prev" type="button" aria-label="Previous photo" hidden><svg viewBox="0 0 16 24" aria-hidden="true"><path d="m11 3-7 9 7 9" /></svg></button>
        <img src="" alt="">
        <button class="gallery-arrow gallery-arrow-next" type="button" aria-label="Next photo" hidden><svg viewBox="0 0 16 24" aria-hidden="true"><path d="m5 3 7 9-7 9" /></svg></button>
    </dialog>
</body>
</html>
