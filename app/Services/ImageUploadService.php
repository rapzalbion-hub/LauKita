<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function uploadProductThumbnail(UploadedFile $file): string
    {
        $filename = 'products/' . Str::uuid() . '.webp';
        $path = storage_path('app/public/' . $filename);

        $image = Image::make($file)
            ->fit(800, 1067)  // 3:4 ratio
            ->encode('webp', 85);

        MediaStorage::put($filename, (string) $image, 'image/webp');
        return $filename;
    }

    public function uploadProductImage(UploadedFile $file): string
    {
        $filename = 'products/gallery/' . Str::uuid() . '.webp';
        $image = Image::make($file)
            ->fit(800, 1067)
            ->encode('webp', 85);

        MediaStorage::put($filename, (string) $image, 'image/webp');
        return $filename;
    }

    public function uploadPaymentProof(UploadedFile $file): string
    {
        $filename = 'payments/' . Str::uuid() . '.jpg';
        $image = Image::make($file)
            ->resize(1200, null, function ($c) { $c->aspectRatio(); $c->upsize(); })
            ->encode('jpg', 90);

        MediaStorage::put($filename, (string) $image, 'image/jpeg');
        return $filename;
    }

    public function uploadAvatar(UploadedFile $file): string
    {
        $filename = 'avatars/' . Str::uuid() . '.webp';
        $image = Image::make($file)
            ->fit(400, 400)
            ->encode('webp', 85);

        MediaStorage::put($filename, (string) $image, 'image/webp');
        return $filename;
    }

    public function deleteFile(string $path): void
    {
        MediaStorage::delete($path);
    }
}
