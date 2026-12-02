<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="panel">
    <?= form_open('admin/password') ?>
        <div class="field">
            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" placeholder="Your current password" autocomplete="current-password" required>
        </div>
        <div class="field">
            <label for="new_password">New password (at least 8 characters)</label>
            <input type="password" id="new_password" name="new_password" placeholder="Enter a new password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter the new password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn">Change password</button>
    <?= form_close() ?>
</div>

<div class="panel">
    <p>Recovery email: used by "Forgot password?" on the sign-in page.</p>
    <?= form_open('admin/password/email') ?>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= esc($email, 'attr') ?>" placeholder="you@example.com" maxlength="120" autocomplete="email" required>
        </div>
        <button type="submit" class="btn">Save email</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
