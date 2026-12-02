<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PublicImageStorage
{
    public function store(UploadedFile $file, string $directory): string
    {
        $path = $file->storePublicly($directory, 'public');

        if (! is_string($path)) {
            throw new RuntimeException('The uploaded image could not be stored.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('The stored image could not be deleted.');
        }
    }
}
