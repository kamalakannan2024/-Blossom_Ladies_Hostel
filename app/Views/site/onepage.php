<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>

<?php foreach (['home', 'about', 'rooms', 'gallery', 'contact'] as $name): ?>
    <?= $this->include('site/sections/' . $name) ?>
<?php endforeach ?>

<?= $this->endSection() ?>
