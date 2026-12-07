<?php

if (! function_exists('webp_image_path')) {
    /** Prefer a bundled WebP counterpart while keeping legacy database paths valid. */
    function webp_image_path(string $path): string
    {
        if (! preg_match('/\.(jpe?g|png)$/i', $path)) {
            return $path;
        }

        $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);

        if (is_file(FCPATH . $webp)) {
            return $webp;
        }

        $source = FCPATH . $path;
        if (strpos($path, 'uploads/gallery/') === 0 && is_file($source) && function_exists('imagewebp')) {
            $info = @getimagesize($source);
            if ($info !== false) {
                if ($info['mime'] === 'image/jpeg') {
                    $image = @imagecreatefromjpeg($source);
                } elseif ($info['mime'] === 'image/png') {
                    $image = @imagecreatefrompng($source);
                } else {
                    $image = false;
                }

                if ($image !== false) {
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    if (imagewebp($image, FCPATH . $webp, 82)) {
                        imagedestroy($image);
                        return $webp;
                    }
                    imagedestroy($image);
                }
            }
        }

        return $path;
    }
}
