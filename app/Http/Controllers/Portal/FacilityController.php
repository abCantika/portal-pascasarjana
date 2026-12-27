<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('public.fasilitas', [
            'facilities' => Facility::published()->orderBy('urutan')->get(),
            'jamLayanan' => [
                ['label' => 'Perpustakaan & Ruang Baca', 'nilai' => 'Senin–Jumat, 08.00–20.00 WIB'],
                ['label' => 'Laboratorium Riset', 'nilai' => 'Senin–Jumat, 08.00–17.00 WIB'],
                ['label' => 'Layanan Akademik', 'nilai' => 'Senin–Jumat, 08.00–16.00 WIB'],
                ['label' => 'Akses Digital & Repositori', 'nilai' => '24 jam melalui SSO URI'],
            ],
        ]);
    }
}
