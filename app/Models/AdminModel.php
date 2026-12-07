<?php

namespace App\Models;

class AdminModel extends AuditedModel
{
    protected $table         = 'admins';
    protected $allowedFields = ['username', 'email', 'password_hash', 'created_by', 'updated_by'];
}
