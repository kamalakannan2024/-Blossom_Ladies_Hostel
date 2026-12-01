<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title) ?> | Blossom Ladies Hostel</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="login-page">
    <main class="login-box">
        <h1>Admin Login</h1>
        <?= view('admin/alerts') ?>

        <?= form_open('admin/login') ?>
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= old('username') ?>" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn">Sign in</button>
        <?= form_close() ?>

        <p class="back"><a href="<?= site_url('/') ?>">Back to website</a></p>
    </main>
</body>
</html>
