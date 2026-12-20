<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

final class AdminPhoto
{
    public const MAX_MB = 100;

    public const MAX_EDGE = 2560;

    public const ACCEPT = '.jpg,.jpeg,.jfif,.pjpeg,.pjp,.png,.webp,.heic,.heif,.avif,.gif,.bmp,.svg,.ico';

    private const DECODERS = [
        IMAGETYPE_JPEG => 'imagecreatefromjpeg',
        IMAGETYPE_PNG => 'imagecreatefrompng',
        IMAGETYPE_WEBP => 'imagecreatefromwebp',
        IMAGETYPE_GIF => 'imagecreatefromgif',
        IMAGETYPE_BMP => 'imagecreatefrombmp',
        IMAGETYPE_AVIF => 'imagecreatefromavif',
    ];

    /** Return only re-encoded pixels. Never publish the original upload. */
    public static function encode(UploadedFile $file): string
    {
        if ($file->getSize() > self::MAX_MB * 1024 * 1024) {
            throw new InvalidArgumentException('Ukuran foto maksimal '.self::MAX_MB.' MB.');
        }

        $path = $file->getPathname();
        $info = @getimagesize($path);
        $decoder = self::DECODERS[$info[2] ?? 0] ?? null;
        if (! $decoder || ! $info[0] || ! $info[1]) {
            throw new InvalidArgumentException('Gambar tidak terbaca. Coba pilih ulang foto atau gunakan JPG atau PNG.');
        }
        if (! function_exists('imagewebp') || ! function_exists($decoder)) {
            throw new InvalidArgumentException('Server belum mendukung pengolahan format ini. Periksa dukungan GD dan WebP.');
        }

        [$width, $height] = $info;
        $scale = min(1, self::MAX_EDGE / max($width, $height));
        $w = max(1, (int) round($width * $scale));
        $h = max(1, (int) round($height * $scale));

        // A small compressed file can still require hundreds of MB to decode.
        $limit = ini_parse_quantity(ini_get('memory_limit'));
        $estimated = 6 * $width * $height + 8 * $w * $h + 16 * 1024 * 1024;
        if ($width * $height > 64000000 || ($limit > 0 && $estimated > $limit - memory_get_usage(true))) {
            throw new InvalidArgumentException('Resolusi terlalu besar untuk server. Pilih ulang foto agar browser dapat memperkecilnya.');
        }

        $source = @$decoder($path);
        if (! $source) {
            throw new InvalidArgumentException('Foto rusak atau formatnya tidak dapat dibaca. Coba simpan ulang sebagai JPG atau PNG.');
        }

        $output = imagecreatetruecolor($w, $h);
        imagealphablending($output, false);
        imagesavealpha($output, true);
        imagecopyresampled($output, $source, 0, 0, 0, 0, $w, $h, $width, $height);
        unset($source);

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($path, 'IFD0')['Orientation'] ?? 1);
            $output = self::orient($output, $orientation);
        }

        ob_start();
        try {
            $ok = @imagewebp($output, null, 85);
            $bytes = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (! $ok || ! $bytes || ! @getimagesizefromstring($bytes)) {
            throw new InvalidArgumentException('Foto gagal dikompresi. Coba pilih foto lain.');
        }

        return $bytes;
    }

    private static function orient(GdImage $image, int $orientation): GdImage
    {
        if (in_array($orientation, [2, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        } elseif ($orientation === 4) {
            imageflip($image, IMG_FLIP_VERTICAL);
        }

        return match ($orientation) {
            3 => imagerotate($image, 180, 0),
            5, 8 => imagerotate($image, 90, 0),
            6, 7 => imagerotate($image, -90, 0),
            default => $image,
        };
    }
}
