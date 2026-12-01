<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'name';
    protected $allowedFields = ['name', 'value'];

    /**
     * All editable website text: the defaults overlaid with saved values.
     *
     * @return array<string, string>
     */
    public function content(): array
    {
        $content = [];

        foreach (config('SiteContent')->groups as $group) {
            foreach ($group['fields'] as $key => [, , $default]) {
                $content[$key] = $default;
            }
        }

        foreach ($this->findAll() as $row) {
            $content[$row['name']] = $row['value'];
        }

        return $content;
    }

    /**
     * @param array<string, string> $values
     */
    public function store(array $values): void
    {
        foreach ($values as $name => $value) {
            $this->db->table($this->table)->replace(['name' => $name, 'value' => $value]);
        }
    }
}
