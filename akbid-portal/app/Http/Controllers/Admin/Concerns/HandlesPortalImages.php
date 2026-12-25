<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesPortalImages
{
    protected function storeUploadedImage(?UploadedFile $file, string $directory): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store($directory, 'public');
    }

    protected function deleteStoredImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $trimmed = ltrim(trim($path), '/');

        // Keep external URLs, placeholder, and static seeded assets in public/images intact.
        if (
            Str::startsWith($trimmed, ['http://', 'https://', '//', 'data:image/', 'images/'])
            || Str::contains($trimmed, 'placeholder.svg')
        ) {
            return;
        }

        Storage::disk('public')->delete($trimmed);
    }
}
