<?php

namespace App\Controllers\Admin;

use App\Models\PhotoModel;
use App\Models\RoomModel;

class Dashboard extends AdminController
{
    public function index(): string
    {
        $rooms = (new RoomModel())->ordered();

        return $this->render('dashboard', 'Dashboard', [
            'rooms'     => $rooms,
            'available' => count(array_filter($rooms, static fn ($room) => (int) $room['is_available'] === 1)),
            'photos'    => (new PhotoModel())->countAllResults(),
        ]);
    }
}
