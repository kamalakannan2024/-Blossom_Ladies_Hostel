<?php

namespace App\Controllers\Admin;

use App\Models\PhotoModel;

class Photos extends AdminController
{
    private const UPLOAD_DIR = 'uploads/gallery';

    public function index(): string
    {
        $model  = new PhotoModel();
        $photos = [];

        foreach (array_keys(PhotoModel::PLACEMENTS) as $placement) {
            $photos[$placement] = $model->inPlacement($placement);
        }

        return $this->render('photos', 'Photos', ['photos' => $photos]);
    }

    public function create()
    {
        $rules = [
            'image' => [
                'label' => 'Photo',
                'rules' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]|max_size[image,4096]',
            ],
            'title'     => 'permit_empty|max_length[100]',
            'placement' => 'required|in_list[' . implode(',', array_keys(PhotoModel::PLACEMENTS)) . ']',
            'sort_order' => ['label' => 'Display order', 'rules' => 'required|is_natural|less_than_equal_to[999]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/photos')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $file = $this->request->getFile('image');
        $name = $file->getRandomName();
        $file->move(FCPATH . self::UPLOAD_DIR, $name);

        (new PhotoModel())->insert([
            'image'      => self::UPLOAD_DIR . '/' . $name,
            'title'      => trim((string) $this->request->getPost('title')),
            'placement'  => $this->request->getPost('placement'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ]);

        return redirect()->to('admin/photos')->with('success', 'Photo uploaded.');
    }

    public function update(int $id)
    {
        $rules = [
            'title'     => 'permit_empty|max_length[100]',
            'placement' => 'required|in_list[' . implode(',', array_keys(PhotoModel::PLACEMENTS)) . ']',
            'sort_order' => ['label' => 'Display order', 'rules' => 'required|is_natural|less_than_equal_to[999]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/photos')->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new PhotoModel())->update($id, [
            'placement'  => $this->request->getPost('placement'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ]);

        return redirect()->to('admin/photos')->with('success', 'Photo updated.');
    }

    public function delete(int $id)
    {
        $model = new PhotoModel();
        $photo = $model->find($id);

        if ($photo !== null) {
            $model->delete($id);

            // Only uploaded files are removed; the pictures shipped in assets/ stay.
            $file = FCPATH . $photo['image'];
            if (strpos($photo['image'], self::UPLOAD_DIR . '/') === 0 && is_file($file)) {
                unlink($file);
            }
        }

        return redirect()->to('admin/photos')->with('success', 'Photo deleted.');
    }
}
