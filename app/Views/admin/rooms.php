<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="panel room-add">
    <h2>Add a room type</h2>
    <?= form_open('admin/rooms', ['class' => 'row', 'data-confirm' => 'Are you sure you want to save this room type?', 'data-confirm-button' => 'Save']) ?>
        <div class="field">
            <label for="new-sharing">Persons sharing</label>
            <input type="number" id="new-sharing" name="sharing" min="1" max="50" step="1" required>
        </div>
        <div class="field">
            <label for="new-available">Availability</label>
            <select id="new-available" name="is_available">
                <option value="1">Available</option>
                <option value="0">Not Available</option>
            </select>
        </div>
        <div class="field">
            <label for="new-order">Display order</label>
            <input type="number" id="new-order" name="sort_order" min="1" max="<?= count($rooms) + 1 ?>" step="1" required>
        </div>
        <button type="submit" class="btn"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Add</button>
    <?= form_close() ?>
</div>

<div class="panel room-types">
    <h2>Room types</h2>
    <?php if ($rooms === []): ?>
        <p class="muted">No room types yet. Add one above.</p>
    <?php endif ?>

    <?php foreach ($rooms as $room): ?>
        <div class="item">
            <?= form_open('admin/rooms/' . $room['id'], ['class' => 'row', 'id' => 'room-' . $room['id'], 'data-confirm' => 'Are you sure you want to update this room type?', 'data-confirm-button' => 'Update']) ?>
                <div class="field">
                    <label for="sharing-<?= $room['id'] ?>">Persons sharing</label>
                    <input type="number" id="sharing-<?= $room['id'] ?>" name="sharing" min="1" max="50" step="1" value="<?= esc($room['sharing'], 'attr') ?>" required>
                </div>
                <div class="field">
                    <label for="available-<?= $room['id'] ?>">Availability</label>
                    <select id="available-<?= $room['id'] ?>" name="is_available">
                        <option value="1"<?= $room['is_available'] ? ' selected' : '' ?>>Available</option>
                        <option value="0"<?= $room['is_available'] ? '' : ' selected' ?>>Not Available</option>
                    </select>
                </div>
            <?= form_close() ?>
            <div class="photo-actions room-actions">
            <button type="submit" class="btn" form="room-<?= esc($room['id'], 'attr') ?>"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h11l5 5v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM8 3v5h7M7 21v-7h10v7"/></svg>Save</button>
            <?= form_open('admin/rooms/' . $room['id'] . '/delete', ['class' => 'delete', 'data-confirm' => 'Are you sure you want to delete this room type?', 'data-confirm-button' => 'Delete']) ?>
                <button type="submit" class="btn btn-outline"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/></svg>Delete</button>
            <?= form_close() ?>
            </div>
        </div>
    <?php endforeach ?>
</div>

<?= $this->endSection() ?>
