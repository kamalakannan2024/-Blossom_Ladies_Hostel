<?php if (session()->getFlashdata('success')): ?>
    <p class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif ?>
<?php if (session()->getFlashdata('error')): ?>
    <p class="alert alert-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif ?>
