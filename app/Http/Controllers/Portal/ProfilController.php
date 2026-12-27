<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        return view('public.profil', [
            'direktur' => [
                'foto' => 'direktur.svg',
                'nama' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
                'jabatan' => 'Direktur Sekolah Pascasarjana URI',
                'kutipan' => 'Kami membina budaya riset yang jujur, interdisipliner, dan berorientasi pada kemaslahatan masyarakat. Setiap lulusan diharapkan tidak hanya menguasai metode ilmiah, tetapi juga berani menghasilkan solusi bagi persoalan publik.',
            ],
            'visi' => 'Menjadi sekolah pascasarjana unggul di Asia Tenggara yang menghasilkan peneliti dan pemimpin berintegritas untuk pembangunan berkelanjutan.',
            'misi' => [
                'Menyelenggarakan program Magister (S2) dan Doktor (S3) berbasis riset interdisipliner dengan standar mutu internasional.',
                'Menghasilkan publikasi ilmiah dan inovasi yang menjawab tantangan kebijakan publik, lingkungan, dan ketahanan nasional.',
                'Memperkuat kolaborasi akademik dengan lembaga riset, pemerintah, industri, serta perguruan tinggi dalam dan luar negeri.',
                'Membangun tata kelola akademik yang transparan, akuntabel, dan berpihak pada kemajuan mahasiswa.',
            ],
            'tujuan' => [
                'Meningkatkan kapasitas dosen pembimbing dan kualitas bimbingan tesis/disertasi.',
                'Memperluas akses data, laboratorium, dan publikasi ilmiah bagi seluruh mahasiswa.',
                'Meningkatkan serapan hasil riset dalam perumusan kebijakan pada tingkat nasional dan daerah.',
            ],
            'identitas' => [
                ['label' => 'Nama Lembaga', 'nilai' => 'Sekolah Pascasarjana Universitas Republik Indonesia'],
                ['label' => 'Singkatan', 'nilai' => 'SPs URI'],
                ['label' => 'Alamat', 'nilai' => 'Jl. Merdeka Akademik No. 10, Kampus Terpadu URI'],
                ['label' => 'Kontak', 'nilai' => 'Telp (021) 555-0192 • sps@uri.ac.id'],
                ['label' => 'Akreditasi Institusi', 'nilai' => 'Unggul (BAN-PT)'],
                ['label' => 'Program', 'nilai' => '4 Magister (S2) • 2 Doktor (S3)'],
            ],
        ]);
    }
}
