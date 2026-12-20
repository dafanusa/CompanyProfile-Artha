<?php

namespace App\Http\Controllers\Concerns;

use App\Support\AdminPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use WeakMap;

trait ManagesUploadsAndSlugs
{
    /** @var WeakMap<UploadedFile, string> Photos decoded once during validation. */
    private WeakMap $preparedPhotos;

    protected function replacePublicFile(?UploadedFile $file, string $directory, ?string $oldPath = null, bool $photo = true): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        if ($photo) {
            $bytes = $this->preparedPhotos[$file] ?? null;
            $stored = $directory.'/'.Str::uuid().'.webp';
            if (! $bytes || ! Storage::disk('public')->put($stored, $bytes)) {
                throw ValidationException::withMessages(['image' => 'Foto gagal disimpan. Periksa ruang penyimpanan server.']);
            }
            unset($this->preparedPhotos[$file]);
        } else {
            $stored = $file->store($directory, 'public');
            if (! $stored) {
                throw ValidationException::withMessages(['files' => 'File gagal disimpan.']);
            }
        }

        $this->deletePublicFile($oldPath);

        return 'storage/'.$stored;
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
     * @return list<mixed>
     */
    protected function imageUploadRules(bool $required = false): array
    {
        return [
            'bail',
            $required ? 'required' : 'nullable',
            'file',
            function (string $attribute, UploadedFile $value, \Closure $fail): void {
                try {
                    $this->preparedPhotos ??= new WeakMap;
                    $this->preparedPhotos[$value] = AdminPhoto::encode($value);
                } catch (InvalidArgumentException $exception) {
                    $fail($exception->getMessage());
                }
            },
        ];
    }
}
