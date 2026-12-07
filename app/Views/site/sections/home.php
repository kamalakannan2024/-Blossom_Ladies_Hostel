<div id="home" class="page-anchor">
<div class="wrap">
    <h1 class="hero-title"><?= esc($content['hero_title']) ?></h1>

    <div class="hero-grid">
        <div class="card logo-card">
            <img src="<?= base_url('assets/img/LOGO-BLOSSOM.webp') ?>" alt="">
            <p class="logo-name">Blossom</p>
            <p class="logo-sub">Ladies Hostel</p>
        </div>

        <div class="card hero-main">
            <img src="<?= base_url('assets/img/Home_pic_bg.webp') ?>" alt="">
            <ul class="hero-lines">
                <?php foreach (text_lines($content['hero_lines']) as $line): ?>
                    <li><?= esc($line) ?></li>
                <?php endforeach ?>
            </ul>
        </div>

        <div class="thumbs">
            <?php foreach (array_values($thumbs) as $i => $thumb): ?>
                <a class="card photo-viewer-trigger" href="<?= base_url(webp_image_path($thumb['image'])) ?>" data-photo-title="<?= esc($thumb['title'] ?: 'Hostel photo', 'attr') ?>"<?= $i >= 4 ? ' hidden' : '' ?>>
                    <img<?= $i >= 4 ? ' loading="lazy"' : '' ?> src="<?= base_url(webp_image_path($thumb['image'])) ?>" alt="<?= esc($thumb['title'] ?: 'Hostel photo', 'attr') ?>">
                </a>
            <?php endforeach ?>
        </div>
    </div>
</div>
</div>
