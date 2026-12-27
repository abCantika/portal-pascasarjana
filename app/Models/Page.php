<?php

namespace App\Models;

use App\Models\Concerns\GeneratesUniqueSlug;
use App\Support\MediaUrl;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'judul',
    'konten',
    'foto',
    'penulis',
    'jabatan',
    'is_published',
])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use GeneratesUniqueSlug, HasFactory;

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

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(fn (): string => MediaUrl::resolve($this->foto, 'direktur.svg'));
    }

    protected function slugSource(): string
    {
        return (string) $this->judul;
    }
}
