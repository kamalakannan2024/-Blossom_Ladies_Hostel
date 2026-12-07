<div id="gallery" class="page-anchor">
<section class="section">
    <div class="wrap">
        <h1 class="heading"><?= esc($content['gallery_heading']) ?></h1>
        <p class="lead"><?= esc($content['gallery_text']) ?></p>

        <?php
        $gallerySlides = array_map(static fn ($photo) => [
            'src' => base_url(webp_image_path($photo['image'])),
            'title' => $photo['title'] ?: 'Hostel photo',
        ], $photos);
        ?>
        <div class="gallery-grid">
            <div class="card gallery-side" aria-hidden="true">
                <img src="<?= base_url('assets/img/flowers.webp') ?>" alt="" loading="lazy">
            </div>

            <div class="gallery-feature" data-gallery-carousel data-slides="<?= esc(json_encode($gallerySlides, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP), 'attr') ?>">
                <?php if ($gallerySlides !== []): ?>
                    <a class="card gallery-current photo-viewer-trigger" href="<?= esc($gallerySlides[0]['src'], 'attr') ?>" data-photo-title="<?= esc($gallerySlides[0]['title'], 'attr') ?>">
                        <img src="<?= esc($gallerySlides[0]['src'], 'attr') ?>" alt="<?= esc($gallerySlides[0]['title'], 'attr') ?>">
                    </a>
                    <?php if (count($gallerySlides) > 1): ?>
                        <button class="gallery-arrow gallery-arrow-prev" type="button" aria-label="Previous photo" hidden><svg viewBox="0 0 16 24" aria-hidden="true"><path d="m11 3-7 9 7 9" /></svg></button>
                        <button class="gallery-arrow gallery-arrow-next" type="button" aria-label="Next photo"><svg viewBox="0 0 16 24" aria-hidden="true"><path d="m5 3 7 9-7 9" /></svg></button>
                    <?php endif ?>
                <?php else: ?>
                    <div class="card gallery-empty" role="status">Photos will appear here when uploaded.</div>
                <?php endif ?>
            </div>

            <div class="card gallery-side" aria-hidden="true">
                <img src="<?= base_url('assets/img/flowers.webp') ?>" alt="" loading="lazy">
            </div>
        </div>
    </div>
</section>
</div>
