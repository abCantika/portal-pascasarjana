<?php

namespace App\Models;

use App\Models\Concerns\GeneratesUniqueSlug;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'nama',
    'ikon',
    'deskripsi',
    'rincian',
    'urutan',
    'is_published',
])]
class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use GeneratesUniqueSlug, HasFactory;

    protected function casts(): array
    {
        return [
            'rincian' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    protected function slugSource(): string
    {
        return (string) $this->nama;
    }
}
