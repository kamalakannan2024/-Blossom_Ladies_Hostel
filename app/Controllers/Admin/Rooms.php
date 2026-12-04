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

        return redirect()->to('admin/rooms')->with('success', 'Room type deleted.');
    }

    private function save(?int $id, string $message)
    {
        $rooms = new RoomModel();
        $data  = [
            'sharing'      => $this->request->getPost('sharing'),
            'is_available' => $this->request->getPost('is_available'),
        ];

        // Each sharing type may be listed only once.
        $same = (new RoomModel())->where('sharing', (int) $data['sharing']);

        if ($id !== null) {
            $same->where('id !=', $id);
        }

        if ($same->countAllResults() > 0) {
            return redirect()->to('admin/rooms')->with('error', (int) $data['sharing'] . ' sharing rooms are already listed.');
        }

        // Display order is chosen when a room type is added, and kept when it is edited.
        if ($id === null) {
            $order = (string) $this->request->getPost('sort_order');
            $max   = (new RoomModel())->countAllResults() + 1;

            if (! ctype_digit($order) || (int) $order < 1 || (int) $order > min($max, 999)) {
                return redirect()->to('admin/rooms')->with('error', 'Display order must be a number from 1 to ' . min($max, 999) . '.');
            }

            if ((new RoomModel())->where('sort_order', (int) $order)->countAllResults() > 0) {
                return redirect()->to('admin/rooms')->with('error', 'Display order ' . (int) $order . ' is already used. Choose another number.');
            }

            $data['sort_order'] = (int) $order;
        }

        $saved = $id === null ? $rooms->insert($data) : $rooms->update($id, $data);

        if ($saved === false) {
            return redirect()->to('admin/rooms')->with('error', implode(' ', $rooms->errors()));
        }

        return redirect()->to('admin/rooms')->with('success', $message);
    }
}
