<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="panel">
    <?= form_open('admin/password', ['class' => 'password-form', 'data-confirm' => 'Are you sure you want to update your password?', 'data-confirm-button' => 'Update']) ?>
        <div class="field">
            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" placeholder="Your current password" autocomplete="current-password" required>
        </div>
        <div class="field">
            <label for="new_password">New password (at least 8 characters)</label>
            <input type="password" id="new_password" name="new_password" data-password-rules placeholder="Enter a new password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password" data-password-match placeholder="Re-enter the new password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 11h14v10H5zM8 11V8a4 4 0 0 1 8 0v3"/></svg>Change password</button>
    <?= form_close() ?>
</div>

<div class="panel">
    <p>Recovery email: used by "Forgot password?" on the sign-in page.</p>
    <?= form_open('admin/password/email', ['class' => 'email-form', 'data-confirm' => 'Are you sure you want to save this email?', 'data-confirm-button' => 'Save']) ?>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= esc($email, 'attr') ?>" placeholder="you@example.com" maxlength="120" autocomplete="email" required>
        </div>
        <button type="submit" class="btn"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h11l5 5v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM8 3v5h7M7 21v-7h10v7"/></svg>Save email</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
