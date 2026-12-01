<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

abstract class AdminController extends BaseController
{
    protected $helpers = ['url', 'form', 'site'];

    protected function render(string $view, string $title, array $data = []): string
    {
        return view('admin/' . $view, $data + ['title' => $title]);
    }
}
