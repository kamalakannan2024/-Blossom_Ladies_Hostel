<?php

namespace App\Models;

class SettingModel extends AuditedModel
{
    protected $table         = 'settings';
    protected $allowedFields = ['name', 'value', 'created_by', 'updated_by'];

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
        $adminId = session()->get('admin_id');

        foreach ($values as $name => $value) {
            // updated_by is assigned first so it can compare against the old value.
            $this->db->query(
                "INSERT INTO {$this->db->protectIdentifiers($this->table, true)} (name, value, created_by, updated_by) VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE updated_by = IF(value <> VALUES(value), VALUES(updated_by), updated_by), value = VALUES(value)",
                [$name, $value, $adminId, $adminId]
            );
        }
    }
}
