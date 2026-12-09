<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

/**
 * Starting data. Safe to run again: a table that already has rows is left alone.
 */
class HostelSeeder extends Seeder
{
    public function run()
    {
        // Admin accounts are provisioned outside the public website.
        if ($this->db->table('admins')->countAllResults() === 0) {
            CLI::write('No admin account exists. Provision an admin account before signing in.', 'yellow');
        }

        if ($this->db->table('rooms')->countAllResults() === 0) {
            $this->db->table('rooms')->insertBatch([
                ['sharing' => 2, 'is_available' => 1, 'sort_order' => 1],
                ['sharing' => 4, 'is_available' => 1, 'sort_order' => 2],
                ['sharing' => 6, 'is_available' => 1, 'sort_order' => 3],
            ]);
        }

        if ($this->db->table('photos')->countAllResults() === 0) {
            $photos = [
                ['assets/img/hero.webp', 'Bunk beds', 'home_main', 1],
                ['assets/img/room.webp', 'Room', 'home_thumb', 1],
                ['assets/img/room.webp', 'Room', 'home_thumb', 2],
                ['assets/img/room.webp', 'Room', 'home_thumb', 3],
                ['assets/img/room.webp', 'Room', 'home_thumb', 4],
                ['assets/img/flowers.webp', 'Blossom flowers', 'gallery', 1],
                ['assets/img/bed.webp', 'Comfortable bunk bed', 'gallery', 2],
                ['assets/img/flowers.webp', 'Blossom flowers', 'gallery', 3],
                ['assets/img/flowers.webp', 'Left blossom', 'gallery_static', 1],
                ['assets/img/flowers.webp', 'Right blossom', 'gallery_static', 2],
            ];

            foreach ($photos as [$image, $title, $placement, $order]) {
                $this->db->table('photos')->insert([
                    'image'      => $image,
                    'title'      => $title,
                    'placement'  => $placement,
                    'sort_order' => $order,
                ]);
            }
        }
    }
}
