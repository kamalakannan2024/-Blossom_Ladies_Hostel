<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>

<div class="wrap">
    <h1 class="hero-title"><?= esc($content['hero_title']) ?></h1>

    <div class="hero-grid">
        <div class="card logo-card">
            <img src="<?= base_url('assets/img/logo-card.jpg') ?>" alt="Blossom Ladies Hostel">
        </div>

        <div class="card hero-main">
            <?php if ($main): ?>
                <img src="<?= base_url($main['image']) ?>" alt="<?= esc($main['title'], 'attr') ?>">
            <?php endif ?>
            <ul class="hero-lines">
                <?php foreach (text_lines($content['hero_lines']) as $line): ?>
                    <li><?= esc($line) ?></li>
                <?php endforeach ?>
            </ul>
        </div>

        <div class="thumbs">
            <?php foreach ($thumbs as $thumb): ?>
                <a class="card" href="<?= site_url('gallery') ?>">
                    <img src="<?= base_url($thumb['image']) ?>" alt="<?= esc($thumb['title'] ?: 'Hostel photo', 'attr') ?>">
                </a>
            <?php endforeach ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
