<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $berita = PostController::data()->where('is_pengumuman', false)->sortByDesc('tanggal')->values();

        return view('public.home', [
            'heroSlides' => collect([
                [
                    'eyebrow' => 'SEKOLAH PASCASARJANA • UNIVERSITAS REPUBLIK INDONESIA',
                    'judul' => 'Membangun Pemimpin Akademik dan Peneliti Berdampak bagi Bangsa',
                    'deskripsi' => 'Program Magister (S2) dan Doktor (S3) berbasis riset untuk menjawab tantangan pembangunan berkelanjutan, tata kelola publik, dan ketahanan nasional.',
                    'image' => 'hero-academic.svg',
                ],
                [
                    'eyebrow' => 'JADWAL SIDANG & SEMINAR AKADEMIK',
                    'judul' => 'Ruang Terbuka untuk Diseminasi Ilmu dan Inovasi Kebijakan',
                    'deskripsi' => 'Ikuti seminar proposal, ujian tertutup, promosi doktor, dan kuliah tamu yang terbuka bagi mahasiswa serta mitra akademik.',
                    'image' => 'hero-academic.svg',
                ],
            ])->map(fn (array $slide) => array_merge($slide, ['image_url' => asset('images/' . $slide['image'])]))->values(),
            'sambutanDirektur' => [
                'foto' => 'direktur.svg',
                'nama' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                'jabatan' => 'Direktur Sekolah Pascasarjana URI',
                'kutipan' => 'Kami membina budaya riset yang jujur, interdisipliner, dan berorientasi pada kemaslahatan masyarakat. Setiap lulusan diharapkan tidak hanya menguasai metode ilmiah, tetapi juga berani menghasilkan solusi bagi persoalan publik.',
            ],
            'seminars' => SeminarController::data()
                ->where('status', 'terjadwal')
                ->sortBy('waktu')
                ->take(3)
                ->values(),
            'programs' => StudyProgramController::data()->take(3)->values(),
            'beritaUtama' => $berita->first(),
            'beritaLainnya' => $berita->slice(1, 2)->values(),
            'pengumuman' => PostController::data()->where('is_pengumuman', true)->sortByDesc('tanggal')->take(3)->values(),
            'facilities' => FacilityController::data()->take(4)->values(),
        ]);
    }
}
