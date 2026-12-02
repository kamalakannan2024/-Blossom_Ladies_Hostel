<?php

namespace App\Controllers;

use App\Models\PhotoModel;
use App\Models\RoomModel;
use App\Models\SettingModel;

/**
 * The customer website. Read only: no sign in, no forms.
 */
class Site extends BaseController
{
    protected $helpers = ['url', 'site'];

    /** The whole website on one page; the menu scrolls to each section. */
    public function home(): string
    {
        $photos = new PhotoModel();
        $main   = $photos->inPlacement('home_main');
        $thumbs = $photos->inPlacement('home_thumb');

        return view('site/onepage', [
            'title'   => 'Home',
            'content' => (new SettingModel())->content(),
            'main'    => $main[0] ?? null,
            'thumbs'  => array_slice($thumbs, 0, 4),
            'rooms'   => (new RoomModel())->ordered(),
            'photos'  => $photos->inPlacement('gallery'),
        ]);
    }

    // The old page addresses still work: they open the one page at that section.
    public function about()   { return $this->section('about'); }
    public function rooms()   { return $this->section('rooms'); }
    public function gallery() { return $this->section('gallery'); }
    public function contact() { return $this->section('contact'); }

    private function section(string $name)
    {
        return redirect()->to(site_url('/') . '#' . $name);
    }
}
