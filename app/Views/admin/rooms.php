<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="panel">
    <h2>Room types</h2>
    <?php if ($rooms === []): ?>
        <p class="muted">No room types yet. Add one below.</p>
    <?php endif ?>

    <?php foreach ($rooms as $room): ?>
        <div class="item">
            <?= form_open('admin/rooms/' . $room['id'], ['class' => 'row']) ?>
                <div class="field">
                    <label for="sharing-<?= $room['id'] ?>">Persons sharing</label>
                    <input type="number" id="sharing-<?= $room['id'] ?>" name="sharing" min="1" max="50" value="<?= esc($room['sharing'], 'attr') ?>" required>
                </div>
                <div class="field">
                    <label for="available-<?= $room['id'] ?>">Availability</label>
                    <select id="available-<?= $room['id'] ?>" name="is_available">
                        <option value="1"<?= $room['is_available'] ? ' selected' : '' ?>>Available</option>
                        <option value="0"<?= $room['is_available'] ? '' : ' selected' ?>>Not Available</option>
                    </select>
                </div>
                <div class="field">
                    <label for="order-<?= $room['id'] ?>">Display order</label>
                    <input type="number" id="order-<?= $room['id'] ?>" name="sort_order" value="<?= esc($room['sort_order'], 'attr') ?>">
                </div>
                <button type="submit" class="btn">Save</button>
            <?= form_close() ?>
            <?= form_open('admin/rooms/' . $room['id'] . '/delete', ['class' => 'delete', 'onsubmit' => "return confirm('Remove this room type?')"]) ?>
                <button type="submit" class="btn btn-danger">Remove</button>
            <?= form_close() ?>
        </div>
    <?php endforeach ?>
</div>

<div class="panel">
    <h2>Add a room type</h2>
    <?= form_open('admin/rooms', ['class' => 'row']) ?>
        <div class="field">
            <label for="new-sharing">Persons sharing</label>
            <input type="number" id="new-sharing" name="sharing" min="1" max="50" required>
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
            <input type="number" id="new-order" name="sort_order" value="<?= count($rooms) + 1 ?>">
        </div>
        <button type="submit" class="btn">Add</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
