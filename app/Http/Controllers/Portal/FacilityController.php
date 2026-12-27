<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class FacilityController extends Controller
{
    public static function data(): Collection
    {
        return collect([
            [
                'ikon' => 'library',
                'nama' => 'Perpustakaan Digital Terpadu',
                'deskripsi' => 'Akses 24 jam ke lebih dari 120.000 jurnal elektronik, e-book, dan repositori tesis/disertasi melalui SSO URI.',
                'rincian' => ['Koleksi jurnal & prosiding bereputasi', 'Akses repositori institusi', 'Layanan referensi & bimbingan literatur'],
            ],
            [
                'ikon' => 'biotech',
                'nama' => 'Laboratorium Riset Lingkungan & Data Spasial',
                'deskripsi' => 'Fasilitas analisis kualitas lingkungan, pemodelan geospasial, dan komputasi berkinerja tinggi.',
                'rincian' => ['Workstation pemodelan iklim & sains data', 'Peralatan uji sampel air dan tanah', 'Akses citra satelit & SIG'],
            ],
            [
                'ikon' => 'podium',
                'nama' => 'Auditorium & Ruang Sidang Terbuka',
                'deskripsi' => 'Ruang sidang promosi doktor, seminar, dan kuliah umum dengan sistem hibrida daring-luring.',
                'rincian' => ['Auditorium Kaplan 250 orang', 'Tiga ruang sidang tesis/disertasi', 'Siaran langsung & rekaman seminar'],
            ],
            [
                'ikon' => 'groups',
                'nama' => 'Pusat Kolaborasi & Inkubasi Riset',
                'deskripsi' => 'Ruang kerja bersama untuk diskusi tim peneliti, pendampingan publikasi, dan kolaborasi lintas lembaga.',
                'rincian' => ['Ruang diskusi kelompok & meeting', 'Klinik publikasi ilmiah', 'Pendampingan proposal riset kolaboratif'],
            ],
            [
                'ikon' => 'check',
                'nama' => 'Layanan Akademik Mahasiswa',
                'deskripsi' => 'Pendampingan administrasi KRS, bimbingan akademik, dan layanan konsultasi program S2/S3.',
                'rincian' => ['Konsultasi rencana studi & bimbingan', 'Layanan verifikasi kelulusan & transkrip', 'Helpdesk portal akademik'],
            ],
            [
                'ikon' => 'link',
                'nama' => 'Infrastruktur Jaringan & Akses Daring',
                'deskripsi' => 'Koneksi kampus berkecepatan tinggi, akses SSO terpadu, dan dukungan seminar hibrida.',
                'rincian' => ['Wi-Fi kampus & akses SSO URI', 'Portal akademik & repositori', 'Dukungan teknis kegiatan daring'],
            ],
        ]);
    }

    public function index(): View
    {
        return view('public.fasilitas', [
            'facilities' => self::data(),
            'jamLayanan' => [
                ['label' => 'Perpustakaan & Ruang Baca', 'nilai' => 'Senin–Jumat, 08.00–20.00 WIB'],
                ['label' => 'Laboratorium Riset', 'nilai' => 'Senin–Jumat, 08.00–17.00 WIB'],
                ['label' => 'Layanan Akademik', 'nilai' => 'Senin–Jumat, 08.00–16.00 WIB'],
                ['label' => 'Akses Digital & Repositori', 'nilai' => '24 jam melalui SSO URI'],
            ],
        ]);
    }
}
