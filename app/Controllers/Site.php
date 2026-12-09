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
        $content = (new SettingModel())->content();

        return view('site/onepage', [
            'title'       => 'Women\'s Hostel in Tiruppur | Blossom Ladies Hostel',
            'description' => 'Blossom Ladies Hostel in Tiruppur offers safe accommodation for women, comfortable rooms, homely food and convenient facilities.',
            'canonical'   => site_url('/'),
            'content'     => $content,
            'main'    => $main[0] ?? null,
            'thumbs'  => $thumbs,
            'rooms'   => (new RoomModel())->ordered(),
            'photos'  => $photos->inPlacement('gallery'),
            'gallerySidePhotos' => $photos->inPlacement('gallery_static'),
        ]);
    }

    /** A discoverable XML sitemap for the public website. */
    public function sitemap()
    {
        $url = htmlspecialchars(site_url('/'), ENT_XML1 | ENT_COMPAT, 'UTF-8');
        $lastModified = date('c');
        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            . "  <url><loc>{$url}</loc><lastmod>{$lastModified}</lastmod><changefreq>weekly</changefreq><priority>1.0</priority></url>\n"
            . "</urlset>\n";

        return $this->response->setContentType('application/xml')->setBody($xml);
    }

    public function robots()
    {
        $body = "User-agent: *\nDisallow:\n\nSitemap: " . site_url('sitemap.xml') . "\n";

        return $this->response->setContentType('text/plain')->setBody($body);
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
