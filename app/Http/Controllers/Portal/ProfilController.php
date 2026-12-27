<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $sambutan = Page::published()->where('slug', 'sambutan-direktur')->first();
        $visi = Page::published()->where('slug', 'visi')->first();
        $misi = Page::published()->where('slug', 'misi')->first();
        $tujuan = Page::published()->where('slug', 'tujuan')->first();

        return view('public.profil', [
            'direktur' => [
                'foto_url' => $sambutan?->foto_url ?? asset('images/direktur.svg'),
                'nama' => $sambutan?->penulis ?? 'Direktur Sekolah Pascasarjana URI',
                'jabatan' => $sambutan?->jabatan ?? 'Direktur Sekolah Pascasarjana URI',
                'kutipan' => $sambutan?->konten ?? '',
            ],
            'visi' => $visi?->konten ?? '',
            'misi' => $this->lines($misi?->konten),
            'tujuan' => $this->lines($tujuan?->konten),
            'identitas' => [
                ['label' => 'Nama Lembaga', 'nilai' => 'Sekolah Pascasarjana Universitas Republik Indonesia'],
                ['label' => 'Singkatan', 'nilai' => 'SPs URI'],
                ['label' => 'Alamat', 'nilai' => 'Jl. Merdeka Akademik No. 10, Kampus Terpadu URI'],
                ['label' => 'Kontak', 'nilai' => 'Telp (021) 555-0192 • sps@uri.ac.id'],
                ['label' => 'Akreditasi Institusi', 'nilai' => 'Unggul (BAN-PT)'],
                ['label' => 'Program', 'nilai' => 'Magister (S2) & Doktor (S3)'],
            ],
        ]);
    }

    private function lines(?string $konten): array
    {
        if ($konten === null || trim($konten) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $konten))));
    }
}
