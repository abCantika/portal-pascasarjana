@extends('layouts.public')

@section('title', 'Jadwal Seminar S2 & S3')

@section('content')
<x-page-header eyebrow="KEGIATAN AKADEMIK" title="Jadwal Seminar & Sidang" description="Informasi seminar proposal, seminar hasil, ujian tertutup, promosi doktor, dan kuliah tamu terbuka bagi mahasiswa serta publik akademik." />

<section class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-outline-variant pb-4">
            <div class="flex flex-wrap gap-2">
                @foreach (['akan-datang' => 'Akan Datang', 'selesai' => 'Selesai', 'all' => 'Semua'] as $key => $label)
                    <a href="{{ route('seminar.index', array_merge(request()->query(), ['status' => $key, 'page' => 1])) }}"
                       class="px-4 py-2 rounded font-label text-label-md border transition-colors duration-150 {{ $filters['status'] === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container-low' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Menampilkan {{ $paginator->total() }} dari {{ $totalSeminar }} seminar</span>
        </div>

        <form method="GET" action="{{ route('seminar.index') }}" class="bg-surface-container-low border border-outline-variant rounded-md p-4 md:p-6 flex flex-col gap-4">
            <input type="hidden" name="status" value="{{ $filters['status'] }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-4 flex flex-col gap-1.5">
                    <label for="q" class="font-label text-label-md text-on-surface">Cari Judul atau Pemateri</label>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Kata kunci seminar / pemateri"
                           class="w-full px-3 py-2.5 rounded border border-outline-variant bg-surface-container-lowest font-body text-body-md text-on-surface focus:outline-none focus:border-primary">
                </div>
                <div class="lg:col-span-2 flex flex-col gap-1.5">
                    <label for="jenjang" class="font-label text-label-md text-on-surface">Jenjang</label>
                    <select id="jenjang" name="jenjang" class="w-full px-3 py-2.5 rounded border border-outline-variant bg-surface-container-lowest font-body text-body-md text-on-surface focus:outline-none focus:border-primary">
                        <option value="all" @selected($filters['jenjang'] === 'all')>Semua Jenjang</option>
                        <option value="S2" @selected($filters['jenjang'] === 'S2')>Magister (S2)</option>
                        <option value="S3" @selected($filters['jenjang'] === 'S3')>Doktor (S3)</option>
                    </select>
                </div>
                <div class="lg:col-span-3 flex flex-col gap-1.5">
                    <label for="jenis" class="font-label text-label-md text-on-surface">Jenis Seminar</label>
                    <select id="jenis" name="jenis" class="w-full px-3 py-2.5 rounded border border-outline-variant bg-surface-container-lowest font-body text-body-md text-on-surface focus:outline-none focus:border-primary">
                        <option value="all" @selected($filters['jenis'] === 'all')>Semua Jenis</option>
                        @foreach ($jenisOptions as $option)
                            <option value="{{ $option }}" @selected($filters['jenis'] === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2 flex flex-col gap-1.5">
                    <label for="waktu" class="font-label text-label-md text-on-surface">Waktu</label>
                    <select id="waktu" name="waktu" class="w-full px-3 py-2.5 rounded border border-outline-variant bg-surface-container-lowest font-body text-body-md text-on-surface focus:outline-none focus:border-primary">
                        <option value="all" @selected($filters['waktu'] === 'all')>Semua Waktu</option>
                        <option value="minggu-ini" @selected($filters['waktu'] === 'minggu-ini')>Minggu Ini</option>
                        <option value="bulan-ini" @selected($filters['waktu'] === 'bulan-ini')>{{ now()->translatedFormat('F Y') }}</option>
                    </select>
                </div>
                <div class="lg:col-span-1 flex gap-2">
                    <button type="submit" class="w-full px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors duration-150">Filter</button>
                </div>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="font-body text-body-sm text-on-surface-variant">Gunakan filter di atas untuk mempersempit daftar seminar.</span>
                <a href="{{ route('seminar.index', ['status' => $filters['status']]) }}" class="font-label text-label-md text-primary hover:underline">Reset Filter</a>
            </div>
        </form>

        @if ($paginator->isEmpty())
            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-3">
                <x-icon name="search" class="w-8 h-8 text-secondary" />
                <h2 class="font-title text-title-lg text-primary">Tidak ada seminar yang cocok</h2>
                <p class="font-body text-body-md text-on-surface-variant">Coba ubah kata kunci atau kombinasi filter pencarian.</p>
                <a href="{{ route('seminar.index', ['status' => $filters['status']]) }}" class="font-label text-label-lg text-primary hover:underline">Reset Filter</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($paginator as $seminar)
                    <x-card-seminar :seminar="$seminar" />
                @endforeach
            </div>
            <x-pagination :paginator="$paginator" />
        @endif
    </div>
</section>
@endsection
