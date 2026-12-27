<?php

namespace App\Models;

use App\Models\Concerns\GeneratesUniqueSlug;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'judul',
    'kategori',
    'tanggal',
    'ringkasan',
    'gambar',
    'isi',
    'is_pengumuman',
    'is_published',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use GeneratesUniqueSlug, HasFactory;

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'isi' => 'array',
            'is_pengumuman' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $term = trim($term);

        if ($term === '') {
            return $query;
        }

        $pattern = '%'.$term.'%';

        return $query->where(fn (Builder $search) => $search
            ->whereLike('judul', $pattern)
            ->orWhereLike('ringkasan', $pattern));
    }

    protected function slugSource(): string
    {
        return (string) $this->judul;
    }
}
