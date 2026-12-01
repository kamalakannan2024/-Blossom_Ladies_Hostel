<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>

<section class="section">
    <div class="wrap">
        <p class="label">About Us</p>
        <div class="columns">
            <div>
                <h1 class="heading"><?= esc($content['about_heading']) ?></h1>
                <div class="about-text">
                    <?php foreach (text_paragraphs($content['about_text']) as $index => $paragraph): ?>
                        <?php
                        $paragraph = esc($paragraph);
                        // The design highlights the hostel name where it is first mentioned.
                        if ($index === 0) {
                            $paragraph = preg_replace('/Blossom Ladies Hostel/', '<strong>$0</strong>', $paragraph, 1);
                        }
                        ?>
                        <p><?= $paragraph ?></p>
                    <?php endforeach ?>
                </div>
            </div>

            <div class="facilities">
                <h2 class="heading"><?= esc($content['facilities_heading']) ?></h2>
                <ul class="bullets">
                    <?php foreach (text_lines($content['facilities_points']) as $point): ?>
                        <li><?= esc($point) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php foreach (['food', 'location'] as $block): ?>
    <section class="section">
        <div class="wrap">
            <h2 class="heading"><?= esc($content[$block . '_heading']) ?></h2>
            <p class="lead"><?= esc($content[$block . '_text']) ?></p>
            <ul class="bullets">
                <?php foreach (text_lines($content[$block . '_points']) as $point): ?>
                    <li><?= esc($point) ?></li>
                <?php endforeach ?>
            </ul>
            <?php if (! empty($content[$block . '_outro'])): ?>
                <p class="outro"><?= esc($content[$block . '_outro']) ?></p>
            <?php endif ?>
        </div>
    </section>
<?php endforeach ?>

<section class="section why">
    <div class="wrap">
        <h2 class="heading"><?= esc($content['why_heading']) ?></h2>
        <ul class="bullets">
            <?php foreach (text_lines($content['why_points']) as $point): ?>
                <?php [$name, $detail] = array_pad(explode(':', $point, 2), 2, null); ?>
                <li>
                    <?php if ($detail === null): ?>
                        <?= esc($point) ?>
                    <?php else: ?>
                        <strong><?= esc($name) ?>:</strong> <?= esc(trim($detail)) ?>
                    <?php endif ?>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<?= $this->endSection() ?>
