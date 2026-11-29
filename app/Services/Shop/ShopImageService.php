<?php

namespace App\Services\Shop;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ShopImageService
{
    public function store(UploadedFile $file): string
    {
        return $file->store('shop', 'public');
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function extension(?string $path): string
    {
        return $path ? (pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg') : 'jpg';
    }

    public function uniqueName(string $extension): string
    {
        return 'shop/'.Str::uuid().'.'.$extension;
    }
}
