<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan gambar unggahan ke disk publik, memperkecil ukuran bila terlalu besar,
 * dan mengonversi ke WebP bila GD mendukung (optimasi gambar). Proses ulang lewat GD
 * juga membuang metadata EXIF dan potensi payload tersembunyi.
 */
class ImageService
{
    public function store(UploadedFile $file, string $folder, int $maxWidth = 1600, ?string $old = null): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $name = $folder . '/' . date('Y/m') . '/' . Str::uuid();

        if ($ext === 'svg' || $ext === 'ico' || ! function_exists('imagecreatefromstring')) {
            $path = $file->storeAs(dirname($name), basename($name) . '.' . $ext, 'public');
        } else {
            $path = $this->optimize($file, $name, $maxWidth) ?? $file->storeAs(dirname($name), basename($name) . '.' . $ext, 'public');
        }

        if ($old && $old !== $path) {
            Storage::disk('public')->delete($old);
        }
        return $path;
    }

    private function optimize(UploadedFile $file, string $name, int $maxWidth): ?string
    {
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src) {
            return null;
        }
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > $maxWidth) {
            $nh = (int) round($h * $maxWidth / $w);
            $dst = imagecreatetruecolor($maxWidth, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        } else {
            imagepalettetotruecolor($src);
            imagealphablending($src, false);
            imagesavealpha($src, true);
        }

        $useWebp = function_exists('imagewebp');
        $path = $name . ($useWebp ? '.webp' : '.jpg');
        ob_start();
        $useWebp ? imagewebp($src, null, 82) : imagejpeg($src, null, 85);
        $data = ob_get_clean();
        imagedestroy($src);
        Storage::disk('public')->put($path, $data);
        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
