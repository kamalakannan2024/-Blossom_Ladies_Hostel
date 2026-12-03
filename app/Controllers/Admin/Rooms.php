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
            'sort_order'   => $this->request->getPost('sort_order'),
        ];

        // Each sharing type may be listed only once.
        $same = (new RoomModel())->where('sharing', (int) $data['sharing']);

        if ($id !== null) {
            $same->where('id !=', $id);
        }

        if ($same->countAllResults() > 0) {
            return redirect()->to('admin/rooms')->with('error', (int) $data['sharing'] . ' sharing rooms are already listed.');
        }

        // Display order numbers must not repeat. Blank or invalid values are left to the model.
        if (ctype_digit((string) $data['sort_order'])) {
            $taken = (new RoomModel())->where('sort_order', (int) $data['sort_order']);

            if ($id !== null) {
                $taken->where('id !=', $id);
            }

            if ($taken->countAllResults() > 0) {
                return redirect()->to('admin/rooms')->with('error', 'Display order ' . $data['sort_order'] . ' is already used by another room type.');
            }
        }

        $saved = $id === null ? $rooms->insert($data) : $rooms->update($id, $data);

        if ($saved === false) {
            return redirect()->to('admin/rooms')->with('error', implode(' ', $rooms->errors()));
        }

        return redirect()->to('admin/rooms')->with('success', $message);
    }
}
