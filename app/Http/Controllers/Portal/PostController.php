<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public static function data(): Collection
    {
        return collect([
            [
                'slug' => 'kolaborasi-riset-pascasarjana-uri-dan-brin',
                'judul' => 'Kolaborasi Riset Pascasarjana URI dan BRIN Perkuat Penelitian Ketahanan Pangan Nasional',
                'kategori' => 'Riset & Inovasi',
                'tanggal' => '2026-12-24',
                'tanggal_label' => '24 Desember 2026',
                'ringkasan' => 'Perjanjian kerja sama ini membuka akses laboratorium bersama, pendanaan riset kolaboratif, serta program doktoral sandwich bagi mahasiswa S3.',
                'gambar' => 'berita-riset.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'Sekolah Pascasarjana Universitas Republik Indonesia (SPs URI) dan Badan Riset dan Inovasi Nasional (BRIN) menandatangani perjanjian kerja sama strategis untuk memperkuat ekosistem riset ketahanan pangan nasional di Jakarta, Kamis (24/12/2026).',
                    'Kerja sama ini mencakup pemanfaatan bersama fasilitas laboratorium, pendanaan proyek riset kolaboratif, serta penyusunan kurikulum doktoral yang menghubungkan penelitian akademik dengan kebutuhan kebijakan nasional.',
                    'Direktur SPs URI menyampaikan bahwa kolaborasi ini diharapkan menghasilkan publikasi ilmiah bereputasi internasional sekaligus rekomendasi kebijakan yang dapat langsung digunakan oleh pemangku kepentingan.',
                    'Sebagai tindak lanjut, kedua lembaga akan membuka seleksi program doktoral sandwich untuk mahasiswa S3 pada semester genap 2026/2027.',
                ],
            ],
            [
                'slug' => 'akreditasi-unggul-tiga-program-doktor',
                'judul' => 'Tiga Program Doktor SPs URI Raih Akreditasi Unggul dari BAN-PT',
                'kategori' => 'Akreditasi',
                'tanggal' => '2026-12-18',
                'tanggal_label' => '18 Desember 2026',
                'ringkasan' => 'Capaian ini menegaskan komitmen SPs URI terhadap mutu penyelenggaraan pendidikan pascasarjana berbasis riset.',
                'gambar' => 'berita-akreditasi.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'BAN-PT menetapkan status Akreditasi Unggul bagi tiga program doktor di Sekolah Pascasarjana Universitas Republik Indonesia berdasarkan hasil asesmen lapangan yang dilaksanakan pada November 2026.',
                    'Penilaian mencakup tata kelola program, kualitas dosen, luaran riset, layanan mahasiswa, serta sistem penjaminan mutu internal yang berkelanjutan.',
                    'Ke depan, SPs URI akan terus memperkuat kolaborasi riset lintas disiplin dan internasionalisasi publikasi sebagai bagian dari upaya menjaga mutu akademik.',
                ],
            ],
            [
                'slug' => 'peresmian-ruang-riset-data-spasial',
                'judul' => 'Peresmian Ruang Riset Data Spasial dan Perpustakaan Digital Terpadu',
                'kategori' => 'Fasilitas',
                'tanggal' => '2026-12-12',
                'tanggal_label' => '12 Desember 2026',
                'ringkasan' => 'Fasilitas baru menyediakan akses komputasi berkinerja tinggi, koleksi jurnal elektronik, dan ruang kolaborasi bagi mahasiswa S2/S3.',
                'gambar' => 'berita-fasilitas.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'Sekolah Pascasarjana URI meresmikan Ruang Riset Data Spasial serta pembaruan Perpustakaan Digital Terpadu pada Sabtu (12/12/2026).',
                    'Ruang riset dilengkapi workstation komputasi berkinerja tinggi untuk pemodelan iklim, analisis geospasial, dan sains data terapan.',
                    'Mahasiswa kini dapat mengakses lebih dari 120 ribu jurnal elektronik, prosiding, serta repositori tesis dan disertasi melalui akun SSO URI.',
                ],
            ],
            [
                'slug' => 'simposium-kebijakan-publik-asia-tenggara',
                'judul' => 'SPs URI Gelar Simposium Kebijakan Publik Asia Tenggara 2026',
                'kategori' => 'Kuliah Umum',
                'tanggal' => '2026-12-05',
                'tanggal_label' => '5 Desember 2026',
                'ringkasan' => 'Acara menghadirkan akademisi dan pembuat kebijakan dari lima negara untuk membahas tata kelola berbasis bukti.',
                'gambar' => 'berita-simposium.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'Simposium Kebijakan Publik Asia Tenggara 2026 diselenggarakan di Auditorium Gedung Pascasarjana dengan menghadirkan peneliti dan praktisi dari lima negara.',
                    'Diskusi berfokus pada pemanfaatan data administratif, transparansi anggaran, serta peran universitas dalam menghasilkan bukti kebijakan yang dapat ditindaklanjuti.',
                    'Simposium ini menjadi bagian dari rangkaian kuliah umum semester ganjil dan diikuti oleh lebih dari 300 peserta dari dalam dan luar negeri.',
                ],
            ],
            [
                'slug' => 'jadwal-pengisian-krs-semester-genap',
                'judul' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'kategori' => 'Penting',
                'tanggal' => '2026-12-26',
                'tanggal_label' => '26 Desember 2026',
                'ringkasan' => 'Batas akhir pengajuan bimbingan akademik hingga 15 Januari 2027.',
                'gambar' => 'berita-fasilitas.svg',
                'is_pengumuman' => true,
                'isi' => [
                    'Mahasiswa aktif S2 dan S3 diwajibkan mengisi Kartu Rencana Studi (KRS) semester genap 2026/2027 melalui portal akademik paling lambat 15 Januari 2027.',
                    'Pengajuan rencana bimbingan disertasi/tesis harus disetujui oleh pembimbing utama sebelum pengisian KRS ditutup.',
                ],
            ],
            [
                'slug' => 'beasiswa-riset-disertasi-angkatan-iv',
                'judul' => 'Pendaftaran Beasiswa Riset Disertasi Angkatan IV',
                'kategori' => 'Beasiswa',
                'tanggal' => '2026-12-21',
                'tanggal_label' => '21 Desember 2026',
                'ringkasan' => 'Terbuka bagi mahasiswa S3 aktif minimal semester 3 dengan proposal disertasi yang telah disetujui.',
                'gambar' => 'berita-akreditasi.svg',
                'is_pengumuman' => true,
                'isi' => [
                    'Program Beasiswa Riset Disertasi Angkatan IV membuka pendaftaran bagi mahasiswa S3 aktif minimal semester 3.',
                    'Berkas pendaftaran meliputi proposal disertasi, surat persetujuan promoter, dan ringkasan rencana publikasi.',
                ],
            ],
            [
                'slug' => 'jam-operasional-perpustakaan-libur-akhir-tahun',
                'judul' => 'Jam Operasional Perpustakaan Selama Libur Akhir Tahun',
                'kategori' => 'Layanan',
                'tanggal' => '2026-12-14',
                'tanggal_label' => '14 Desember 2026',
                'ringkasan' => 'Akses jurnal elektronik tetap tersedia 24 jam melalui SSO URI.',
                'gambar' => 'berita-fasilitas.svg',
                'is_pengumuman' => true,
                'isi' => [
                    'Selama masa libur akhir tahun, layanan perpustakaan fisik beroperasi pada pukul 09.00–15.00 WIB dengan jadwal khusus pada hari libur nasional.',
                    'Akses jurnal elektronik, e-book, dan repositori ilmiah tetap tersedia 24 jam melalui akun SSO URI.',
                ],
            ],
        ]);
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', 'all');

        $items = self::data()
            ->where('is_pengumuman', false)
            ->when($q !== '', fn (Collection $collection) => $collection->filter(
                fn (array $post) => Str::contains($post['judul'], $q, true)
                    || Str::contains($post['ringkasan'], $q, true)
            ))
            ->when($kategori !== 'all', fn (Collection $collection) => $collection->where('kategori', $kategori))
            ->sortByDesc('tanggal')
            ->values();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 4;
        $paginator = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.berita.daftar', [
            'paginator' => $paginator,
            'pengumuman' => self::data()->where('is_pengumuman', true)->sortByDesc('tanggal')->values(),
            'kategoriOptions' => self::data()->where('is_pengumuman', false)->pluck('kategori')->unique()->values(),
            'filters' => compact('q', 'kategori'),
        ]);
    }

    public function show(string $slug): View
    {
        $post = self::data()->firstWhere('slug', $slug);

        abort_unless($post, 404);

        $terkait = self::data()
            ->where('slug', '!=', $slug)
            ->where('is_pengumuman', $post['is_pengumuman'])
            ->take(3)
            ->values();

        return view('public.berita.detail', compact('post', 'terkait'));
    }
}
