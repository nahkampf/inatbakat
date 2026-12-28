<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Image
{
    private const MAX = 1400;

    /**
     * Re-encode an upload as a resized WebP. This also strips EXIF/GPS data and anything
     * hidden in the original file. The size is kept in the filename for <img width height>.
     */
    public static function store(UploadedFile $file): string
    {
        $src = imagecreatefromstring($file->getContent());
        abort_if($src === false, 422, 'Unreadable image');

        // Phone photos are often stored sideways with an EXIF rotation flag.
        $exif = function_exists('exif_read_data') && $file->getMimeType() === 'image/jpeg' ? @exif_read_data($file->getPathname()) : false;
        $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 0] ?? 0;
        if ($angle) {
            $src = imagerotate($src, $angle, 0);
        }

        $scale = min(1, self::MAX / max(imagesx($src), imagesy($src)));
        $w = max(1, (int) round(imagesx($src) * $scale));
        $h = max(1, (int) round(imagesy($src) * $scale));

        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, imagesx($src), imagesy($src));

        ob_start();
        imagewebp($dst, null, 80);
        $path = 'img/'.Str::uuid()."_{$w}x{$h}.webp";
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    /** src/width/height attributes for a stored image. */
    public static function attrs(string $path): string
    {
        preg_match('/_(\d+)x(\d+)\.webp$/', $path, $m);

        return 'src="'.e('/storage/'.$path).'"'.($m ? " width=\"{$m[1]}\" height=\"{$m[2]}\"" : '');
    }
}
