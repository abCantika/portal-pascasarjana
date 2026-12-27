<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SeminarController extends Controller
{
    public const JENIS = [
        'Seminar Proposal',
        'Seminar Hasil',
        'Ujian Tertutup',
        'Promosi Doktor',
        'Kuliah Tamu',
    ];

    public static function data(): Collection
    {
        return collect([
            [
                'slug' => 'transformasi-tata-kelola-energi-terbarukan',
                'judul' => 'Transformasi Tata Kelola Energi Terbarukan di Kawasan Timur Indonesia: Pendekatan Kelembagaan Polisentris',
                'jenis' => 'Promosi Doktor',
                'jenjang' => 'S3',
                'program_slug' => 'doktor-studi-pembangunan-berkelanjutan',
                'program_nama' => 'Doktor Studi Pembangunan Berkelanjutan',
                'pemateri' => 'Ahmad Fauzi Rahman, M.Si.',
                'moderator' => 'Prof. Dr. Bambang Setiawan, M.E.',
                'waktu' => '2027-01-07 09:00',
                'waktu_label' => 'Kamis, 7 Januari 2027 • 09.00–11.30 WIB',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3 & Zoom',
                'tautan_daring' => 'https://meet.uri.ac.id/sidang-energi-terbarukan',
                'status' => 'terjadwal',
                'deskripsi' => 'Sidang promosi doktor terbuka yang memaparkan model kelembagaan polisentris untuk percepatan transisi energi terbarukan di wilayah kepulauan.',
                'abstrak' => 'Penelitian ini menganalisis dinamika kelembagaan dalam percepatan transisi energi terbarukan di wilayah kepulauan kawasan timur Indonesia. Dengan menggunakan metode campuran dan pemodelan jaringan aktor di empat provinsi, studi ini menunjukkan bahwa skema tata kelola polisentris yang melibatkan pemerintah daerah, koperasi energi desa, dan badan usaha milik negara mampu menekan biaya distribusi hingga 24% serta meningkatkan keandalan pasokan listrik pedesaan.',
                'penguji' => [
                    ['peran' => 'Promotor Utama', 'nama' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.'],
                    ['peran' => 'Ko-Promotor', 'nama' => 'Dr. Lestari Wulandari, M.Si.'],
                    ['peran' => 'Penguji Internal', 'nama' => 'Prof. Dr. Bambang Setiawan, M.E.'],
                    ['peran' => 'Penguji Eksternal', 'nama' => 'Prof. Dr. Agus Salim (BRIN)'],
                ],
            ],
            [
                'slug' => 'model-prediksi-ketahanan-pangan-citra-satelit',
                'judul' => 'Model Prediksi Ketahanan Pangan Berbasis Citra Satelit',
                'jenis' => 'Seminar Hasil',
                'jenjang' => 'S2',
                'program_slug' => 'magister-sains-data-terapan',
                'program_nama' => 'Magister Sains Data Terapan',
                'pemateri' => 'Siti Nurhaliza Putri, S.Si.',
                'moderator' => 'Dr. Andi Pratama, M.Kom.',
                'waktu' => '2027-01-08 13:30',
                'waktu_label' => 'Jumat, 8 Januari 2027 • 13.30–15.00 WIB',
                'lokasi' => 'Ruang Sidang B204 & Zoom Hybrid',
                'tautan_daring' => 'https://meet.uri.ac.id/seminar-ketahanan-pangan',
                'status' => 'terjadwal',
                'deskripsi' => 'Paparan hasil penelitian pemodelan ketahanan pangan daerah menggunakan data penginderaan jarik multimodal.',
                'abstrak' => 'Studi ini menggabungkan citra satelit resolusi sedang, data curah hujan, dan statistik panen untuk membangun model prediksi ketahanan pangan tingkat kabupaten. Validasi silang menunjukkan peningkatan akurasi sebesar 18% dibandingkan pendekatan konvensional.',
                'penguji' => [
                    ['peran' => 'Pembimbing Utama', 'nama' => 'Dr. Andi Pratama, M.Kom.'],
                    ['peran' => 'Penguji Internal', 'nama' => 'Dr. Rina Suryani, M.Si.'],
                ],
            ],
            [
                'slug' => 'kebijakan-fiskal-hijau-insentif-manufaktur',
                'judul' => 'Kebijakan Fiskal Hijau dan Insentif Industri Manufaktur',
                'jenis' => 'Seminar Proposal',
                'jenjang' => 'S3',
                'program_slug' => 'doktor-studi-pembangunan-berkelanjutan',
                'program_nama' => 'Doktor Studi Pembangunan Berkelanjutan',
                'pemateri' => 'Bagus Prasetyo, M.E.',
                'moderator' => 'Prof. Dr. Lestari Wulandari, M.Si.',
                'waktu' => '2027-01-11 10:00',
                'waktu_label' => 'Senin, 11 Januari 2027 • 10.00–12.00 WIB',
                'lokasi' => 'Ruang Rapat Senat Lt. 2',
                'tautan_daring' => null,
                'status' => 'terjadwal',
                'deskripsi' => 'Seminar proposal disertasi mengenai rancangan insentif fiskal hijau bagi industri manufaktur nasional.',
                'abstrak' => 'Penelitian ini mengkaji efektivitas instrumen fiskal hijau dalam mendorong efisiensi energi industri manufaktur melalui pendekatan ekonometri panel data dan studi kasus tiga provinsi industri.',
                'penguji' => [
                    ['peran' => 'Promotor', 'nama' => 'Prof. Dr. Lestari Wulandari, M.Si.'],
                    ['peran' => 'Ko-Promotor', 'nama' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.'],
                ],
            ],
            [
                'slug' => 'evaluasi-dampak-transportasi-publik-listrik',
                'judul' => 'Evaluasi Dampak Transportasi Publik Listrik Perkotaan',
                'jenis' => 'Seminar Proposal',
                'jenjang' => 'S2',
                'program_slug' => 'magister-kajian-ketahanan-nasional',
                'program_nama' => 'Magister Kajian Ketahanan Nasional',
                'pemateri' => 'Nadia Kusuma Wardhani, S.T.',
                'moderator' => 'Dr. Sri Handayani, M.Han.',
                'waktu' => '2027-01-12 09:30',
                'waktu_label' => 'Selasa, 12 Januari 2027 • 09.30–11.00 WIB',
                'lokasi' => 'Ruang Diskusi C102',
                'tautan_daring' => null,
                'status' => 'terjadwal',
                'deskripsi' => 'Proposal tesis tentang evaluasi kebijakan elektrifikasi angkutan umum perkotaan dan ketahanan energi.',
                'abstrak' => 'Kajian ini menilai dampak pengoperasian armada bus listrik terhadap penurunan emisi, biaya operasional, dan aksesibilitas mobilitas perkotaan menggunakan analisis multi-kriteria.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Dr. Sri Handayani, M.Han.'],
                    ['peran' => 'Penguji', 'nama' => 'Dr. Bambang Suryono, M.T.'],
                ],
            ],
            [
                'slug' => 'tata-kelola-data-kesehatan-nasional-privasi',
                'judul' => 'Tata Kelola Data Kesehatan Nasional Berbasis Privasi',
                'jenis' => 'Seminar Hasil',
                'jenjang' => 'S3',
                'program_slug' => 'doktor-studi-pembangunan-berkelanjutan',
                'program_nama' => 'Doktor Studi Pembangunan Berkelanjutan',
                'pemateri' => 'dr. Reza Mahendra, M.K.M.',
                'moderator' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                'waktu' => '2027-01-14 13:00',
                'waktu_label' => 'Kamis, 14 Januari 2027 • 13.00–15.00 WIB',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3',
                'tautan_daring' => 'https://meet.uri.ac.id/seminar-data-kesehatan',
                'status' => 'terjadwal',
                'deskripsi' => 'Hasil riset kerangka tata kelola data kesehatan nasional dengan prinsip privasi oleh desain.',
                'abstrak' => 'Penelitian mengusulkan model tata kelola pertukaran data kesehatan antarlembaga yang menggabungkan federated learning dan kontrol akses berbasis peran untuk menjaga kerahasiaan data pasien.',
                'penguji' => [
                    ['peran' => 'Promotor', 'nama' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.'],
                    ['peran' => 'Penguji Eksternal', 'nama' => 'Dr. Maya Puspita, M.K.M.'],
                ],
            ],
            [
                'slug' => 'adaptasi-masyarakat-pesisir-kenaikan-muka-air-laut',
                'judul' => 'Adaptasi Masyarakat Pesisir Terhadap Kenaikan Muka Air Laut',
                'jenis' => 'Ujian Tertutup',
                'jenjang' => 'S2',
                'program_slug' => 'magister-ilmu-lingkungan',
                'program_nama' => 'Magister Ilmu Lingkungan',
                'pemateri' => 'Arif Budiman, S.Kel.',
                'moderator' => 'Dr. Dewi Anggraini, M.Si.',
                'waktu' => '2027-01-15 09:00',
                'waktu_label' => 'Jumat, 15 Januari 2027 • 09.00–11.00 WIB',
                'lokasi' => 'Ruang Sidang A105',
                'tautan_daring' => null,
                'status' => 'terjadwal',
                'deskripsi' => 'Ujian tertutup tesis mengenai strategi adaptasi komunitas pesisir terhadap kenaikan muka air laut.',
                'abstrak' => 'Penelitian ini memetakan strategi adaptasi berbasis komunitas di tiga desa pesisir dan mengevaluasi ketahanan infrastruktur serta mata pencaharian terhadap kenaikan muka air laut.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Dr. Dewi Anggraini, M.Si.'],
                    ['peran' => 'Penguji', 'nama' => 'Prof. Dr. Ir. Sudarto, M.Sc.'],
                ],
            ],
            [
                'slug' => 'kuliah-tamu-kebijakan-publik-berbasis-bukti',
                'judul' => 'Kuliah Tamu: Tata Kelola Kebijakan Publik Berbasis Bukti',
                'jenis' => 'Kuliah Tamu',
                'jenjang' => 'S2',
                'program_slug' => 'magister-manajemen-kebijakan-publik',
                'program_nama' => 'Magister Manajemen Kebijakan Publik',
                'pemateri' => 'Prof. Dr. Agus Salim (BRIN)',
                'moderator' => 'Prof. Dr. Bambang Setiawan, M.E.',
                'waktu' => '2027-01-19 14:00',
                'waktu_label' => 'Selasa, 19 Januari 2027 • 14.00–16.00 WIB',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3',
                'tautan_daring' => 'https://meet.uri.ac.id/kuliah-tamu-kebijakan',
                'status' => 'terjadwal',
                'deskripsi' => 'Kuliah tamu terbuka membahas pemanfaatan bukti empiris dalam perumusan kebijakan publik nasional.',
                'abstrak' => 'Paparan ini mengulas praktik evidence-based policy making di lembaga riset pemerintah, tantangan integrasi data administratif, serta peran perguruan tinggi dalam menghasilkan bukti kebijakan yang dapat ditindaklanjuti.',
                'penguji' => [
                    ['peran' => 'Moderator', 'nama' => 'Prof. Dr. Bambang Setiawan, M.E.'],
                ],
            ],
            [
                'slug' => 'dinamika-kelembagaan-konservasi-ekosistem-tropis',
                'judul' => 'Dinamika Kelembagaan Konservasi Ekosistem Tropis',
                'jenis' => 'Promosi Doktor',
                'jenjang' => 'S3',
                'program_slug' => 'doktor-ilmu-lingkungan',
                'program_nama' => 'Doktor Ilmu Lingkungan',
                'pemateri' => 'Laila Nur Aisyah, M.Si.',
                'moderator' => 'Prof. Dr. Ir. Sudarto, M.Sc.',
                'waktu' => '2026-12-18 09:00',
                'waktu_label' => 'Jumat, 18 Desember 2026 • 09.00–11.30 WIB',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3',
                'tautan_daring' => null,
                'status' => 'selesai',
                'deskripsi' => 'Sidang promosi doktor yang telah dilaksanakan dengan pembahasan tata kelola konservasi ekosistem tropis.',
                'abstrak' => 'Disertasi ini menganalisis interaksi antara institusi pemerintah, masyarakat adat, dan lembaga konservasi dalam pengelolaan kawasan hutan tropis berbasis kesetaraan manfaat.',
                'penguji' => [
                    ['peran' => 'Promotor', 'nama' => 'Prof. Dr. Ir. Sudarto, M.Sc.'],
                    ['peran' => 'Penguji Eksternal', 'nama' => 'Prof. Dr. Harianto, M.Si.'],
                ],
            ],
            [
                'slug' => 'analisis-risiko-bencana-hidrologi',
                'judul' => 'Analisis Risiko Bencana Hidrologi di Daerah Aliran Sungai Berkelanjutan',
                'jenis' => 'Ujian Tertutup',
                'jenjang' => 'S2',
                'program_slug' => 'magister-ilmu-lingkungan',
                'program_nama' => 'Magister Ilmu Lingkungan',
                'pemateri' => 'Dimas Aditya Pratama, S.T.',
                'moderator' => 'Dr. Dewi Anggraini, M.Si.',
                'waktu' => '2026-12-15 13:00',
                'waktu_label' => 'Selasa, 15 Desember 2026 • 13.00–15.00 WIB',
                'lokasi' => 'Ruang Sidang A105',
                'tautan_daring' => null,
                'status' => 'selesai',
                'deskripsi' => 'Ujian tertutup tesis tentang pemodelan risiko banjir dan mitigasi berbasis tata guna lahan.',
                'abstrak' => 'Penelitian ini membangun peta risiko banjir dengan mengintegrasikan model hidrologi dan data tata guna lahan untuk menyusun rekomendasi mitigasi di tingkat daerah aliran sungai.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Dr. Dewi Anggraini, M.Si.'],
                    ['peran' => 'Penguji', 'nama' => 'Dr. Ir. Fajar Nugroho, M.T.'],
                ],
            ],
            [
                'slug' => 'transformasi-digital-layanan-pemerintahan-daerah',
                'judul' => 'Transformasi Digital Layanan Pemerintahan Daerah',
                'jenis' => 'Seminar Hasil',
                'jenjang' => 'S2',
                'program_slug' => 'magister-manajemen-kebijakan-publik',
                'program_nama' => 'Magister Manajemen Kebijakan Publik',
                'pemateri' => 'Putri Amelia Kartika, S.I.P.',
                'moderator' => 'Prof. Dr. Bambang Setiawan, M.E.',
                'waktu' => '2026-12-10 10:00',
                'waktu_label' => 'Kamis, 10 Desember 2026 • 10.00–12.00 WIB',
                'lokasi' => 'Ruang Sidang B204',
                'tautan_daring' => null,
                'status' => 'selesai',
                'deskripsi' => 'Seminar hasil penelitian mengenai implementasi layanan publik digital di pemerintah daerah.',
                'abstrak' => 'Studi ini mengevaluasi kualitas layanan publik digital di tiga kabupaten menggunakan kerangka kepuasan warga, kesiapan sumber daya manusia, dan integrasi sistem data.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Prof. Dr. Bambang Setiawan, M.E.'],
                    ['peran' => 'Penguji', 'nama' => 'Dr. Rizky Ramadhan, M.K.P.'],
                ],
            ],
        ]);
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $jenjang = (string) $request->query('jenjang', 'all');
        $jenis = (string) $request->query('jenis', 'all');
        $waktu = (string) $request->query('waktu', 'all');
        $status = (string) $request->query('status', 'akan-datang');

        $items = self::data()
            ->when($q !== '', fn (Collection $collection) => $collection->filter(
                fn (array $seminar) => Str::contains($seminar['judul'], $q, true)
                    || Str::contains($seminar['pemateri'], $q, true)
            ))
            ->when(in_array($jenjang, ['S2', 'S3'], true), fn (Collection $collection) => $collection->where('jenjang', $jenjang))
            ->when(in_array($jenis, self::JENIS, true), fn (Collection $collection) => $collection->where('jenis', $jenis))
            ->when($status === 'akan-datang', fn (Collection $collection) => $collection->where('status', 'terjadwal'))
            ->when($status === 'selesai', fn (Collection $collection) => $collection->where('status', 'selesai'))
            ->when($waktu === 'minggu-ini', fn (Collection $collection) => $collection->filter(
                fn (array $seminar) => $seminar['waktu'] >= '2027-01-07 00:00' && $seminar['waktu'] <= '2027-01-13 23:59'
            ))
            ->when($waktu === 'bulan-ini', fn (Collection $collection) => $collection->filter(
                fn (array $seminar) => Str::startsWith($seminar['waktu'], '2027-01')
            ))
            ->values();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $paginator = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.seminar.daftar', [
            'paginator' => $paginator,
            'filters' => compact('q', 'jenjang', 'jenis', 'waktu', 'status'),
            'jenisOptions' => self::JENIS,
            'totalSeminar' => self::data()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $seminar = self::data()->firstWhere('slug', $slug);

        abort_unless($seminar, 404);

        $program = StudyProgramController::data()->firstWhere('slug', $seminar['program_slug']);
        $terkait = self::data()
            ->where('program_slug', $seminar['program_slug'])
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();

        return view('public.seminar.detail', compact('seminar', 'program', 'terkait'));
    }
}
