<?php

namespace App\Models;

class RoomModel extends AuditedModel
{
    protected $table         = 'rooms';
    protected $allowedFields = ['sharing', 'is_available', 'sort_order', 'created_by', 'updated_by'];

    protected $validationRules = [
        'sharing'      => 'required|is_natural_no_zero|less_than_equal_to[50]',
        'is_available' => 'required|in_list[0,1]',
        'sort_order'   => 'required|is_natural|less_than_equal_to[999]',
    ];

    protected $validationMessages = [
        'sharing' => [
            'required'           => 'Enter the number of persons sharing.',
            'is_natural_no_zero' => 'Persons sharing must be a whole number from 1 to 50.',
            'less_than_equal_to' => 'Persons sharing must be a whole number from 1 to 50.',
        ],
        'is_available' => [
            'required' => 'Choose the availability.',
            'in_list'  => 'Choose Available or Not Available.',
        ],
        'sort_order' => [
            'required'           => 'Enter the display order.',
            'is_natural'         => 'Display order must be a whole number from 0 to 999.',
            'less_than_equal_to' => 'Display order must be a whole number from 0 to 999.',
        ],
    ];

    public function ordered(): array
    {
        return $this->orderBy('sort_order')->orderBy('sharing')->findAll();
    }
}
