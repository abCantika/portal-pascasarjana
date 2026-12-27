<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'kolaborasi-riset-pascasarjana-uri-dan-brin',
                'judul' => 'Kolaborasi Riset Pascasarjana URI dan BRIN Perkuat Penelitian Ketahanan Pangan Nasional',
                'kategori' => 'Riset & Inovasi',
                'tanggal' => '2026-12-24',
                'ringkasan' => 'Perjanjian kerja sama ini membuka akses laboratorium bersama, pendanaan riset kolaboratif, serta program doktoral sandwich bagi mahasiswa S3.',
                'gambar' => 'berita-riset.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'Sekolah Pascasarjana Universitas Republik Indonesia (SPs URI) dan Badan Riset dan Inovasi Nasional (BRIN) menandatangani perjanjian kerja sama strategis untuk memperkuat ekosistem riset ketahanan pangan nasional di Jakarta, Kamis (24/12/2026).',
                    'Kerja sama ini mencakup pemanfaatan bersama fasilitas laboratorium, pendanaan proyek riset kolaboratif, serta penyusunan kurikulum doktoral yang menghubungkan penelitian akademik dengan kebutuhan kebijakan nasional.',
                ],
            ],
            [
                'slug' => 'akreditasi-unggul-tiga-program-doktor',
                'judul' => 'Tiga Program Doktor SPs URI Raih Akreditasi Unggul dari BAN-PT',
                'kategori' => 'Akreditasi',
                'tanggal' => '2026-12-18',
                'ringkasan' => 'Capaian ini menegaskan komitmen SPs URI terhadap mutu penyelenggaraan pendidikan pascasarjana berbasis riset.',
                'gambar' => 'berita-akreditasi.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'BAN-PT menetapkan status Akreditasi Unggul bagi tiga program doktor di Sekolah Pascasarjana Universitas Republik Indonesia berdasarkan hasil asesmen lapangan yang dilaksanakan pada November 2026.',
                ],
            ],
            [
                'slug' => 'peresmian-ruang-riset-data-spasial',
                'judul' => 'Peresmian Ruang Riset Data Spasial dan Perpustakaan Digital Terpadu',
                'kategori' => 'Fasilitas',
                'tanggal' => '2026-12-12',
                'ringkasan' => 'Fasilitas baru menyediakan akses komputasi berkinerja tinggi, koleksi jurnal elektronik, dan ruang kolaborasi bagi mahasiswa S2/S3.',
                'gambar' => 'berita-fasilitas.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'Sekolah Pascasarjana URI meresmikan Ruang Riset Data Spasial serta pembaruan Perpustakaan Digital Terpadu pada Sabtu (12/12/2026).',
                ],
            ],
            [
                'slug' => 'simposium-kebijakan-publik-asia-tenggara',
                'judul' => 'SPs URI Gelar Simposium Kebijakan Publik Asia Tenggara 2026',
                'kategori' => 'Kuliah Umum',
                'tanggal' => '2026-12-05',
                'ringkasan' => 'Acara menghadirkan akademisi dan pembuat kebijakan dari lima negara untuk membahas tata kelola berbasis bukti.',
                'gambar' => 'berita-simposium.svg',
                'is_pengumuman' => false,
                'isi' => [
                    'Simposium Kebijakan Publik Asia Tenggara 2026 diselenggarakan di Auditorium Gedung Pascasarjana dengan menghadirkan peneliti dan praktisi dari lima negara.',
                ],
            ],
            [
                'slug' => 'jadwal-pengisian-krs-semester-genap',
                'judul' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'kategori' => 'Penting',
                'tanggal' => '2026-12-26',
                'ringkasan' => 'Batas akhir pengajuan bimbingan akademik hingga 15 Januari 2027.',
                'gambar' => 'berita-fasilitas.svg',
                'is_pengumuman' => true,
                'isi' => [
                    'Mahasiswa aktif S2 dan S3 diwajibkan mengisi Kartu Rencana Studi (KRS) semester genap 2026/2027 melalui portal akademik paling lambat 15 Januari 2027.',
                ],
            ],
            [
                'slug' => 'beasiswa-riset-disertasi-angkatan-iv',
                'judul' => 'Pendaftaran Beasiswa Riset Disertasi Angkatan IV',
                'kategori' => 'Beasiswa',
                'tanggal' => '2026-12-21',
                'ringkasan' => 'Terbuka bagi mahasiswa S3 aktif minimal semester 3 dengan proposal disertasi yang telah disetujui.',
                'gambar' => 'berita-akreditasi.svg',
                'is_pengumuman' => true,
                'isi' => [
                    'Program Beasiswa Riset Disertasi Angkatan IV membuka pendaftaran bagi mahasiswa S3 aktif minimal semester 3.',
                ],
            ],
            [
                'slug' => 'jam-operasional-perpustakaan-libur-akhir-tahun',
                'judul' => 'Jam Operasional Perpustakaan Selama Libur Akhir Tahun',
                'kategori' => 'Layanan',
                'tanggal' => '2026-12-14',
                'ringkasan' => 'Akses jurnal elektronik tetap tersedia 24 jam melalui SSO URI.',
                'gambar' => 'berita-fasilitas.svg',
                'is_pengumuman' => true,
                'isi' => [
                    'Selama masa libur akhir tahun, layanan perpustakaan fisik beroperasi pada pukul 09.00–15.00 WIB dengan jadwal khusus pada hari libur nasional.',
                ],
            ],
        ];

        foreach ($posts as $post) {
            Post::firstOrCreate(['slug' => $post['slug']], array_merge($post, ['is_published' => true]));
        }

        $pages = [
            [
                'slug' => 'sambutan-direktur',
                'judul' => 'Sambutan Direktur',
                'konten' => 'Kami membina budaya riset yang jujur, interdisipliner, dan berorientasi pada kemaslahatan masyarakat. Setiap lulusan diharapkan tidak hanya menguasai metode ilmiah, tetapi juga berani menghasilkan solusi bagi persoalan publik.',
                'foto' => 'direktur.svg',
                'penulis' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                'jabatan' => 'Direktur Sekolah Pascasarjana URI',
            ],
            [
                'slug' => 'visi-misi',
                'judul' => 'Visi dan Misi',
                'konten' => 'Menjadi sekolah pascasarjana unggul yang menghasilkan peneliti dan pemimpin akademik berdampak bagi pembangunan berkelanjutan.',
                'foto' => null,
                'penulis' => null,
                'jabatan' => null,
            ],
            [
                'slug' => 'visi',
                'judul' => 'Visi',
                'konten' => 'Menjadi sekolah pascasarjana unggul di Asia Tenggara yang menghasilkan peneliti dan pemimpin berintegritas untuk pembangunan berkelanjutan.',
                'foto' => null,
                'penulis' => null,
                'jabatan' => null,
            ],
            [
                'slug' => 'misi',
                'judul' => 'Misi',
                'konten' => implode("\n", [
                    'Menyelenggarakan program Magister (S2) dan Doktor (S3) berbasis riset interdisipliner dengan standar mutu internasional.',
                    'Menghasilkan publikasi ilmiah dan inovasi yang menjawab tantangan kebijakan publik, lingkungan, dan ketahanan nasional.',
                    'Memperkuat kolaborasi akademik dengan lembaga riset, pemerintah, industri, serta perguruan tinggi dalam dan luar negeri.',
                    'Membangun tata kelola akademik yang transparan, akuntabel, dan berpihak pada kemajuan mahasiswa.',
                ]),
                'foto' => null,
                'penulis' => null,
                'jabatan' => null,
            ],
            [
                'slug' => 'tujuan',
                'judul' => 'Tujuan Penyelenggaraan',
                'konten' => implode("\n", [
                    'Meningkatkan kapasitas dosen pembimbing dan kualitas bimbingan tesis/disertasi.',
                    'Memperluas akses data, laboratorium, dan publikasi ilmiah bagi seluruh mahasiswa.',
                    'Meningkatkan serapan hasil riset dalam perumusan kebijakan pada tingkat nasional dan daerah.',
                ]),
                'foto' => null,
                'penulis' => null,
                'jabatan' => null,
            ],
        ];

        foreach ($pages as $page) {
            Page::firstOrCreate(['slug' => $page['slug']], array_merge($page, ['is_published' => true]));
        }

        $facilities = [
            [
                'slug' => 'perpustakaan-digital-terpadu',
                'nama' => 'Perpustakaan Digital Terpadu',
                'ikon' => 'library',
                'deskripsi' => 'Akses 24 jam ke lebih dari 120.000 jurnal elektronik, e-book, dan repositori tesis/disertasi melalui SSO URI.',
                'rincian' => ['Koleksi jurnal & prosiding bereputasi', 'Akses repositori institusi', 'Layanan referensi & bimbingan literatur'],
                'urutan' => 1,
            ],
            [
                'slug' => 'laboratorium-riset-lingkungan-data-spasial',
                'nama' => 'Laboratorium Riset Lingkungan & Data Spasial',
                'ikon' => 'biotech',
                'deskripsi' => 'Fasilitas analisis kualitas lingkungan, pemodelan geospasial, dan komputasi berkinerja tinggi.',
                'rincian' => ['Workstation pemodelan iklim & sains data', 'Peralatan uji sampel air dan tanah', 'Akses citra satelit & SIG'],
                'urutan' => 2,
            ],
            [
                'slug' => 'auditorium-ruang-sidang-terbuka',
                'nama' => 'Auditorium & Ruang Sidang Terbuka',
                'ikon' => 'podium',
                'deskripsi' => 'Ruang sidang promosi doktor, seminar, dan kuliah umum dengan sistem hibrida daring-luring.',
                'rincian' => ['Auditorium Kaplan 250 orang', 'Tiga ruang sidang tesis/disertasi', 'Siaran langsung & rekaman seminar'],
                'urutan' => 3,
            ],
            [
                'slug' => 'pusat-kolaborasi-inkubasi-riset',
                'nama' => 'Pusat Kolaborasi & Inkubasi Riset',
                'ikon' => 'groups',
                'deskripsi' => 'Ruang kerja bersama untuk diskusi tim peneliti, pendampingan publikasi, dan kolaborasi lintas lembaga.',
                'rincian' => ['Ruang diskusi kelompok & meeting', 'Klinik publikasi ilmiah', 'Pendampingan proposal riset kolaboratif'],
                'urutan' => 4,
            ],
            [
                'slug' => 'layanan-akademik-mahasiswa',
                'nama' => 'Layanan Akademik Mahasiswa',
                'ikon' => 'check',
                'deskripsi' => 'Pendampingan administrasi KRS, bimbingan akademik, dan layanan konsultasi program S2/S3.',
                'rincian' => ['Konsultasi rencana studi & bimbingan', 'Layanan verifikasi kelulusan & transkrip', 'Helpdesk portal akademik'],
                'urutan' => 5,
            ],
            [
                'slug' => 'infrastruktur-jaringan-akses-daring',
                'nama' => 'Infrastruktur Jaringan & Akses Daring',
                'ikon' => 'link',
                'deskripsi' => 'Koneksi kampus berkecepatan tinggi, akses SSO terpadu, dan dukungan seminar hibrida.',
                'rincian' => ['Wi-Fi kampus & akses SSO URI', 'Portal akademik & repositori', 'Dukungan teknis kegiatan daring'],
                'urutan' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['slug' => $facility['slug']], array_merge($facility, ['is_published' => true]));
        }

        $slides = [
            [
                'eyebrow' => 'SEKOLAH PASCASARJANA • UNIVERSITAS REPUBLIK INDONESIA',
                'judul' => 'Membangun Pemimpin Akademik dan Peneliti Berdampak bagi Bangsa',
                'deskripsi' => 'Program Magister (S2) dan Doktor (S3) berbasis riset untuk menjawab tantangan pembangunan berkelanjutan, tata kelola publik, dan ketahanan nasional.',
                'gambar' => 'hero-academic.svg',
                'tautan' => '/program-studi',
                'urutan' => 1,
            ],
            [
                'eyebrow' => 'JADWAL SIDANG & SEMINAR AKADEMIK',
                'judul' => 'Ruang Terbuka untuk Diseminasi Ilmu dan Inovasi Kebijakan',
                'deskripsi' => 'Ikuti seminar proposal, ujian tertutup, promosi doktor, dan kuliah tamu yang terbuka bagi mahasiswa serta mitra akademik.',
                'gambar' => 'hero-academic.svg',
                'tautan' => '/jadwal-seminar',
                'urutan' => 2,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::firstOrCreate(['judul' => $slide['judul']], array_merge($slide, ['is_published' => true]));
        }

        $testimonials = [
            [
                'nama' => 'Dr. Lestari Wulandari, M.Si.',
                'jabatan' => 'Alumni Doktor Studi Pembangunan Berkelanjutan',
                'kutipan' => 'Lingkungan riset di SPs URI mendorong saya menghasilkan disertasi yang langsung dapat dimanfaatkan dalam perumusan kebijakan energi daerah.',
                'urutan' => 1,
            ],
            [
                'nama' => 'Andi Pratama, M.Kom.',
                'jabatan' => 'Analis Data Kebijakan, BUMN',
                'kutipan' => 'Kolaborasi lintas disiplin dan akses data riset membuat proses belajar di program magister terasa relevan dengan tantangan kerja nyata.',
                'urutan' => 2,
            ],
            [
                'nama' => 'Prof. Dr. Agus Salim',
                'jabatan' => 'Peneliti Utama BRIN',
                'kutipan' => 'Seminar dan sidang terbuka di SPs URI menjadi ruang dialog yang kritis sekaligus konstruktif antara akademisi dan pembuat kebijakan.',
                'urutan' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(['nama' => $testimonial['nama']], array_merge($testimonial, ['is_published' => true]));
        }

        $links = [
            ['label' => 'Universitas Republik Indonesia', 'url' => 'https://uri.ac.id', 'kategori' => 'footer', 'urutan' => 1],
            ['label' => 'Direktorat Jenderal Pendidikan Tinggi', 'url' => 'https://dikti.kemendikbudristek.go.id', 'kategori' => 'footer', 'urutan' => 2],
            ['label' => 'Badan Riset dan Inovasi Nasional', 'url' => 'https://brin.go.id', 'kategori' => 'mitra', 'urutan' => 3],
            ['label' => 'BAN-PT', 'url' => 'https://banpt.go.id', 'kategori' => 'mitra', 'urutan' => 4],
        ];

        foreach ($links as $link) {
            SiteLink::firstOrCreate(['label' => $link['label']], array_merge($link, ['is_published' => true]));
        }
    }
}
