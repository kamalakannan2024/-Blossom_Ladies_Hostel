<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table         = 'rooms';
    protected $allowedFields = ['sharing', 'is_available', 'sort_order'];

    protected $validationRules = [
        'sharing'      => 'required|is_natural_no_zero|less_than_equal_to[50]',
        'is_available' => 'required|in_list[0,1]',
        'sort_order'   => 'permit_empty|integer',
    ];

    public function ordered(): array
    {
        return $this->orderBy('sort_order')->orderBy('sharing')->findAll();
    }
}
