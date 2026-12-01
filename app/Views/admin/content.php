<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="panel">
    <?= form_open('admin/content/' . $group) ?>
        <?php foreach ($fields as $key => [$label, $type]): ?>
            <div class="field">
                <label for="<?= $key ?>"><?= esc($label) ?></label>
                <?php $value = old($key, $content[$key], false); ?>
                <?php if ($type === 'textarea' || $type === 'list'): ?>
                    <textarea id="<?= $key ?>" name="<?= $key ?>" rows="<?= $type === 'list' ? max(4, count(text_lines($value)) + 1) : 6 ?>"><?= esc($value) ?></textarea>
                <?php else: ?>
                    <input type="<?= $type === 'url' ? 'url' : 'text' ?>" id="<?= $key ?>" name="<?= $key ?>" value="<?= esc($value, 'attr') ?>">
                <?php endif ?>
            </div>
        <?php endforeach ?>
        <button type="submit" class="btn">Save changes</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
