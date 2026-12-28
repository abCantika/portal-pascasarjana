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

        $cleanPath = ltrim($path, '/');

        if (str_starts_with($cleanPath, 'portal/')) {
            if (config('filesystems.default') === 's3') {
                $baseUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');

                if ($baseUrl !== '') {
                    // Cegah dobel `/portal/portal/...` jika AWS_URL sudah berakhiran `/portal`
                    $objectKey = str_ends_with($baseUrl, '/portal')
                        ? substr($cleanPath, strlen('portal/'))
                        : $cleanPath;

                    return $baseUrl.'/'.ltrim($objectKey, '/');
                }

                return Storage::disk('s3')->url($cleanPath);
            }

            return Storage::disk('public')->url($cleanPath);
        }

        return asset('images/'.$cleanPath);
    }
}