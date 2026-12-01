<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>

<section class="section rooms">
    <div class="wrap">
        <p class="label">Our Rooms</p>
        <h1 class="heading"><?= esc($content['rooms_heading']) ?></h1>
        <p class="lead"><?= esc($content['rooms_text']) ?></p>

        <ul class="room-list">
            <?php foreach ($rooms as $room): ?>
                <li class="room<?= $room['is_available'] ? '' : ' is-full' ?>">
                    <div class="room-card">
                        <div class="room-number"><?= esc($room['sharing']) ?></div>
                        <div class="room-name"><span>Sharing</span> <span>Rooms</span></div>
                    </div>
                    <span class="arrow" aria-hidden="true"></span>
                    <p class="room-caption">Current<br>Availability</p>
                    <span class="arrow" aria-hidden="true"></span>
                    <p class="room-status"><?= $room['is_available'] ? 'Available' : 'Not Available' ?></p>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<?= $this->endSection() ?>
