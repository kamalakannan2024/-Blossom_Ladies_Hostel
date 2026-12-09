<?php

namespace App\Models;

class PhotoModel extends AuditedModel
{
    public const PLACEMENTS = [
        'home_thumb' => 'Home Page',
        'gallery'    => 'Gallery page',
        'gallery_static' => 'Gallery Static Image',
    ];

    protected $table         = 'photos';
    protected $allowedFields = ['image', 'title', 'placement', 'sort_order', 'created_by', 'updated_by'];

    public function inPlacement(string $placement): array
    {
        return $this->where('placement', $placement)->orderBy('sort_order')->orderBy('id')->findAll();
    }
}
