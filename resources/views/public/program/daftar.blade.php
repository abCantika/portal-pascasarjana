@extends('layouts.public')

@section('title', 'Daftar Program Studi S2 & S3')

@section('content')
<x-page-header eyebrow="PROGRAM PASCASARJANA" title="Daftar Program Studi" description="Temukan program Magister (S2) dan Doktor (S3) yang sesuai dengan minat riset dan aspirasi karier Anda." />

<section class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-outline-variant pb-4">
            <div class="flex flex-wrap gap-2">
                @foreach (['all' => 'Semua Program', 'S2' => 'Magister (S2)', 'S3' => 'Doktor (S3)'] as $key => $label)
                    <a href="{{ route('program.index', $key === 'all' ? [] : ['jenjang' => $key]) }}"
                       class="px-4 py-2 rounded font-label text-label-md border transition-colors duration-150 {{ $jenjang === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container-low' }}">
                        {{ $label }} <span class="tabular-nums opacity-80">({{ $counts[$key] }})</span>
                    </a>
                @endforeach
            </div>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Menampilkan {{ $items->count() }} program studi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($items as $program)
                <x-card-program :program="$program" />
            @empty
                <p class="font-body text-body-md text-on-surface-variant">Belum ada program studi untuk jenjang ini.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
