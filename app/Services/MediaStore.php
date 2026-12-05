<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Yüklenen görselleri `public` diskine UUID adıyla yazar (K8). Tür ve boyut kuralları Form Request'lerde
 * (`image_rules()`); uzantı istemcinin dosya adından değil, sunucunun algıladığı MIME türünden gelir.
 */
class MediaStore
{
    public const MAX_KB = 4096;

    /** @return list<string> */
    public static function imageRules(): array
    {
        return ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_KB, 'dimensions:max_width=6000,max_height=6000'];
    }

    public function store(UploadedFile $file, string $directory): string
    {
        $extension = $file->guessExtension() ?: 'bin';

        return $file->storeAs($directory, Str::uuid7()->toString().'.'.$extension, 'public');
    }

    public function replace(?string $old, UploadedFile $file, string $directory): string
    {
        $path = $this->store($file, $directory);
        $this->delete($old);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
