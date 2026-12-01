<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Content extends AdminController
{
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
            $value = trim((string) $this->request->getPost($key));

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
}
