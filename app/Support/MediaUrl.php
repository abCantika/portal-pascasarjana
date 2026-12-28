<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    public static function resolve(?string $path, string $fallback = 'hero-academic.svg'): string
    {
        $cleanPath = trim((string) $path);

        if ($cleanPath === '' || $cleanPath === '0') {
            return asset('images/'.ltrim($fallback, '/'));
        }

        if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://') || str_starts_with($cleanPath, '/')) {
            return $cleanPath;
        }

        $cleanPath = ltrim($cleanPath, '/');

        if (str_starts_with($cleanPath, 'portal/')) {
            if (config('filesystems.default') === 's3') {
                $baseUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');

                return $baseUrl !== ''
                    ? $baseUrl.'/'.$cleanPath
                    : Storage::disk('s3')->url($cleanPath);
            }

            return Storage::disk('public')->url($cleanPath);
        }

        return asset('images/'.$cleanPath);
    }
}