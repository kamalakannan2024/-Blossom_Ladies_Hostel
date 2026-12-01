<?php

namespace App\Models;

use CodeIgniter\Model;

class PhotoModel extends Model
{
    public const PLACEMENTS = [
        'home_main'  => 'Home – large picture',
        'home_thumb' => 'Home – small pictures (first 4 shown)',
        'gallery'    => 'Gallery page',
    ];

    protected $table         = 'photos';
    protected $allowedFields = ['image', 'title', 'placement', 'sort_order'];

    public function inPlacement(string $placement): array
    {
        return $this->where('placement', $placement)->orderBy('sort_order')->orderBy('id')->findAll();
    }
}
