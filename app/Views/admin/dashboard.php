<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="stats">
    <div class="panel"><strong><?= count($rooms) ?></strong> Room types</div>
    <div class="panel"><strong><?= $available ?></strong> Currently available</div>
    <div class="panel"><strong><?= $photos ?></strong> Photos</div>
</div>

<div class="panel">
    <h2>Current availability</h2>
    <?php foreach ($rooms as $room): ?>
        <p class="item"><?= esc($room['sharing']) ?> sharing rooms: <strong class="status<?= $room['is_available'] ? '' : ' is-full' ?>"><?= $room['is_available'] ? 'Available' : 'Not Available' ?></strong></p>
    <?php endforeach ?>
    <p><a class="btn" href="<?= site_url('admin/rooms') ?>">Update availability</a></p>
</div>

<?= $this->endSection() ?>
