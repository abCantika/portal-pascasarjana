@extends('layouts.public')

@section('title', 'Fasilitas Akademik')

@section('content')
<x-page-header eyebrow="LINGKUNGAN BELAJAR & RISET" title="Fasilitas Akademik" description="Sarana belajar, laboratorium, perpustakaan digital, dan layanan pendukung kegiatan S2/S3 di Sekolah Pascasarjana URI." />

<section class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-10">
        <img src="{{ asset('images/fasilitas.svg') }}" alt="Ilustrasi fasilitas akademik SPs URI" class="w-full aspect-[21/7] object-cover rounded-md border border-outline-variant">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($facilities as $facility)
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex items-start gap-4">
                    <div class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
                        <x-icon :name="$facility['ikon']" class="w-6 h-6" />
                    </div>
                    <div class="flex flex-col gap-3">
                        <h2 class="font-title text-title-lg text-primary">{{ $facility['nama'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $facility['deskripsi'] }}</p>
                        <ul class="flex flex-col gap-1.5">
                            @foreach ($facility['rincian'] ?? [] as $detail)
                                <li class="flex items-start gap-2 font-body text-body-sm text-on-surface-variant">
                                    <x-icon name="check" class="w-4 h-4 text-secondary shrink-0 mt-0.5" />
                                    <span>{{ $detail }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-primary">Jam Layanan</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($jamLayanan as $row)
                    <div class="p-4 rounded bg-surface-container-lowest border border-outline-variant flex flex-col gap-1">
                        <dt class="font-label text-label-sm text-secondary">{{ $row['label'] }}</dt>
                        <dd class="font-body text-body-md text-on-surface tabular-nums">{{ $row['nilai'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
@endsection
