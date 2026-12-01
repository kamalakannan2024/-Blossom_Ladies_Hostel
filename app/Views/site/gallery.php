<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>

<section class="section">
    <div class="wrap">
        <h1 class="heading"><?= esc($content['gallery_heading']) ?></h1>
        <p class="lead"><?= esc($content['gallery_text']) ?></p>

        <div class="gallery-grid">
            <?php foreach ($photos as $photo): ?>
                <a class="card" href="<?= base_url($photo['image']) ?>" target="_blank" rel="noopener">
                    <img src="<?= base_url($photo['image']) ?>" alt="<?= esc($photo['title'] ?: 'Hostel photo', 'attr') ?>" loading="lazy">
                </a>
            <?php endforeach ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
