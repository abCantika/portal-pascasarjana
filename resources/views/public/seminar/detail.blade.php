@extends('layouts.public')

@section('title', $seminar['judul'])

@section('content')
<x-page-header
    :eyebrow="'JADWAL SEMINAR • ' . strtoupper($seminar['jenjang'])"
    :title="$seminar['judul']"
    :description="$seminar['deskripsi']"
/>

<section class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <div class="flex flex-wrap items-center gap-2">
            <x-badge :variant="$seminar['jenjang'] === 'S3' ? 'primary' : 'gold'">{{ strtoupper($seminar['jenjang']) }} • {{ strtoupper($seminar['jenis']) }}</x-badge>
            <x-badge :variant="$seminar['status'] === 'selesai' ? 'neutral' : 'success'">{{ $seminar['status'] === 'selesai' ? 'Selesai' : 'Terjadwal' }}</x-badge>
            <a href="{{ route('seminar.index') }}" class="ml-auto inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
                <x-icon name="arrow-back" class="w-4 h-4" />
                <span>Kembali ke Jadwal</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 flex flex-col gap-8">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 md:p-8 flex flex-col gap-5">
                    <h2 class="font-headline text-headline-md text-primary">Abstrak</h2>
                    <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $seminar['abstrak'] }}</p>
                </div>

                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 md:p-8 flex flex-col gap-5">
                    <h2 class="font-headline text-headline-md text-primary">Daftar Penguji &amp; Pembimbing</h2>
                    <ul class="flex flex-col divide-y divide-outline-variant">
                        @foreach ($seminar['penguji'] ?? [] as $person)
                            <li class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-body text-body-md text-on-surface">{{ $person['nama'] }}</span>
                                <span class="font-label text-label-sm text-secondary">{{ $person['peran'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-primary text-on-primary rounded-md p-6 flex flex-col gap-4">
                    <h2 class="font-title text-title-lg text-accent-gold">Detail Kegiatan</h2>
                    <dl class="flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            <x-icon name="calendar" class="w-5 h-5 text-accent-gold shrink-0 mt-0.5" />
                            <div class="flex flex-col">
                                <dt class="font-label text-label-sm text-primary-container">Waktu</dt>
                                <dd class="font-body text-body-md tabular-nums">{{ $seminar['waktu_label'] }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <x-icon name="location" class="w-5 h-5 text-accent-gold shrink-0 mt-0.5" />
                            <div class="flex flex-col">
                                <dt class="font-label text-label-sm text-primary-container">Lokasi</dt>
                                <dd class="font-body text-body-md">{{ $seminar['lokasi'] }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <x-icon name="podium" class="w-5 h-5 text-accent-gold shrink-0 mt-0.5" />
                            <div class="flex flex-col">
                                <dt class="font-label text-label-sm text-primary-container">Pemateri / Calon Lulusan</dt>
                                <dd class="font-body text-body-md">{{ $seminar['pemateri'] }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <x-icon name="groups" class="w-5 h-5 text-accent-gold shrink-0 mt-0.5" />
                            <div class="flex flex-col">
                                <dt class="font-label text-label-sm text-primary-container">Moderator</dt>
                                <dd class="font-body text-body-md">{{ $seminar['moderator'] }}</dd>
                            </div>
                        </div>
                    </dl>
                    @if ($seminar['tautan_daring'])
                        <a href="{{ $seminar['tautan_daring'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex w-fit items-center gap-2 px-4 py-2.5 rounded bg-accent-gold text-on-accent-gold font-label text-label-md hover:opacity-90">
                            <x-icon name="link" class="w-4 h-4" />
                            <span>Tautan Daring</span>
                        </a>
                    @endif
                </div>

                @if ($program)
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col gap-3">
                        <span class="font-label text-label-sm text-secondary">PROGRAM STUDI</span>
                        <h3 class="font-title text-title-lg text-primary">{{ $program['nama'] }}</h3>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $program['deskripsi'] }}</p>
                        <a href="{{ route('program.show', $program['slug']) }}" class="font-label text-label-md text-primary hover:underline">Lihat detail program →</a>
                    </div>
                @endif
            </aside>
        </div>

        @if ($terkait->isNotEmpty())
            <div class="flex flex-col gap-6 pt-6 border-t border-outline-variant">
                <h2 class="font-headline text-headline-md text-primary">Seminar Lain pada Program Ini</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($terkait as $item)
                        <x-card-seminar :seminar="$item" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
