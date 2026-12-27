@extends('layouts.public')

@section('title', 'Profil & Visi-Misi')

@section('content')
<x-page-header eyebrow="TENTANG SEKOLAH" title="Profil, Visi & Misi" description="Sekolah Pascasarjana Universitas Republik Indonesia menyelenggarakan pendidikan Magister (S2) dan Doktor (S3) berbasis riset interdisipliner." />

<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-4">
            <img src="{{ asset('images/' . $direktur['foto']) }}" alt="Foto Direktur SPs URI" class="w-full aspect-[4/5] object-cover rounded-md border border-outline-variant">
        </div>
        <div class="lg:col-span-8 flex flex-col gap-5">
            <span class="font-label text-label-md text-secondary">SAMBUTAN DIREKTUR</span>
            <blockquote class="font-body text-body-lg text-on-surface-variant border-l-4 border-accent-gold pl-5 text-pretty">“{{ $direktur['kutipan'] }}”</blockquote>
            <div class="flex flex-col">
                <span class="font-title text-title-lg text-primary">{{ $direktur['nama'] }}</span>
                <span class="font-body text-body-md text-on-surface-variant">{{ $direktur['jabatan'] }}</span>
            </div>
        </div>
    </div>
</section>

<section class="bg-surface-container-low py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md p-8 flex flex-col gap-3">
            <span class="font-label text-label-md text-secondary">VISI</span>
            <p class="font-headline text-headline-md text-primary text-balance">{{ $visi }}</p>
        </div>
        <div class="lg:col-span-7 flex flex-col gap-4">
            <span class="font-label text-label-md text-secondary">MISI</span>
            <ol class="flex flex-col gap-3">
                @foreach ($misi as $index => $item)
                    <li class="flex items-start gap-3 bg-surface-container-lowest border border-outline-variant rounded-md p-4">
                        <span class="w-7 h-7 inline-flex items-center justify-center rounded bg-primary text-on-primary font-mono text-mono-md shrink-0">{{ $index + 1 }}</span>
                        <span class="font-body text-body-md text-on-surface-variant">{{ $item }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-primary">Tujuan Penyelenggaraan</h2>
            <ul class="flex flex-col gap-3">
                @foreach ($tujuan as $item)
                    <li class="flex items-start gap-3">
                        <x-icon name="check" class="w-5 h-5 text-secondary shrink-0 mt-0.5" />
                        <span class="font-body text-body-md text-on-surface-variant">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="lg:col-span-5 bg-surface-container-low border border-outline-variant rounded-md p-6 flex flex-col gap-4">
            <h2 class="font-title text-title-lg text-primary">Identitas Lembaga</h2>
            <dl class="flex flex-col divide-y divide-outline-variant">
                @foreach ($identitas as $row)
                    <div class="py-3 flex flex-col gap-0.5">
                        <dt class="font-label text-label-sm text-secondary">{{ $row['label'] }}</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $row['nilai'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
@endsection
