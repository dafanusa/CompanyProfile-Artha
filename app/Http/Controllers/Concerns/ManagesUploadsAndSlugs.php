<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait ManagesUploadsAndSlugs
{
    /**
     * Store an uploaded image on the public disk and remove the previous file if it was stored there.
     */
    protected function replacePublicFile(?UploadedFile $file, string $directory, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $this->deletePublicFile($oldPath);

        $stored = $file->store($directory, 'public');

        return 'storage/' . $stored;
    }

    /**
     * Delete a file stored via the public disk (prefixed with "storage/").
     */
    protected function deletePublicFile(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'storage/')) {
            return;
        }

        $relative = Str::after($path, 'storage/');
        if (Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }

    /**
     * Generate a unique slug for the given Eloquent model class.
     */
    protected function generateUniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Split newline-separated input into a trimmed, non-empty list.
     *
     * @return list<string>
     */
    protected function parseLines(?string $raw): array
    {
        if (! $raw) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $raw) ?: []),
            fn (string $line) => $line !== ''
        ));
    }

    /**
     * Flexible image upload validation rules accepting JPG, PNG, WebP, SVG, AVIF, JFIF, HEIC, GIF.
     *
     * @return list<mixed>
     */
    protected function imageUploadRules(bool $required = false, int $maxKb = 10240): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'max:' . $maxKb,
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (! $value instanceof UploadedFile) {
                    return;
                }

                $ext = strtolower($value->getClientOriginalExtension());
                $mime = strtolower((string) $value->getMimeType());
                $allowedExts = ['jpg', 'jpeg', 'jfif', 'pjpeg', 'pjp', 'png', 'webp', 'gif', 'bmp', 'svg', 'avif', 'heic', 'heif', 'ico'];

                if (str_starts_with($mime, 'image/') || in_array($ext, $allowedExts, true)) {
                    return;
                }

                $fail('File yang diunggah harus berupa gambar (JPG, PNG, WebP, SVG, AVIF, atau GIF).');
            },
        ];
    }
}
