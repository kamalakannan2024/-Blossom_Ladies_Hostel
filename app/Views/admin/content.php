<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="panel">
    <?= form_open('admin/content/' . $group, ['data-confirm' => 'Are you sure you want to save these changes?', 'data-confirm-button' => 'Save']) ?>
        <?php $sections = config('SiteContent')->groups[$group]['sections'] ?? []; ?>
        <?php foreach ($fields as $key => [$label, $type]): ?>
            <?php if (isset($sections[$key])): ?>
                <h2><?= esc($sections[$key]) ?></h2>
            <?php endif ?>
            <div class="field field-<?= $key ?>">
                <label for="<?= $key ?>"><?= esc($label) ?></label>
                <?php $value = old($key, $content[$key], false); ?>
                <?php if ($type === 'textarea' || $type === 'list'): ?>
                    <textarea id="<?= $key ?>" name="<?= $key ?>" maxlength="5000" required rows="<?= $type === 'list' ? max(4, count(text_lines($value)) + 1) : 6 ?>"><?= esc($value) ?></textarea>
                <?php elseif ($type === 'image'): ?>
                    <input type="file" id="<?= $key ?>" name="<?= $key ?>" accept=".jpg,.jpeg,.png,.webp">
                    <?php if ($value !== ''): ?>
                        <p class="muted">Current: <img src="<?= base_url(webp_image_path($value)) ?>" style="max-width: 200px; height: auto; margin-top: 8px; border-radius: 5px;"></p>
                    <?php endif ?>
                <?php else: ?>
                    <input type="<?= $type === 'url' ? 'url' : 'text' ?>" id="<?= $key ?>" name="<?= $key ?>" value="<?= esc($value, 'attr') ?>" maxlength="5000"<?= $key === 'map_url' ? '' : ' required' ?><?= $key === 'contact_phone' ? ' pattern="\+?[0-9 \(\)\-]{7,20}" title="Enter a valid phone number"' : '' ?>>
                <?php endif ?>
            </div>
        <?php endforeach ?>
        <button type="submit" class="btn"><svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h11l5 5v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM8 3v5h7M7 21v-7h10v7"/></svg>Save changes</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
