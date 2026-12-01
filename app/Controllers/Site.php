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

    public function home(): string
    {
        $photos = new PhotoModel();
        $main   = $photos->inPlacement('home_main');
        $thumbs = $photos->inPlacement('home_thumb');

        return $this->page('home', 'Home', [
            'main'   => $main[0] ?? null,
            'thumbs' => array_slice($thumbs, 0, 4),
        ]);
    }

    public function about(): string
    {
        return $this->page('about', 'About Us');
    }

    public function rooms(): string
    {
        return $this->page('rooms', 'Our Rooms', ['rooms' => (new RoomModel())->ordered()]);
    }

    public function gallery(): string
    {
        return $this->page('gallery', 'Gallery', ['photos' => (new PhotoModel())->inPlacement('gallery')]);
    }

    public function contact(): string
    {
        return $this->page('contact', 'Contact Us');
    }

    private function page(string $view, string $title, array $data = []): string
    {
        return view('site/' . $view, $data + [
            'title'   => $title,
            'active'  => $view,
            'content' => (new SettingModel())->content(),
        ]);
    }
}
