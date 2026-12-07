<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Stamps created_by / updated_by with the logged-in admin's id
 * (NULL when nobody is logged in, e.g. CLI or password reset).
 * Child models must list both columns in $allowedFields.
 */
abstract class AuditedModel extends Model
{
    protected $beforeInsert = ['stampCreator'];
    protected $beforeUpdate = ['stampUpdater'];

    protected function stampCreator(array $event): array
    {
        $adminId = session()->get('admin_id');

        $event['data']['created_by'] = $adminId;
        $event['data']['updated_by'] = $adminId;

        return $event;
    }

    protected function stampUpdater(array $event): array
    {
        $event['data']['updated_by'] = session()->get('admin_id');

        return $event;
    }
}
