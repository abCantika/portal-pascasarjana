<?php

namespace App\Models;

use App\Models\Concerns\GeneratesUniqueSlug;
use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug',
    'nama',
    'jenjang',
    'gelar',
    'lama_studi',
    'sks',
    'akreditasi',
    'koordinator',
    'deskripsi',
    'persyaratan',
    'konsentrasi',
    'prospek',
    'is_published',
])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use GeneratesUniqueSlug, HasFactory;

    protected function casts(): array
    {
        return [
            'persyaratan' => 'array',
            'konsentrasi' => 'array',
            'prospek' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function seminars(): HasMany
    {
        return $this->hasMany(Seminar::class);
    }

    protected function semester(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->lama_studi);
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
