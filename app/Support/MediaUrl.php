<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    public static function resolve(?string $path, string $fallback = 'hero-academic.svg'): string
    {
        if ($path === null || trim($path) === '') {
            return asset('images/'.$fallback);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        if (str_starts_with($path, 'portal/')) {
            return Storage::disk('public')->url($path);
        }

        return asset('images/'.$path);
    }
}
