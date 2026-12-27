@extends('layouts.public')

@section('title', 'Berita & Pengumuman')

@section('content')
<x-page-header eyebrow="INFORMASI AKADEMIK" title="Berita &amp; Pengumuman" description="Kabar terbaru seputar riset, akreditasi, fasilitas, kegiatan akademik, serta pengumuman resmi Sekolah Pascasarjana URI." />

<section class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <form method="GET" action="{{ route('berita.index') }}" class="bg-surface-container-low border border-outline-variant rounded-md p-4 md:p-6 flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1 flex flex-col gap-1.5">
                <label for="q" class="font-label text-label-md text-on-surface">Cari Berita</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Kata kunci judul atau ringkasan"
                       class="w-full px-3 py-2.5 rounded border border-outline-variant bg-surface-container-lowest font-body text-body-md text-on-surface focus:outline-none focus:border-primary">
            </div>
            <div class="sm:w-56 flex flex-col gap-1.5">
                <label for="kategori" class="font-label text-label-md text-on-surface">Kategori</label>
                <select id="kategori" name="kategori" class="w-full px-3 py-2.5 rounded border border-outline-variant bg-surface-container-lowest font-body text-body-md text-on-surface focus:outline-none focus:border-primary">
                    <option value="all" @selected($filters['kategori'] === 'all')>Semua Kategori</option>
                    @foreach ($kategoriOptions as $option)
                        <option value="{{ $option }}" @selected($filters['kategori'] === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors duration-150">Filter</button>
            <a href="{{ route('berita.index') }}" class="px-2 py-2.5 font-label text-label-md text-primary hover:underline">Reset</a>
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 flex flex-col gap-6">
                @forelse ($paginator as $post)
                    <x-card-berita :post="$post" featured />
                @empty
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-10 text-center">
                        <p class="font-body text-body-md text-on-surface-variant">Tidak ada berita yang cocok dengan pencarian Anda.</p>
                    </div>
                @endforelse
                <x-pagination :paginator="$paginator" />
            </div>

            <aside class="lg:col-span-4">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col h-full">
                    <div class="px-5 py-4 bg-primary text-on-primary flex items-center justify-between">
                        <h2 class="font-title text-title-lg">Pengumuman</h2>
                        <x-icon name="calendar" class="w-5 h-5 text-accent-gold" />
                    </div>
                    <div class="flex flex-col divide-y divide-outline-variant flex-1">
                        @foreach ($pengumuman as $item)
                            <x-card-pengumuman :item="$item" />
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
