<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'magister-ilmu-lingkungan',
                'nama' => 'Magister Ilmu Lingkungan',
                'jenjang' => 'S2',
                'gelar' => 'M.Si.',
                'lama_studi' => 4,
                'sks' => 40,
                'akreditasi' => 'Unggul',
                'koordinator' => 'Dr. Dewi Anggraini, M.Si.',
                'deskripsi' => 'Program magister interdisipliner yang membekali mahasiswa dalam analisis sistem lingkungan, kebijakan sumber daya alam, dan pembangunan berkelanjutan.',
                'konsentrasi' => ['Manajemen Sumber Daya Alam', 'Kebijakan & Hukum Lingkungan', 'Mitigasi Perubahan Iklim'],
                'prospek' => ['Peneliti & analis kebijakan lingkungan pada lembaga pemerintah', 'Konsultan ESG & keberlanjutan industri', 'Akademisi dan pengelola kawasan konservasi'],
                'persyaratan' => ['Sarjana (S1) dari perguruan tinggi terakreditasi', 'IPK minimal 3,00 (skala 4,00)', 'Portofolio riset atau pengalaman kerja relevan', 'Dua surat rekomendasi akademik'],
            ],
            [
                'slug' => 'magister-manajemen-kebijakan-publik',
                'nama' => 'Magister Manajemen Kebijakan Publik',
                'jenjang' => 'S2',
                'gelar' => 'M.K.P.',
                'lama_studi' => 4,
                'sks' => 42,
                'akreditasi' => 'Unggul',
                'koordinator' => 'Prof. Dr. Bambang Setiawan, M.E.',
                'deskripsi' => 'Membentuk analis kebijakan yang mampu merancang, mengevaluasi, dan mengimplementasikan program publik berbasis bukti dan tata kelola yang transparan.',
                'konsentrasi' => ['Analisis Kebijakan & Evaluasi Program', 'Tata Kelola Pemerintahan Daerah', 'Layanan Publik Digital'],
                'prospek' => ['Analis kebijakan di kementerian/lembaga & pemerintah daerah', 'Manajer program pada organisasi internasional', 'Konsultan tata kelola & reformasi birokrasi'],
                'persyaratan' => ['Sarjana (S1) dari semua rumpun ilmu', 'IPK minimal 3,00 (skala 4,00)', 'Esai motivasi kebijakan publik', 'Dua surat rekomendasi'],
            ],
            [
                'slug' => 'magister-kajian-ketahanan-nasional',
                'nama' => 'Magister Kajian Ketahanan Nasional',
                'jenjang' => 'S2',
                'gelar' => 'M.Han.',
                'lama_studi' => 4,
                'sks' => 42,
                'akreditasi' => 'Baik Sekali',
                'koordinator' => 'Dr. Sri Handayani, M.Han.',
                'deskripsi' => 'Program strategis yang mengkaji ketahanan ekonomi, energi, pangan, dan keamanan wilayah dalam kerangka ketahanan nasional.',
                'konsentrasi' => ['Ketahanan Energi & Pangan', 'Strategi Keamanan Wilayah', 'Ketahanan Sosial & Ekonomi'],
                'prospek' => ['Peneliti strategis pada lembaga kebijakan nasional', 'Perencana pembangunan daerah & sektor strategis', 'Analis risiko di organisasi publik/swasta'],
                'persyaratan' => ['Sarjana (S1) terakreditasi', 'IPK minimal 3,00 (skala 4,00)', 'Surat keterangan kerja/rekomendasi dosen', 'Wawancara seleksi'],
            ],
            [
                'slug' => 'magister-sains-data-terapan',
                'nama' => 'Magister Sains Data Terapan',
                'jenjang' => 'S2',
                'gelar' => 'M.Kom.',
                'lama_studi' => 4,
                'sks' => 40,
                'akreditasi' => 'Unggul',
                'koordinator' => 'Dr. Andi Pratama, M.Kom.',
                'deskripsi' => 'Menggabungkan statistik, pembelajaran mesin, dan rekayasa data untuk menyelesaikan masalah kebijakan publik, lingkungan, dan pembangunan.',
                'konsentrasi' => ['Analitik Kebijakan & Kesehatan Masyarakat', 'Pemodelan Geospasial & Iklim', 'Rekayasa Data Terpadu'],
                'prospek' => ['Data scientist di instansi pemerintah & BUMN', 'Analis riset kebijakan berbasis data', 'Konsultan analitik & sistem informasi'],
                'persyaratan' => ['Sarjana (S1) STEM, ekonomi, atau ilmu sosial kuantitatif', 'IPK minimal 3,00 (skala 4,00)', 'Bukti kemampuan pemrograman dasar', 'Portofolio proyek data (opsional)'],
            ],
            [
                'slug' => 'doktor-studi-pembangunan-berkelanjutan',
                'nama' => 'Doktor Studi Pembangunan Berkelanjutan',
                'jenjang' => 'S3',
                'gelar' => 'Dr.',
                'lama_studi' => 6,
                'sks' => 48,
                'akreditasi' => 'Unggul',
                'koordinator' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                'deskripsi' => 'Program doktoral interdisipliner untuk menghasilkan penelitian orisinal mengenai transisi pembangunan berkelanjutan, tata kelola, dan inovasi kebijakan.',
                'konsentrasi' => ['Transisi Energi & Ekonomi Hijau', 'Tata Kelola Pembangunan Daerah', 'Inovasi Kebijakan Berbasis Bukti'],
                'prospek' => ['Dosen & peneliti utama di perguruan tinggi', 'Peneliti senior lembaga riset nasional/internasional', 'Penasihat kebijakan strategis tingkat nasional'],
                'persyaratan' => ['Magister (S2) terakreditasi', 'IPK minimal 3,50 (skala 4,00)', 'Proposal disertasi awal', 'Dua surat rekomendasi akademik & wawancara'],
            ],
            [
                'slug' => 'doktor-ilmu-lingkungan',
                'nama' => 'Doktor Ilmu Lingkungan',
                'jenjang' => 'S3',
                'gelar' => 'Dr.',
                'lama_studi' => 6,
                'sks' => 48,
                'akreditasi' => 'Unggul',
                'koordinator' => 'Prof. Dr. Ir. Sudarto, M.Sc.',
                'deskripsi' => 'Mendidik peneliti doktoral yang mampu mengembangkan teori dan metode baru dalam konservasi ekosistem, pemulihan lingkungan, dan ketahanan iklim.',
                'konsentrasi' => ['Konservasi Ekosistem Tropis', 'Remediasi & Pengelolaan Sumber Daya', 'Ketahanan Iklim & Adaptasi'],
                'prospek' => ['Akademisi & promoter disertasi', 'Kepala lembaga riset lingkungan', 'Penasihat teknis organisasi konservasi & internasional'],
                'persyaratan' => ['Magister (S2) di bidang lingkungan atau terkait', 'IPK minimal 3,50 (skala 4,00)', 'Proposal disertasi & publikasi ilmiah', 'Wawancara dan ujian masuk doktor'],
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }
    }
}
