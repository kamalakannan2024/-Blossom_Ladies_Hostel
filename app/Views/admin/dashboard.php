<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="stats">
    <div class="panel stat-card"><svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 5v15M21 20v-6M3 17h18M3 14h18v-1a3 3 0 0 0-3-3h-7v4"/><circle cx="7" cy="11" r="2"/></svg><strong><?= count($rooms) ?></strong><span>Room types</span><svg class="stat-mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 5v15M21 20v-6M3 17h18M3 14h18v-1a3 3 0 0 0-3-3h-7v4"/><circle cx="7" cy="11" r="2"/></svg></div>
    <div class="panel stat-card"><svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 21V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v17M4 21h16"/><path d="m6 4 7 2.5v16L6 21"/><path d="M10.5 13v1"/></svg><strong><?= $available ?></strong><span>Currently available</span><svg class="stat-mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 11 9-8 9 8M5 10v11h14V10M10 21v-6h4v6"/></svg></div>
    <div class="panel stat-card"><svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="8.5" cy="9" r="1.6"/><path d="m4 18 5-5 3.5 3.5L16 12l5 6"/></svg><strong><?= $photos ?></strong><span>Photos</span><svg class="stat-mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="7" width="14" height="13" rx="2"/><path d="M4 16 3 6a2 2 0 0 1 2-2l11-1M8 18l4-4 3 3 2-2 3 3"/></svg></div>
</div>

<div class="panel availability-panel">
    <h2>Current availability</h2>
    <?php foreach ($rooms as $room): ?>
        <p class="item"><span><?= esc($room['sharing']) ?> sharing rooms:</span> <strong class="status<?= $room['is_available'] ? '' : ' is-full' ?>"><svg class="status-icon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="currentColor"/><path d="<?= $room['is_available'] ? 'm4.5 8.2 2.4 2.4 4.6-4.8' : 'm5.3 5.3 5.4 5.4m0-5.4-5.4 5.4' ?>" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><?= $room['is_available'] ? 'Available' : 'Not Available' ?></strong></p>
    <?php endforeach ?>
    <p><a class="btn" href="<?= site_url('admin/rooms') ?>"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11a8 8 0 0 0-14.5-4M5 3v4h4M4 13a8 8 0 0 0 14.5 4M19 21v-4h-4"/></svg>Update availability</a></p>
</div>

<?= $this->endSection() ?>
