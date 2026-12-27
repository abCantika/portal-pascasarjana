<?php

namespace App\Models;

use App\Support\MediaUrl;
use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'eyebrow',
    'judul',
    'deskripsi',
    'gambar',
    'tautan',
    'urutan',
    'is_published',
])]
class HeroSlide extends Model
{
    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory;

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => MediaUrl::resolve($this->gambar, 'hero-academic.svg'));
    }
}
