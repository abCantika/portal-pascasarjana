@extends('layouts.public')

@section('title', $program['nama'])

@section('content')
<x-page-header
    :eyebrow="'PROGRAM STUDI • ' . $program['jenjang']"
    :title="$program['nama']"
    :description="$program['deskripsi']"
/>

<section class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <div class="flex flex-wrap gap-2">
            <x-badge :variant="$program['jenjang'] === 'S3' ? 'primary' : 'gold'">{{ $program['jenjang'] === 'S3' ? 'DOKTOR (S3)' : 'MAGISTER (S2)' }}</x-badge>
            <x-badge variant="accent">AKREDITASI {{ strtoupper($program['akreditasi']) }}</x-badge>
            <x-badge variant="neutral">GELAR {{ $program['gelar'] }}</x-badge>
            <x-badge variant="neutral">{{ $program['sks'] }} SKS</x-badge>
            <x-badge variant="neutral">{{ $program['semester'] }} Semester</x-badge>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 flex flex-col gap-8">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <h2 class="font-headline text-headline-md text-primary">Konsentrasi &amp; Bidang Kajian</h2>
                    <ul class="flex flex-col gap-3">
                        @foreach ($program['konsentrasi'] ?? [] as $item)
                            <li class="flex items-start gap-3">
                                <x-icon name="check" class="w-5 h-5 text-secondary shrink-0 mt-0.5" />
                                <span class="font-body text-body-md text-on-surface-variant">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <h2 class="font-headline text-headline-md text-primary">Prospek Lulusan</h2>
                    <ul class="flex flex-col gap-3">
                        @foreach ($program['prospek'] ?? [] as $item)
                            <li class="flex items-start gap-3">
                                <x-icon name="arrow-forward" class="w-4 h-4 text-primary shrink-0 mt-1" />
                                <span class="font-body text-body-md text-on-surface-variant">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <h2 class="font-headline text-headline-md text-primary">Persyaratan Masuk</h2>
                    <ul class="flex flex-col gap-3">
                        @foreach ($program['persyaratan'] ?? [] as $item)
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-accent-gold shrink-0 mt-2"></span>
                                <span class="font-body text-body-md text-on-surface-variant">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-primary text-on-primary rounded-md p-6 flex flex-col gap-4">
                    <span class="font-label text-label-md text-accent-gold">INFORMASI PROGRAM</span>
                    <div class="flex flex-col divide-y divide-primary-container/30">
                        <div class="py-3 flex flex-col gap-0.5">
                            <span class="font-label text-label-sm text-primary-container">Jenjang</span>
                            <span class="font-title text-title-md">{{ $program['jenjang'] === 'S3' ? 'Doktor (S3)' : 'Magister (S2)' }}</span>
                        </div>
                        <div class="py-3 flex flex-col gap-0.5">
                            <span class="font-label text-label-sm text-primary-container">Koordinator Program</span>
                            <span class="font-body text-body-md">{{ $program['koordinator'] }}</span>
                        </div>
                        <div class="py-3 flex flex-col gap-0.5">
                            <span class="font-label text-label-sm text-primary-container">Beban Studi</span>
                            <span class="font-mono text-mono-md">{{ $program['sks'] }} SKS • {{ $program['semester'] }} Semester</span>
                        </div>
                    </div>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-3">
                    <h3 class="font-title text-title-lg text-primary">Seminar &amp; Sidang Terkait</h3>
                    @forelse ($seminars as $seminar)
                        <a href="{{ route('seminar.show', $seminar['slug']) }}" class="py-2 border-b border-outline-variant last:border-0 flex flex-col gap-1 hover:text-primary">
                            <span class="font-label text-label-sm text-secondary">{{ strtoupper($seminar['jenis']) }} • {{ $seminar['waktu_label'] }}</span>
                            <span class="font-body text-body-sm text-on-surface">{{ Str::limit($seminar['judul'], 70) }}</span>
                        </a>
                    @empty
                        <p class="font-body text-body-sm text-on-surface-variant">Belum ada agenda seminar untuk program ini.</p>
                    @endforelse
                    <a href="{{ route('seminar.index') }}" class="font-label text-label-md text-primary hover:underline">Lihat semua jadwal seminar →</a>
                </div>
            </aside>
        </div>

        @if ($terkait->isNotEmpty())
            <div class="flex flex-col gap-6 pt-6 border-t border-outline-variant">
                <h2 class="font-headline text-headline-md text-primary">Program Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($terkait as $item)
                        <x-card-program :program="$item" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
