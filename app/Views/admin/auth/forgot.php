<?= $this->extend('layouts/auth') ?>
<?= $this->section('subtitle') ?>Enter your email and we will send you a reset link.<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?= form_open('admin/forgot') ?>
    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="ico-mail" value="<?= old('email') ?>" placeholder="you@example.com" maxlength="120" pattern="[^@\s]+@[^@\s]+\.[^@\s]{2,}" title="Enter a valid email address, such as name@example.com" autocomplete="email" required autofocus>
    </div>
    <button type="submit" class="btn">Send reset link</button>
<?= form_close() ?>

<p class="auth-forgot"><a href="<?= site_url('admin/login') ?>">Back to sign in</a></p>

<?= $this->endSection() ?>
