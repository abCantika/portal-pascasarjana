<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait GeneratesUniqueSlug
{
    public static function bootGeneratesUniqueSlug(): void
    {
        static::saving(function (Model $model): void {
            if (! empty($model->slug) && ! $model->isDirty('slug')) {
                return;
            }

            $base = Str::slug($model->slugSource()) ?: 'item';
            $slug = $base;
            $suffix = 2;

            while (static::query()
                ->where('slug', $slug)
                ->when($model->exists, fn ($query) => $query->whereKeyNot($model->getKey()))
                ->exists()) {
                $slug = $base.'-'.$suffix;
                $suffix++;
            }

            $model->slug = $slug;
        });
    }

    abstract protected function slugSource(): string;
}
