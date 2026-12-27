@props(['active' => ''])
@php
    $coreLinks = [
        'beranda' => ['label' => 'Beranda', 'href' => '/'],
        'seminar' => ['label' => 'Jadwal Seminar', 'href' => '/jadwal-seminar'],
        'program' => ['label' => 'Program S2/S3', 'href' => '/program-studi'],
        'berita' => ['label' => 'Berita', 'href' => '/berita'],
    ];
    $extraLinks = [
        'profil' => ['label' => 'Profil', 'href' => '/profil'],
        'fasilitas' => ['label' => 'Fasilitas', 'href' => '/fasilitas'],
    ];
    $allLinks = array_merge(
        ['beranda' => $coreLinks['beranda'], 'profil' => $extraLinks['profil']],
        ['seminar' => $coreLinks['seminar'], 'program' => $coreLinks['program'], 'fasilitas' => $extraLinks['fasilitas'], 'berita' => $coreLinks['berita']]
    );
@endphp
<header class="sticky top-0 z-40 bg-primary text-on-primary border-b border-primary-hover" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 md:px-6 h-20 flex items-center justify-between gap-4">
        <a href="/" class="flex items-center gap-3 shrink-0">
            <div class="w-10 h-10 rounded bg-accent-gold text-on-accent-gold flex items-center justify-center shrink-0">
                <x-icon name="school" class="w-6 h-6" />
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-lg text-on-primary leading-tight">Sekolah Pascasarjana</span>
                <span class="font-body text-body-sm text-primary-container">Universitas Republik Indonesia</span>
            </div>
        </a>

        <nav class="hidden lg:flex items-center gap-4 xl:gap-6" aria-label="Navigasi Utama">
            @foreach ($coreLinks as $key => $link)
                <a href="{{ $link['href'] }}"
                   @class([
                       'font-label text-label-lg py-1 whitespace-nowrap transition-colors duration-150',
                       'text-accent-gold border-b-2 border-accent-gold' => $active === $key,
                       'text-on-primary hover:text-accent-gold' => $active !== $key,
                   ])
                   @if ($active === $key) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
            @foreach ($extraLinks as $key => $link)
                <a href="{{ $link['href'] }}"
                   @class([
                       'hidden xl:inline-flex font-label text-label-lg py-1 whitespace-nowrap transition-colors duration-150',
                       'text-accent-gold border-b-2 border-accent-gold' => $active === $key,
                       'text-on-primary hover:text-accent-gold' => $active !== $key,
                   ])
                   @if ($active === $key) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
            <a href="/login" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-accent-gold text-on-accent-gold font-label text-label-md hover:bg-secondary-container transition-colors duration-150 whitespace-nowrap">
                <x-icon name="lock" class="w-4 h-4" />
                <span>Masuk Admin</span>
            </a>
        </nav>

        <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-primary-container text-on-primary hover:bg-primary-hover transition-colors duration-150 shrink-0">
            <x-icon name="menu" class="w-6 h-6" x-show="!open" />
            <x-icon name="close" class="w-6 h-6" x-show="open" x-cloak />
        </button>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity class="lg:hidden bg-primary-hover border-t border-primary-container/20 px-4 py-4">
        <nav class="flex flex-col gap-1" aria-label="Navigasi Mobile">
            @foreach ($allLinks as $key => $link)
                <a href="{{ $link['href'] }}" x-on:click="open = false"
                   @class([
                       'flex items-center justify-between px-3 py-2.5 rounded font-label text-label-lg',
                       'bg-primary text-accent-gold' => $active === $key,
                       'text-on-primary hover:bg-primary' => $active !== $key,
                   ])>
                    <span>{{ $link['label'] }}</span>
                    <x-icon name="chevron-right" class="w-4 h-4 text-primary-container" />
                </a>
            @endforeach
            <a href="/login" class="mt-3 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-accent-gold text-on-accent-gold font-label text-label-md hover:bg-secondary-container transition-colors duration-150">
                <x-icon name="lock" class="w-4 h-4" />
                <span>Masuk Admin</span>
            </a>
        </nav>
    </div>
</header>
