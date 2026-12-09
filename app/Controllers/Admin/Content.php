<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Content extends AdminController
{
    private const UPLOAD_DIR = 'uploads/gallery';

    public function edit(string $group): string
    {
        $definition = $this->group($group);

        return $this->render('content', $definition['title'], [
            'group'   => $group,
            'fields'  => $definition['fields'],
            'content' => (new SettingModel())->content(),
        ]);
    }

    public function update(string $group)
    {
        $values = [];
        $errors = [];

        foreach ($this->group($group)['fields'] as $key => [$label, $type]) {
            if ($type === 'image') {
                $file = $this->request->getFile($key);
                if ($file !== null && $file->isValid() && $file->getError() === UPLOAD_ERR_OK) {
                    $path = $this->uploadImage($file);
                    if ($path === null) {
                        $errors[] = $label . ' could not be uploaded.';
                    } else {
                        $values[$key] = $path;
                    }
                }
                continue;
            }

            $value = trim((string) $this->request->getPost($key));

            // Every field must be filled in, except the optional map link.
            if ($value === '' && $key !== 'map_url') {
                $errors[] = $label . ' is required.';
            } elseif ($key === 'contact_phone' && ! preg_match('/^\+?[0-9 ()-]{7,20}$/', $value)) {
                $errors[] = 'Enter a valid phone number.';
            } elseif ($key === 'contact_website' && ! preg_match('#^(https?://)?[a-z0-9-]+(\.[a-z0-9-]+)+(/\S*)?$#i', $value)) {
                $errors[] = 'Enter a valid web site address.';
            }

            if (mb_strlen($value) > 5000) {
                $errors[] = $label . ' is too long (5000 characters at most).';
            }

            // Only web links: blocks javascript: and similar in the public page.
            if ($type === 'url' && $value !== '' && ! preg_match('#^https?://\S+$#i', $value)) {
                $errors[] = $label . ' must start with http:// or https://';
            }

            $values[$key] = $value;
        }

        if ($errors !== []) {
            return redirect()->back()->withInput()->with('error', implode(' ', $errors));
        }

        (new SettingModel())->store($values);

        return redirect()->to('admin/content/' . $group)->with('success', 'Changes saved.');
    }

    private function group(string $group): array
    {
        $groups = config('SiteContent')->groups;

        if (! isset($groups[$group])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $groups[$group];
    }

    private function uploadImage($file): ?string
    {
        if (! function_exists('imagewebp')) {
            return null;
        }

        switch ($file->getMimeType()) {
            case 'image/jpeg':
                $image = @imagecreatefromjpeg($file->getTempName());
                break;
            case 'image/png':
                $image = @imagecreatefrompng($file->getTempName());
                break;
            case 'image/webp':
                $image = @imagecreatefromwebp($file->getTempName());
                break;
            default:
                $image = false;
        }

        if ($image === false) {
            return null;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        $name = pathinfo($file->getRandomName(), PATHINFO_FILENAME) . '.webp';
        $destination = FCPATH . self::UPLOAD_DIR . '/' . $name;
        $converted = imagewebp($image, $destination, 82);
        imagedestroy($image);

        return $converted ? self::UPLOAD_DIR . '/' . $name : null;
    }
}
