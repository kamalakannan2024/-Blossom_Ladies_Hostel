<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$placements = \App\Models\PhotoModel::PLACEMENTS;
$selectedPlacement = old('placement') ?: 'gallery';
$selectedMaxOrder = $selectedPlacement === 'gallery_static'
    ? min(2, ($photoCounts[$selectedPlacement] ?? 0) + 1)
    : ($photoCounts[$selectedPlacement] ?? 0) + 1;
?>

<div class="panel">
    <h2>Upload a photo</h2>
    <?= form_open_multipart('admin/photos', ['class' => 'row photos-upload-form', 'data-confirm' => 'Are you sure you want to save this photo?', 'data-confirm-button' => 'Save']) ?>
        <div class="field">
            <label for="image">Photo (JPG, PNG or WebP, up to 4 MB)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" required>
        </div>
        <div class="field">
            <label for="placement">Show on</label>
            <?= form_dropdown('placement', $placements, $selectedPlacement, ['id' => 'placement', 'data-photo-counts' => json_encode($photoCounts)]) ?>
        </div>
        <div class="field">
            <label for="sort_order">Display order</label>
            <input type="number" id="sort_order" name="sort_order" value="<?= esc(old('sort_order'), 'attr') ?>" min="1" max="<?= $selectedMaxOrder ?>" step="1" required>
        </div>
        <button type="submit" class="btn"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></svg>Upload</button>
    <?= form_close() ?>
</div>

<?php foreach ($placements as $placement => $name): ?>
    <div class="panel photo-panel">
        <?php [$heading, $note] = array_pad(explode(' (', $name, 2), 2, null); ?>
        <h2><?= esc($heading) ?><?php if ($note !== null): ?> <span>(<?= esc($note) ?></span><?php endif ?></h2>
        <?php if ($photos[$placement] === []): ?>
            <p class="muted">No photos here yet.</p>
        <?php endif ?>
        <div class="photo-grid">
            <?php foreach ($photos[$placement] as $photo): ?>
                <div class="photo">
                    <img src="<?= base_url(webp_image_path($photo['image'])) ?>" alt="<?= esc($photo['title'], 'attr') ?>">
                    <?= form_open('admin/photos/' . $photo['id'], ['id' => 'photo-' . $photo['id'], 'data-confirm' => 'Are you sure you want to update this photo?', 'data-confirm-button' => 'Update']) ?>
                        <div class="field">
                            <?= form_dropdown('placement', $placements, $photo['placement'], ['aria-label' => 'Show on']) ?>
                        </div>
                    <?= form_close() ?>
                    <div class="photo-actions">
                        <button type="submit" class="btn" form="photo-<?= esc($photo['id'], 'attr') ?>"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h11l5 5v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM8 3v5h7M7 21v-7h10v7"/></svg>Save</button>
                    <?= form_open('admin/photos/' . $photo['id'] . '/delete', ['data-confirm' => 'Are you sure you want to delete this photo?', 'data-confirm-button' => 'Delete']) ?>
                        <button type="submit" class="btn btn-outline"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/></svg>Delete</button>
                    <?= form_close() ?>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
<?php endforeach ?>

<script>
(() => {
    const placement = document.getElementById('placement');
    const order = document.getElementById('sort_order');
    if (!placement || !order) return;

    const counts = JSON.parse(placement.dataset.photoCounts || '{}');
    const updateMaximum = () => {
        const count = Number(counts[placement.value]) || 0;
        const max = placement.value === 'gallery_static' ? Math.min(2, count + 1) : count + 1;
        order.max = String(max);
        if (order.value && Number(order.value) > max) order.value = String(max);
    };

    placement.addEventListener('change', updateMaximum);
    order.addEventListener('input', updateMaximum);
    updateMaximum();

})();
</script>

<?= $this->endSection() ?>
