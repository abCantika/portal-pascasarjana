<?php

namespace Database\Seeders;

use App\Models\Seminar;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class SeminarSeeder extends Seeder
{
    public function run(): void
    {
        $programIds = StudyProgram::pluck('id', 'slug');

        $seminars = [
            [
                'slug' => 'transformasi-tata-kelola-energi-terbarukan',
                'judul' => 'Transformasi Tata Kelola Energi Terbarukan di Kawasan Timur Indonesia: Pendekatan Kelembagaan Polisentris',
                'jenis' => 'Promosi Doktor',
                'program_slug' => 'doktor-studi-pembangunan-berkelanjutan',
                'pemateri' => 'Ahmad Fauzi Rahman, M.Si.',
                'moderator' => 'Prof. Dr. Bambang Setiawan, M.E.',
                'waktu' => '2027-01-07 09:00',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3 & Zoom',
                'tautan_daring' => 'https://meet.uri.ac.id/sidang-energi-terbarukan',
                'status' => 'terjadwal',
                'deskripsi' => 'Sidang promosi doktor terbuka yang memaparkan model kelembagaan polisentris untuk percepatan transisi energi terbarukan di wilayah kepulauan.',
                'abstrak' => 'Penelitian ini menganalisis dinamika kelembagaan dalam percepatan transisi energi terbarukan di wilayah kepulauan kawasan timur Indonesia. Dengan menggunakan metode campuran dan pemodelan jaringan aktor di empat provinsi, studi ini menunjukkan bahwa skema tata kelola polisentris mampu menekan biaya distribusi hingga 24%.',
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
                'program_slug' => 'magister-sains-data-terapan',
                'pemateri' => 'Siti Nurhaliza Putri, S.Si.',
                'moderator' => 'Dr. Andi Pratama, M.Kom.',
                'waktu' => '2027-01-08 13:30',
                'lokasi' => 'Ruang Sidang B204 & Zoom Hybrid',
                'tautan_daring' => 'https://meet.uri.ac.id/seminar-ketahanan-pangan',
                'status' => 'terjadwal',
                'deskripsi' => 'Paparan hasil penelitian pemodelan ketahanan pangan daerah menggunakan data penginderaan jauh multimodal.',
                'abstrak' => 'Studi ini menggabungkan citra satelit resolusi sedang, data curah hujan, dan statistik panen untuk membangun model prediksi ketahanan pangan tingkat kabupaten.',
                'penguji' => [
                    ['peran' => 'Pembimbing Utama', 'nama' => 'Dr. Andi Pratama, M.Kom.'],
                    ['peran' => 'Penguji Internal', 'nama' => 'Dr. Rina Suryani, M.Si.'],
                ],
            ],
            [
                'slug' => 'kebijakan-fiskal-hijau-insentif-manufaktur',
                'judul' => 'Kebijakan Fiskal Hijau dan Insentif Industri Manufaktur',
                'jenis' => 'Seminar Proposal',
                'program_slug' => 'doktor-studi-pembangunan-berkelanjutan',
                'pemateri' => 'Bagus Prasetyo, M.E.',
                'moderator' => 'Prof. Dr. Lestari Wulandari, M.Si.',
                'waktu' => '2027-01-11 10:00',
                'lokasi' => 'Ruang Rapat Senat Lt. 2',
                'tautan_daring' => null,
                'status' => 'terjadwal',
                'deskripsi' => 'Seminar proposal disertasi mengenai rancangan insentif fiskal hijau bagi industri manufaktur nasional.',
                'abstrak' => 'Penelitian ini mengkaji efektivitas instrumen fiskal hijau dalam mendorong efisiensi energi industri manufaktur melalui pendekatan ekonometri panel data.',
                'penguji' => [
                    ['peran' => 'Promotor', 'nama' => 'Prof. Dr. Lestari Wulandari, M.Si.'],
                    ['peran' => 'Ko-Promotor', 'nama' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.'],
                ],
            ],
            [
                'slug' => 'evaluasi-dampak-transportasi-publik-listrik',
                'judul' => 'Evaluasi Dampak Transportasi Publik Listrik Perkotaan',
                'jenis' => 'Seminar Proposal',
                'program_slug' => 'magister-kajian-ketahanan-nasional',
                'pemateri' => 'Nadia Kusuma Wardhani, S.T.',
                'moderator' => 'Dr. Sri Handayani, M.Han.',
                'waktu' => '2027-01-12 09:30',
                'lokasi' => 'Ruang Diskusi C102',
                'tautan_daring' => null,
                'status' => 'terjadwal',
                'deskripsi' => 'Proposal tesis tentang evaluasi kebijakan elektrifikasi angkutan umum perkotaan dan ketahanan energi.',
                'abstrak' => 'Kajian ini menilai dampak pengoperasian armada bus listrik terhadap penurunan emisi, biaya operasional, dan aksesibilitas mobilitas perkotaan.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Dr. Sri Handayani, M.Han.'],
                    ['peran' => 'Penguji', 'nama' => 'Dr. Bambang Suryono, M.T.'],
                ],
            ],
            [
                'slug' => 'tata-kelola-data-kesehatan-nasional-privasi',
                'judul' => 'Tata Kelola Data Kesehatan Nasional Berbasis Privasi',
                'jenis' => 'Seminar Hasil',
                'program_slug' => 'doktor-studi-pembangunan-berkelanjutan',
                'pemateri' => 'dr. Reza Mahendra, M.K.M.',
                'moderator' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                'waktu' => '2027-01-14 13:00',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3',
                'tautan_daring' => 'https://meet.uri.ac.id/seminar-data-kesehatan',
                'status' => 'terjadwal',
                'deskripsi' => 'Hasil riset kerangka tata kelola data kesehatan nasional dengan prinsip privasi oleh desain.',
                'abstrak' => 'Penelitian mengusulkan model tata kelola pertukaran data kesehatan antarlembaga yang menggabungkan federated learning dan kontrol akses berbasis peran.',
                'penguji' => [
                    ['peran' => 'Promotor', 'nama' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.'],
                    ['peran' => 'Penguji Eksternal', 'nama' => 'Dr. Maya Puspita, M.K.M.'],
                ],
            ],
            [
                'slug' => 'adaptasi-masyarakat-pesisir-kenaikan-muka-air-laut',
                'judul' => 'Adaptasi Masyarakat Pesisir Terhadap Kenaikan Muka Air Laut',
                'jenis' => 'Ujian Tertutup',
                'program_slug' => 'magister-ilmu-lingkungan',
                'pemateri' => 'Arif Budiman, S.Kel.',
                'moderator' => 'Dr. Dewi Anggraini, M.Si.',
                'waktu' => '2027-01-15 09:00',
                'lokasi' => 'Ruang Sidang A105',
                'tautan_daring' => null,
                'status' => 'terjadwal',
                'deskripsi' => 'Ujian tertutup tesis mengenai strategi adaptasi komunitas pesisir terhadap kenaikan muka air laut.',
                'abstrak' => 'Penelitian ini memetakan strategi adaptasi berbasis komunitas di tiga desa pesisir dan mengevaluasi ketahanan infrastruktur serta mata pencaharian.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Dr. Dewi Anggraini, M.Si.'],
                    ['peran' => 'Penguji', 'nama' => 'Prof. Dr. Ir. Sudarto, M.Sc.'],
                ],
            ],
            [
                'slug' => 'kuliah-tamu-kebijakan-publik-berbasis-bukti',
                'judul' => 'Kuliah Tamu: Tata Kelola Kebijakan Publik Berbasis Bukti',
                'jenis' => 'Kuliah Tamu',
                'program_slug' => 'magister-manajemen-kebijakan-publik',
                'pemateri' => 'Prof. Dr. Agus Salim (BRIN)',
                'moderator' => 'Prof. Dr. Bambang Setiawan, M.E.',
                'waktu' => '2027-01-19 14:00',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3',
                'tautan_daring' => 'https://meet.uri.ac.id/kuliah-tamu-kebijakan',
                'status' => 'terjadwal',
                'deskripsi' => 'Kuliah tamu terbuka membahas pemanfaatan bukti empiris dalam perumusan kebijakan publik nasional.',
                'abstrak' => 'Paparan ini mengulas praktik evidence-based policy making di lembaga riset pemerintah dan peran perguruan tinggi dalam menghasilkan bukti kebijakan.',
                'penguji' => [
                    ['peran' => 'Moderator', 'nama' => 'Prof. Dr. Bambang Setiawan, M.E.'],
                ],
            ],
            [
                'slug' => 'dinamika-kelembagaan-konservasi-ekosistem-tropis',
                'judul' => 'Dinamika Kelembagaan Konservasi Ekosistem Tropis',
                'jenis' => 'Promosi Doktor',
                'program_slug' => 'doktor-ilmu-lingkungan',
                'pemateri' => 'Laila Nur Aisyah, M.Si.',
                'moderator' => 'Prof. Dr. Ir. Sudarto, M.Sc.',
                'waktu' => '2026-12-18 09:00',
                'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3',
                'tautan_daring' => null,
                'status' => 'selesai',
                'deskripsi' => 'Sidang promosi doktor yang telah dilaksanakan dengan pembahasan tata kelola konservasi ekosistem tropis.',
                'abstrak' => 'Disertasi ini menganalisis interaksi antara institusi pemerintah, masyarakat adat, dan lembaga konservasi dalam pengelolaan kawasan hutan tropis.',
                'penguji' => [
                    ['peran' => 'Promotor', 'nama' => 'Prof. Dr. Ir. Sudarto, M.Sc.'],
                    ['peran' => 'Penguji Eksternal', 'nama' => 'Prof. Dr. Harianto, M.Si.'],
                ],
            ],
            [
                'slug' => 'analisis-risiko-bencana-hidrologi',
                'judul' => 'Analisis Risiko Bencana Hidrologi di Daerah Aliran Sungai Berkelanjutan',
                'jenis' => 'Ujian Tertutup',
                'program_slug' => 'magister-ilmu-lingkungan',
                'pemateri' => 'Dimas Aditya Pratama, S.T.',
                'moderator' => 'Dr. Dewi Anggraini, M.Si.',
                'waktu' => '2026-12-15 13:00',
                'lokasi' => 'Ruang Sidang A105',
                'tautan_daring' => null,
                'status' => 'selesai',
                'deskripsi' => 'Ujian tertutup tesis tentang pemodelan risiko banjir dan mitigasi berbasis tata guna lahan.',
                'abstrak' => 'Penelitian ini membangun peta risiko banjir dengan mengintegrasikan model hidrologi dan data tata guna lahan.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Dr. Dewi Anggraini, M.Si.'],
                    ['peran' => 'Penguji', 'nama' => 'Dr. Ir. Fajar Nugroho, M.T.'],
                ],
            ],
            [
                'slug' => 'transformasi-digital-layanan-pemerintahan-daerah',
                'judul' => 'Transformasi Digital Layanan Pemerintahan Daerah',
                'jenis' => 'Seminar Hasil',
                'program_slug' => 'magister-manajemen-kebijakan-publik',
                'pemateri' => 'Putri Amelia Kartika, S.I.P.',
                'moderator' => 'Prof. Dr. Bambang Setiawan, M.E.',
                'waktu' => '2026-12-10 10:00',
                'lokasi' => 'Ruang Sidang B204',
                'tautan_daring' => null,
                'status' => 'selesai',
                'deskripsi' => 'Seminar hasil penelitian mengenai implementasi layanan publik digital di pemerintah daerah.',
                'abstrak' => 'Studi ini mengevaluasi kualitas layanan publik digital di tiga kabupaten menggunakan kerangka kepuasan warga dan integrasi sistem data.',
                'penguji' => [
                    ['peran' => 'Pembimbing', 'nama' => 'Prof. Dr. Bambang Setiawan, M.E.'],
                    ['peran' => 'Penguji', 'nama' => 'Dr. Rizky Ramadhan, M.K.P.'],
                ],
            ],
        ];

        foreach ($seminars as $seminar) {
            $programSlug = $seminar['program_slug'];
            unset($seminar['program_slug']);

            Seminar::firstOrCreate(
                ['slug' => $seminar['slug']],
                array_merge($seminar, [
                    'study_program_id' => $programIds[$programSlug],
                    'is_published' => true,
                ]),
            );
        }
    }
}
