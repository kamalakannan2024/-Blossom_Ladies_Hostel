<?= $this->extend('layouts/auth') ?>
<?= $this->section('subtitle') ?>Log in to your admin account.<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?= form_open('admin/login') ?>
    <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" class="ico-user" value="<?= old('username') ?>" placeholder="Enter your username" autocomplete="username" required autofocus>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="ico-lock" placeholder="Enter your password" autocomplete="current-password" required>
    </div>
    <p class="auth-forgot"><a href="<?= site_url('admin/forgot') ?>">Forgot password?</a></p>
    <button type="submit" class="btn">Login</button>
<?= form_close() ?>

<?= $this->endSection() ?>
