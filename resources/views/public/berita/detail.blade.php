@extends('layouts.public')

@section('title', $post['judul'])

@section('content')
<x-page-header
    :eyebrow="strtoupper($post['kategori']) . ' • ' . strtoupper($post['tanggal_label'])"
    :title="$post['judul']"
    :description="$post['ringkasan']"
/>

<section class="py-10 md:py-14">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <article class="lg:col-span-8 flex flex-col gap-6">
            <div class="flex flex-wrap items-center gap-3">
                <x-badge variant="gold">{{ $post['kategori'] }}</x-badge>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $post['tanggal_label'] }}</span>
                <a href="{{ route('berita.index') }}" class="ml-auto inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
                    <x-icon name="arrow-back" class="w-4 h-4" />
                    <span>Kembali ke Berita</span>
                </a>
            </div>

            <img src="{{ asset('images/' . $post['gambar']) }}" alt="" class="w-full aspect-[16/8] object-cover rounded-md border border-outline-variant">

            <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 md:p-8 flex flex-col gap-5">
                @foreach ($post['isi'] as $paragraph)
                    <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>
        </article>

        <aside class="lg:col-span-4 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-primary">Bacaan Terkait</h2>
            @foreach ($terkait as $item)
                <a href="{{ route('berita.show', $item['slug']) }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-2 hover:border-primary transition-colors duration-150">
                    <span class="font-label text-label-sm text-secondary">{{ strtoupper($item['kategori']) }} • {{ $item['tanggal_label'] }}</span>
                    <h3 class="font-title text-title-md text-on-surface">{{ $item['judul'] }}</h3>
                    <span class="font-label text-label-md text-primary hover:underline">Baca selengkapnya →</span>
                </a>
            @endforeach
        </aside>
    </div>
</section>
@endsection
