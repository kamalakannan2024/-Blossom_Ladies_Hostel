<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="panel">
    <?= form_open('admin/password') ?>
        <div class="field">
            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        </div>
        <div class="field">
            <label for="new_password">New password (at least 8 characters)</label>
            <input type="password" id="new_password" name="new_password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn">Change password</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
