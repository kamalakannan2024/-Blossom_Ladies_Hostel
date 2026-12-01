<?php

namespace App\Controllers\Admin;

use App\Models\RoomModel;

class Rooms extends AdminController
{
    public function index(): string
    {
        return $this->render('rooms', 'Rooms & Availability', ['rooms' => (new RoomModel())->ordered()]);
    }

    public function create()
    {
        return $this->save(null, 'Room type added.');
    }

    public function update(int $id)
    {
        return $this->save($id, 'Room type updated.');
    }

    public function delete(int $id)
    {
        (new RoomModel())->delete($id);

        return redirect()->to('admin/rooms')->with('success', 'Room type removed.');
    }

    private function save(?int $id, string $message)
    {
        $rooms = new RoomModel();
        $data  = [
            'sharing'      => $this->request->getPost('sharing'),
            'is_available' => $this->request->getPost('is_available'),
            'sort_order'   => (int) $this->request->getPost('sort_order'),
        ];

        $saved = $id === null ? $rooms->insert($data) : $rooms->update($id, $data);

        if ($saved === false) {
            return redirect()->to('admin/rooms')->with('error', implode(' ', $rooms->errors()));
        }

        return redirect()->to('admin/rooms')->with('success', $message);
    }
}
