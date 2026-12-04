<?= $this->extend('layouts/auth') ?>
<?= $this->section('subtitle') ?>Choose a new password for your admin account.<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?= form_open('admin/reset/' . esc($token, 'url')) ?>
    <div class="field">
        <label for="password">New password (at least 8 characters)</label>
        <input type="password" id="password" name="password" data-password-rules class="ico-lock" placeholder="Enter a new password" minlength="8" maxlength="72" autocomplete="new-password" required autofocus>
    </div>
    <div class="field">
        <label for="confirm_password">Confirm new password</label>
        <input type="password" id="confirm_password" name="confirm_password" data-password-match class="ico-lock" placeholder="Re-enter the new password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </div>
    <button type="submit" class="btn">Set new password</button>
<?= form_close() ?>

<?= $this->endSection() ?>
