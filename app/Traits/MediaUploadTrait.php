<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait MediaUploadTrait
{
    public function uploadMedia(
        UploadedFile $file,
        string $folder = 'uploads',
        string $disk = 'public'
    ): string {
        $extension = $file->getClientOriginalExtension();

        $fileName = time() . '_' . Str::random(20) . '.' . $extension;

        return $file->storeAs($folder, $fileName, $disk);
    }

    public function deleteMedia(?string $path, string $disk = 'public'): bool
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }

    public function mediaUrl(?string $path, string $disk = 'public'): ?string
    {
        return $path ? Storage::disk($disk)->url($path) : null;
    }
}