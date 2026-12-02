<div id="contact" class="page-anchor">
<?php
$address = text_lines($content['contact_address']);
$defaultMapLink = 'https://www.google.com/maps/place/11%C2%B007%2702.6%22N+77%C2%B019%2753.5%22E/@11.1173765,77.3289397,754m/data=!3m2!1e3!4b1!4m4!3m3!8m2!3d11.1173765!4d77.3315146?hl=en';
$mapLink = $content['map_url'] !== '' ? $content['map_url'] : $defaultMapLink;
$mapEmbedQuery = '11.1173765,77.3315146';
$website = preg_replace('#^https?://#i', '', $content['contact_website']);
?>

<section class="section comfort">
    <div class="wrap">
        <h1 class="heading"><?= esc($content['comfort_heading']) ?></h1>
        <p class="lead"><?= esc($content['comfort_text']) ?></p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2 class="heading contact-heading">Contact Us</h2>

        <div class="contact-grid">
            <dl>
                <div><dt>Contact Person:</dt> <dd><?= esc($content['contact_person']) ?></dd></div>
                <div><dt>Phone:</dt> <dd><a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', $content['contact_phone']), 'attr') ?>"><?= esc($content['contact_phone']) ?></a></dd></div>
                <div><dt>Web Site:</dt> <dd><a href="https://<?= esc($website, 'attr') ?>"><?= esc($website) ?></a></dd></div>
            </dl>

            <div>
                <span class="key">Address:</span>
                <address>
                    <?php foreach ($address as $line): ?>
                        <?= esc($line) ?><br>
                    <?php endforeach ?>
                </address>
            </div>

            <div>
                <span class="key">Location:</span>
                <a href="<?= esc($mapLink, 'attr') ?>" target="_blank" rel="noopener">View Map</a>
                <div class="map-box">
                    <iframe src="https://www.google.com/maps?q=<?= esc($mapEmbedQuery, 'attr') ?>&amp;output=embed" title="Map showing the hostel" loading="lazy" referrerpolicy="no-referrer"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
