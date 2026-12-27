<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        if (auth()->user()->isEditor()) {
            return view('admin.dashboard', [
                'stats' => [
                    ['label' => 'Berita', 'value' => Post::published()->where('is_pengumuman', false)->count(), 'hint' => 'Dipublikasikan'],
                    ['label' => 'Pengumuman', 'value' => Post::published()->where('is_pengumuman', true)->count(), 'hint' => 'Dipublikasikan'],
                    ['label' => 'Total Konten', 'value' => Post::count(), 'hint' => 'Termasuk draf'],
                ],
                'tableTitle' => 'Berita & Pengumuman Terbaru',
                'tableHeaders' => ['Judul', 'Kategori', 'Tanggal', 'Status'],
                'tableRows' => Post::orderByDesc('tanggal')->take(5)->get()->map(fn (Post $post) => [
                    $post->judul,
                    $post->kategori ?? '—',
                    $post->tanggal_label,
                    $post->is_published ? 'Dipublikasikan' : 'Draf',
                ])->all(),
                'tableAction' => ['label' => 'Kelola Berita', 'route' => route('admin.posts.index')],
            ]);
        }

        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Program Studi', 'value' => StudyProgram::published()->count(), 'hint' => 'Aktif di situs publik'],
                ['label' => 'Seminar Akan Datang', 'value' => Seminar::published()->upcoming()->count(), 'hint' => 'Terjadwal'],
                ['label' => 'Seminar Selesai', 'value' => Seminar::published()->completed()->count(), 'hint' => 'Arsip'],
                ['label' => 'Berita & Pengumuman', 'value' => Post::published()->count(), 'hint' => 'Dipublikasikan'],
                ['label' => 'Pengguna', 'value' => User::count(), 'hint' => 'Admin & Editor'],
            ],
            'tableTitle' => 'Jadwal Seminar Terbaru',
            'tableHeaders' => ['Judul Seminar', 'Program Studi', 'Waktu', 'Status'],
            'tableRows' => Seminar::with('studyProgram')->orderByDesc('waktu')->take(5)->get()->map(fn (Seminar $seminar) => [
                $seminar->judul,
                $seminar->studyProgram?->nama ?? '—',
                $seminar->waktu_label,
                config('portal.status_seminar.'.$seminar->status),
            ])->all(),
            'tableAction' => ['label' => 'Kelola Seminar', 'route' => route('admin.seminars.index')],
        ]);
    }
}
