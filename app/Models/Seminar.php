<?php

namespace App\Models;

use App\Models\Concerns\GeneratesUniqueSlug;
use Database\Factories\SeminarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'slug',
    'study_program_id',
    'judul',
    'jenis',
    'pemateri',
    'moderator',
    'waktu',
    'lokasi',
    'tautan_daring',
    'deskripsi',
    'abstrak',
    'penguji',
    'status',
    'is_published',
])]
class Seminar extends Model
{
    /** @use HasFactory<SeminarFactory> */
    use GeneratesUniqueSlug, HasFactory;

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
            'penguji' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', 'terjadwal');
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'selesai');
    }

    public function scopeForJenjang(Builder $query, string $jenjang): Builder
    {
        return $query->whereHas('studyProgram', fn (Builder $program) => $program->where('jenjang', $jenjang));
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
            ->orWhereLike('pemateri', $pattern));
    }

    protected function slugSource(): string
    {
        return (string) $this->judul;
    }
}
