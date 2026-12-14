<div id="contact" class="page-anchor">
<?php
$address = text_lines($content['contact_address']);
$mapAddress = '26, Dangamari Rd, Kumar Nagar, Murungapalayam, Tiruppur, Tamil Nadu 641603, India';
$defaultMapLink = 'https://www.google.com/maps/place/Blossom+Womens+Home/@11.1173742,77.3313986,47m/data=!3m1!1e3!4m6!3m5!1s0x3ba9071bba8ae881:0xec85476dcf2b1b22!8m2!3d11.1173592!4d77.3315894!16s%2Fg%2F11p1ccz00_?hl=en-US';
$mapLink = $content['map_url'] !== '' ? $content['map_url'] : $defaultMapLink;
$mapEmbedQuery = 'Blossom Womens Home@11.1173592,77.3315894';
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
                <div><dt><svg class="contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-5 0-9 2.5-9 6v2h18v-2c0-3.5-4-6-9-6z"/></svg>Contact Person:</dt> <dd><?= esc($content['contact_person']) ?></dd></div>
                <div><dt><svg class="contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg>Phone:</dt> <dd><a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', $content['contact_phone']), 'attr') ?>"><?= esc($content['contact_phone']) ?></a></dd></div>
                <div><dt><svg class="contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-8 10c0-.7.1-1.4.3-2L9 14.8V16a2 2 0 0 0 2 2v1.9A8 8 0 0 1 4 12zm13.9 5.4A2 2 0 0 0 16 16h-1v-3a1 1 0 0 0-1-1H8v-2h2a1 1 0 0 0 1-1V7h2a2 2 0 0 0 2-2v-.4a8 8 0 0 1 2.9 12.8z"/></svg>Web Site:</dt> <dd><a href="https://<?= esc($website, 'attr') ?>"><?= esc($website) ?></a></dd></div>
            </dl>

            <div>
                <span class="key"><svg class="contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/></svg>Address:</span>
                <address>
                    <?php foreach ($address as $line): ?>
                        <?= esc($line) ?><br>
                    <?php endforeach ?>
                </address>
            </div>

            <div>
                <span class="key"><svg class="contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.500a2.500 2.500 0 1 1 0-5 2.500 2.500 0 0 1 0 5z"/></svg>Location:</span>
                <a href="<?= esc($mapLink, 'attr') ?>" target="_blank" rel="noopener">View Map</a>
                <div class="map-box">
                    <iframe src="https://www.google.com/maps?q=<?= esc($mapEmbedQuery, 'attr') ?>&amp;z=19&amp;output=embed" title="Map showing the hostel" loading="lazy" referrerpolicy="no-referrer" tabindex="-1"></iframe>
                    <a class="map-overlay" href="<?= esc($mapLink, 'attr') ?>" target="_blank" rel="noopener" aria-label="Open hostel location in Google Maps"></a>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
