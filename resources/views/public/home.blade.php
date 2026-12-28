@extends('layouts.public')
@section('title', 'Beranda Portal Sekolah Pascasarjana')
@section('content')
<section
    x-data="{ slide: 0, slides: @js($heroSlides) }"
    x-init="if (slides.length > 1) setInterval(() => slide = (slide + 1) % slides.length, 7000)"
    class="relative bg-primary overflow-hidden"
>
    <div class="absolute inset-0">
        <template x-for="(item, index) in slides" :key="index">
            <img
                x-show="slide === index && Boolean(item.image_url)"
                x-bind:src="item.image_url"
                x-bind:alt="item.judul ?? ''"
                class="w-full h-full object-cover object-center opacity-60"
                x-transition.opacity.duration.700ms
            >
        </template>
        <div class="absolute inset-0 bg-gradient-to-r from-primary/90 via-primary/65 to-primary/25"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 md:px-6 py-20 md:py-28 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-8 flex flex-col gap-5">
            <template x-for="(item, index) in slides" :key="index">
                <div x-show="slide === index" x-cloak class="flex flex-col gap-5" x-transition.opacity.duration.400ms>
                    <span x-text="item.eyebrow" class="font-label text-label-md text-accent-gold tracking-wide"></span>
                    <h1 x-text="item.judul" class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-primary text-balance max-w-3xl"></h1>
                    <p x-text="item.deskripsi" class="font-body text-body-lg text-primary-container max-w-2xl text-pretty"></p>
                </div>
            </template>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('seminar.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded bg-accent-gold text-on-accent-gold font-label text-label-lg hover:opacity-90 transition-opacity duration-150">
                    <span>Lihat Jadwal Seminar</span>
                    <x-icon name="arrow-forward" class="w-4 h-4" />
                </a>
                <a href="{{ route('program.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded border border-primary-container text-on-primary font-label text-label-lg hover:bg-on-primary/10 transition-colors duration-150">
                    <span>Jelajahi Program Studi</span>
                </a>
            </div>
        </div>
        <div class="lg:col-span-4 flex flex-col gap-4 bg-surface-container-lowest/95 border border-outline-variant rounded-md p-6">
            <span class="font-label text-label-md text-secondary">AKADEMIK HARI INI</span>
            <div class="flex flex-col gap-3">
                <div class="flex items-start gap-3">
                    <x-icon name="calendar" class="w-5 h-5 text-primary shrink-0 mt-0.5" />
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-on-surface">{{ $seminars->count() }} Seminar Terdekat</span>
                        <span class="font-body text-body-sm text-on-surface-variant">S2 &amp; S3 • Terbuka untuk publik</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <x-icon name="library" class="w-5 h-5 text-primary shrink-0 mt-0.5" />
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-on-surface">{{ $totalPrograms }} Program Pascasarjana</span>
                        <span class="font-body text-body-sm text-on-surface-variant">Magister (S2) &amp; Doktor (S3) terakreditasi</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <x-icon name="check" class="w-5 h-5 text-primary shrink-0 mt-0.5" />
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-on-surface">Akreditasi Unggul</span>
                        <span class="font-body text-body-sm text-on-surface-variant">BAN-PT • Penjaminan mutu berkelanjutan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="relative border-t border-primary-hover">
        <div class="max-w-7xl mx-auto px-4 md:px-6 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2" aria-label="Navigasi slide">
                <template x-for="(item, index) in slides" :key="index">
                    <button
                        type="button"
                        x-bind:aria-label="'Slide ' + (index + 1)"
                        x-bind:class="slide === index ? 'bg-accent-gold w-7' : 'bg-primary-container w-2'"
                        x-on:click="slide = index"
                        class="h-2 rounded-full transition-all duration-150"
                    ></button>
                </template>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" x-on:click="slide = (slide - 1 + slides.length) % slides.length" aria-label="Slide sebelumnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-primary-container text-on-primary hover:bg-on-primary/10">
                    <x-icon name="chevron-left" class="w-4 h-4" />
                </button>
                <button type="button" x-on:click="slide = (slide + 1) % slides.length" aria-label="Slide berikutnya" class="w-8 h-8 inline-flex items-center justify-center rounded border border-primary-container text-on-primary hover:bg-on-primary/10">
                    <x-icon name="chevron-right" class="w-4 h-4" />
                </button>
            </div>
        </div>
    </div>
</section>
<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-4">
            <img src="{{ $sambutanDirektur['foto_url'] }}" alt="Foto Direktur SPs URI" class="w-full aspect-[4/5] object-cover rounded-md border border-outline-variant">
        </div>
        <div class="lg:col-span-8 flex flex-col gap-5">
            <span class="font-label text-label-md text-secondary">SAMBUTAN DIREKTUR</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary text-balance">Komitmen pada Mutu Riset dan Pengabdian Publik</h2>
            <blockquote class="font-body text-body-lg text-on-surface-variant border-l-4 border-accent-gold pl-5 text-pretty">“{{ $sambutanDirektur['kutipan'] }}”</blockquote>
            <div class="flex flex-col">
                <span class="font-title text-title-lg text-primary">{{ $sambutanDirektur['nama'] }}</span>
                <span class="font-body text-body-md text-on-surface-variant">{{ $sambutanDirektur['jabatan'] }}</span>
            </div>
            <a href="{{ route('profil') }}" class="inline-flex w-fit items-center gap-1.5 font-label text-label-lg text-primary hover:underline">
                <span>Profil &amp; Visi-Misi</span>
                <x-icon name="arrow-forward" class="w-4 h-4" />
            </a>
        </div>
    </div>
</section>
<section class="bg-surface-container-low py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <x-section-title eyebrow="AGENDA AKADEMIK" title="Jadwal Seminar Terdekat" href="{{ route('seminar.index') }}" linkText="Semua Jadwal" />
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($seminars as $seminar)
                <x-card-seminar :seminar="$seminar" />
            @endforeach
        </div>
    </div>
</section>
<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <x-section-title eyebrow="PENDIDIKAN PASCASARJANA" title="Program Studi Unggulan" href="{{ route('program.index') }}" linkText="Semua Program" />
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($programs as $program)
                <x-card-program :program="$program" />
            @endforeach
        </div>
    </div>
</section>
<section class="bg-surface-container-low py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <x-section-title eyebrow="INFORMASI TERKINI" title="Berita &amp; Pengumuman" href="{{ route('berita.index') }}" linkText="Semua Berita" />
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 flex flex-col gap-6">
                @if ($beritaUtama)
                    <x-card-berita :post="$beritaUtama" featured />
                @else
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-8 font-body text-body-md text-on-surface-variant">Belum ada berita terbit.</div>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($beritaLainnya as $post)
                        <x-card-berita :post="$post" />
                    @endforeach
                </div>
            </div>
            <aside class="lg:col-span-4">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden h-full flex flex-col">
                    <div class="px-5 py-4 bg-primary text-on-primary flex items-center justify-between">
                        <h3 class="font-title text-title-lg">Pengumuman</h3>
                        <x-icon name="calendar" class="w-5 h-5 text-accent-gold" />
                    </div>
                    <div class="flex flex-col divide-y divide-outline-variant flex-1">
                        @foreach ($pengumuman as $item)
                            <x-card-pengumuman :item="$item" />
                        @endforeach
                    </div>
                    <a href="{{ route('berita.index') }}" class="px-5 py-3 border-t border-outline-variant font-label text-label-md text-primary hover:bg-surface-container-low">Lihat semua pengumuman →</a>
                </div>
            </aside>
        </div>
    </div>
</section>
<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <x-section-title eyebrow="LINGKUNGAN BELAJAR" title="Fasilitas Akademik" href="{{ route('fasilitas') }}" linkText="Detail Fasilitas" />
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($facilities as $facility)
                <x-card-fasilitas :facility="$facility" />
            @endforeach
        </div>
    </div>
</section>
<section class="bg-accent-gold py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex flex-col gap-1.5">
            <h2 class="font-headline text-headline-md text-on-accent-gold text-balance">Siap Mengikuti Kegiatan Akademik SPs URI?</h2>
            <p class="font-body text-body-md text-on-accent-gold/90">Telusuri jadwal seminar terbuka dan program S2/S3 yang sesuai dengan tujuan akademik Anda.</p>
        </div>
        <a href="{{ route('seminar.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover transition-colors duration-150 whitespace-nowrap">
            <span>Lihat Jadwal Seminar</span>
            <x-icon name="arrow-forward" class="w-4 h-4" />
        </a>
    </div>
</section>
@endsection