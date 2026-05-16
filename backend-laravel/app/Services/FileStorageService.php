<?php

namespace App\Services;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileStorageService
{
    public const ALLOWED_MIME = [
        'image/jpeg',
        'image/png',
        'image/svg+xml',
        'image/webp',
        'image/bmp',
    ];

    public function disk(): Filesystem
    {
        return Storage::disk('uploads');
    }

    public function store(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->extension();
        $unique = Str::uuid()->toString().($extension ? '.'.$extension : '');

        $this->disk()->putFileAs('/', $file, $unique);

        return $unique;
    }

    public function delete(string $fileName): bool
    {
        return $this->disk()->delete($fileName);
    }

    public function path(string $fileName): ?string
    {
        if (! $this->disk()->exists($fileName)) {
            return null;
        }

        return $this->disk()->path($fileName);
    }
}
