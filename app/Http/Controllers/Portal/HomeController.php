<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $berita = Post::published()
            ->where('is_pengumuman', false)
            ->orderByDesc('tanggal')
            ->get();

        $sambutan = Page::published()->where('slug', 'sambutan-direktur')->first();

        $heroSlides = HeroSlide::published()
            ->orderBy('urutan')
            ->get()
            ->map(function (HeroSlide $slide): array {
                $rawPath = $slide->image_path ?? $slide->gambar ?? $slide->foto ?? null;
                $imageUrl = $slide->image_url ?? null;

                if (! $imageUrl && is_string($rawPath) && $rawPath !== '') {
                    $imageUrl = str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://') || str_starts_with($rawPath, '/')
                        ? $rawPath
                        : asset('storage/' . ltrim($rawPath, '/'));
                }

                return [
                    'eyebrow' => $slide->eyebrow,
                    'judul' => $slide->judul,
                    'deskripsi' => $slide->deskripsi,
                    'image_url' => $imageUrl,
                ];
            })
            ->values();

        return view('public.home', [
            'heroSlides' => $heroSlides,
            'sambutanDirektur' => [
                'foto_url' => $sambutan?->foto_url ?? asset('images/direktur.svg'),
                'nama' => $sambutan?->penulis ?? 'Direktur Sekolah Pascasarjana URI',
                'jabatan' => $sambutan?->jabatan ?? 'Direktur Sekolah Pascasarjana URI',
                'kutipan' => $sambutan?->konten ?? '',
            ],
            'seminars' => Seminar::published()
                ->upcoming()
                ->with('studyProgram')
                ->orderBy('waktu')
                ->take(3)
                ->get(),
            'programs' => StudyProgram::published()->orderBy('nama')->take(3)->get(),
            'totalPrograms' => StudyProgram::published()->count(),
            'beritaUtama' => $berita->first(),
            'beritaLainnya' => $berita->slice(1, 2)->values(),
            'pengumuman' => Post::published()
                ->where('is_pengumuman', true)
                ->orderByDesc('tanggal')
                ->take(3)
                ->get(),
            'facilities' => Facility::published()->orderBy('urutan')->take(4)->get(),
            'testimonials' => Testimonial::published()->orderBy('urutan')->get(),
        ]);
    }
}