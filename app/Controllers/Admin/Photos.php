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

        $photoCounts = array_map('count', $photos);

        return $this->render('photos', 'Photos', ['photos' => $photos, 'photoCounts' => $photoCounts]);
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
            'sort_order' => ['label' => 'Display order', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[999]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/photos')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $placement = (string) $this->request->getPost('placement');
        $photoCount = (new PhotoModel())->where('placement', $placement)->countAllResults();
        if ($placement === 'gallery_static' && $photoCount >= 2) {
            return redirect()->to('admin/photos')->with('error', 'Gallery Static Image allows at most two images.');
        }
        if ((int) $this->request->getPost('sort_order') > $photoCount + 1) {
            return redirect()->to('admin/photos')->with('error', 'Display order cannot be greater than ' . ($photoCount + 1) . ' for the selected page.');
        }

        if ($error = $this->orderTaken()) {
            return redirect()->to('admin/photos')->with('error', $error);
        }

        $file = $this->request->getFile('image');
        if (! function_exists('imagewebp')) {
            return redirect()->to('admin/photos')->with('error', 'Image conversion is unavailable on this server. Please contact the administrator.');
        }

        switch ($file->getMimeType()) {
            case 'image/jpeg':
                $image = @imagecreatefromjpeg($file->getTempName());
                break;
            case 'image/png':
                $image = @imagecreatefrompng($file->getTempName());
                break;
            case 'image/webp':
                $image = @imagecreatefromwebp($file->getTempName());
                break;
            default:
                $image = false;
        }

        if ($image === false) {
            return redirect()->to('admin/photos')->with('error', 'The uploaded image could not be converted.');
        }

        // Keep transparent PNG/WebP uploads transparent after conversion.
        imagealphablending($image, false);
        imagesavealpha($image, true);

        $name = pathinfo($file->getRandomName(), PATHINFO_FILENAME) . '.webp';
        $destination = FCPATH . self::UPLOAD_DIR . '/' . $name;
        $converted = imagewebp($image, $destination, 82);
        imagedestroy($image);

        if (! $converted) {
            return redirect()->to('admin/photos')->with('error', 'The uploaded image could not be saved as WebP.');
        }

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
            'placement' => 'required|in_list[' . implode(',', array_keys(PhotoModel::PLACEMENTS)) . ']',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/photos')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new PhotoModel();
        $photo = $model->find($id);
        $placement = (string) $this->request->getPost('placement');

        if ($photo !== null && $photo['placement'] !== 'gallery_static' && $placement === 'gallery_static'
            && $model->where('placement', 'gallery_static')->countAllResults() >= 2) {
            return redirect()->to('admin/photos')->with('error', 'Gallery Static Image allows at most two images.');
        }

        // A photo moved to the other page keeps its number if free there, else takes the lowest free one.
        if ($photo !== null && $photo['placement'] !== $placement) {
            $used  = array_map('intval', array_column($model->inPlacement($placement), 'sort_order'));
            $order = (int) $photo['sort_order'];

            if ($order < 1 || in_array($order, $used, true)) {
                for ($order = 1; in_array($order, $used, true); $order++);
            }

            $model->update($id, ['placement' => $placement, 'sort_order' => $order]);
        }

        return redirect()->to('admin/photos')->with('success', 'Photo updated.');
    }

    /** Each photo needs its own display order within the page it is shown on. */
    private function orderTaken(): ?string
    {
        $order = (int) $this->request->getPost('sort_order');
        $taken = (new PhotoModel())
            ->where('placement', $this->request->getPost('placement'))
            ->where('sort_order', $order)
            ->countAllResults();

        return $taken > 0 ? "Display order {$order} is already used there. Choose another number." : null;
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
                $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file);
                if ($webp !== $file && is_file($webp)) {
                    unlink($webp);
                }
            }
        }

        return redirect()->to('admin/photos')->with('success', 'Photo deleted.');
    }

}
