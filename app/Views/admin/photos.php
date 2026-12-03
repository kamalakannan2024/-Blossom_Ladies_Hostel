<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $placements = \App\Models\PhotoModel::PLACEMENTS; ?>

<div class="panel">
    <h2>Upload a photo</h2>
    <?= form_open_multipart('admin/photos', ['class' => 'row']) ?>
        <div class="field">
            <label for="image">Photo (JPG, PNG or WebP, up to 4 MB)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" required>
        </div>
        <div class="field">
            <label for="placement">Show on</label>
            <?= form_dropdown('placement', $placements, 'gallery', ['id' => 'placement']) ?>
        </div>
        <div class="field">
            <label for="sort_order">Display order</label>
            <input type="number" id="sort_order" name="sort_order" value="0" min="0" max="999" step="1" required>
        </div>
        <button type="submit" class="btn">Upload</button>
    <?= form_close() ?>
    <p class="muted">Lower display order numbers are shown first.</p>
</div>

<?php foreach ($placements as $placement => $name): ?>
    <div class="panel">
        <h2><?= esc($name) ?></h2>
        <?php if ($photos[$placement] === []): ?>
            <p class="muted">No photos here yet.</p>
        <?php endif ?>
        <div class="photo-grid">
            <?php foreach ($photos[$placement] as $photo): ?>
                <div class="photo">
                    <img src="<?= base_url($photo['image']) ?>" alt="<?= esc($photo['title'], 'attr') ?>">
                    <?= form_open('admin/photos/' . $photo['id']) ?>
                        <div class="field">
                            <?= form_dropdown('placement', $placements, $photo['placement'], ['aria-label' => 'Show on']) ?>
                        </div>
                        <div class="field">
                            <input type="number" name="sort_order" value="<?= esc($photo['sort_order'], 'attr') ?>" aria-label="Display order" min="0" max="999" step="1" required>
                        </div>
                        <button type="submit" class="btn">Save</button>
                    <?= form_close() ?>
                    <?= form_open('admin/photos/' . $photo['id'] . '/delete', ['onsubmit' => "return confirm('Delete this photo?')"]) ?>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    <?= form_close() ?>
                </div>
            <?php endforeach ?>
        </div>
    </div>
<?php endforeach ?>

<?= $this->endSection() ?>
