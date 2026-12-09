<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Every piece of editable text on the customer website.
 *
 * The defaults are taken from the design proof. Values saved from the admin
 * panel are stored in the `settings` table and override these.
 *
 * "list" fields hold one bullet point per line.
 */
class SiteContent extends BaseConfig
{
    /**
     * Show the LOGIN button (a link to the admin panel) in the website header.
     */
    public bool $showLoginButton = false;

    /**
     * @var array<string, array{title: string, sections?: array<string, string>, fields: array<string, array{0: string, 1: string, 2: string}>}>
     *                      group => [title, key => [label, type, default]]
     */
    public array $groups = [
        'home' => [
            'title'  => 'Home Page',
            'fields' => [
                'hero_title' => ['Main heading', 'text', 'Your Home Away From Home!'],
                'hero_lines' => ['Highlight lines (one per line)', 'list', "Stay Safe\nLive Comfortably\nEnjoy Homely Food\nFeel at Home."],
            ],
        ],
        'about' => [
            'title'  => 'About Us',
            // Sub-headings shown on the edit form, keyed by the first field of each part.
            'sections' => [
                'about_heading'    => 'Introduction & Room Facilities',
                'food_heading'     => 'Homely Food',
                'location_heading' => 'Location & Neighbourhood',
                'why_heading'      => 'Why Choose Us',
            ],
            'fields' => [
                'about_heading'       => ['Heading', 'text', 'BLOSSOM Ladies Hostel'],
                'about_text'          => ['Introduction (blank line between paragraphs)', 'textarea', "Welcome to Blossom Ladies Hostel, where comfort, safety, convenience and homely care come together. We offer a pleasant, spacious and welcoming environment for women looking for a comfortable place to stay.\n\nWhether you are a student or a working professional, Blossom Ladies Hostel provides a homely atmosphere where you can enjoy peaceful living, comfortable accommodation and delicious home-style food."],
                'facilities_heading'  => ['Facilities heading', 'text', 'Room Facilities'],
                'facilities_points'   => ['Facilities (one per line)', 'list', "Spacious and comfortable rooms.\nAttached bathroom in every room.\nClean and pleasant surroundings.\nSafe and secure accommodation.\nConvenient living environment.\nFriendly and homely atmosphere.\nCCTV Surveillance for safety and security.\nWi-Fi Connectivity.\nWashing Machine Facility."],
                'food_heading' => ['Heading', 'text', 'Homely Food – Just Like Home!'],
                'food_text'    => ['Introduction', 'textarea', 'At Blossom Ladies Hostel, we provide homely food with both vegetarian and non-vegetarian options.'],
                'food_points'  => ['Points (one per line)', 'list', "Freshly prepared home-style meals.\nVegetarian food options.\nNon-vegetarian food options.\nTasty and wholesome meals.\nComfortable dining atmosphere.\nMilk provided as part of the food facilities."],
                'location_heading' => ['Heading', 'text', 'Convenient Location & Pleasant Neighbourhood'],
                'location_text'    => ['Introduction', 'textarea', 'Location matters when choosing a place to stay. Blossom Ladies Hostel is situated in a decent and convenient neighbourhood, making everyday life easier and more comfortable.'],
                'location_points'  => ['Points (one per line)', 'list', "Convenient connectivity for daily commuting.\nLocated in a pleasant residential locality.\nShops and essential stores available nearby.\nEasy access to everyday amenities.\nConvenient access to public transport and other facilities.\n24×7 hospitals and medical facilities available nearby for emergency and healthcare needs."],
                'location_outro'   => ['Closing line', 'textarea', 'Everything you need for comfortable day-to-day living is within convenient reach.'],
                'why_heading' => ['Heading', 'text', 'Why Choose Blossom Ladies Hostel?'],
                'why_points'  => ['Points (one per line, written as "Title: description")', 'list', "Safety: A safe and secure environment for women, supported by CCTV surveillance.\nComfort: Spacious rooms with attached bathrooms for relaxed living.\nConvenience: Flexible accommodation options with essential facilities.\nHomely Food: Delicious vegetarian and non-vegetarian meals, including milk.\nConnectivity: Wi-Fi and convenient commuting facilities.\nPrime Location: Pleasant locality with nearby shops and essential amenities.\nMedical Facilities: 24×7 hospital facilities available nearby.\nCare: A friendly atmosphere where you feel at home."],
            ],
        ],
        'rooms' => [
            'title'  => 'Our Rooms & Gallery',
            'fields' => [
                'rooms_heading'   => ['Rooms heading', 'text', 'Accommodation'],
                'rooms_text'      => ['Rooms introduction', 'textarea', 'We offer spacious and comfortable rooms to suit different accommodation needs.'],
                'gallery_heading' => ['Gallery heading', 'text', 'A Glimpse of Blossom'],
                'gallery_text'    => ['Gallery introduction', 'textarea', 'Explore our rooms, facilities, dining spaces and the comfortable surroundings that make Blossom Ladies Hostel your home away from home.'],
                'gallery_side_image' => ['Gallery Static image', 'image', 'assets/img/flowers.webp'],
            ],
        ],
        'contact' => [
            'title'  => 'Contact Details',
            'fields' => [
                'comfort_heading' => ['Top heading', 'text', 'Your Comfort is Our Priority!'],
                'comfort_text'    => ['Top paragraph', 'textarea', 'At Blossom Ladies Hostel, we believe that a hostel is more than just a place to stay. It is a place where you should feel safe, comfortable, cared for and at home.'],
                'contact_person'  => ['Contact person', 'text', 'Suganya D'],
                'contact_phone'   => ['Phone', 'text', '79042 51358'],
                'contact_website' => ['Web site', 'text', 'blossomladieshostel.in'],
                'contact_address' => ['Address (one line per row)', 'list', "26, Dangamari Street,\nMurungapalayam 2nd Street,\nKumar Nagar, Tiruppur - 641 603."],
                'map_url'         => ['Google Maps link (leave blank to search by address)', 'url', ''],
            ],
        ],
    ];
}
