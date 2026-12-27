@props(['post', 'featured' => false])
@if ($featured)
    <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-6 bg-surface-container-low">
            <img src="{{ asset('images/' . $post['gambar']) }}" alt="" class="w-full h-full object-cover min-h-56" loading="lazy">
        </div>
        <div class="lg:col-span-6 p-6 md:p-8 flex flex-col justify-center gap-4">
            <div class="flex items-center gap-3">
                <x-badge variant="gold">{{ $post['kategori'] }}</x-badge>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $post['tanggal_label'] }}</span>
            </div>
            <h2 class="font-headline text-headline-md text-primary text-balance">
                <a href="{{ route('berita.show', $post['slug']) }}" class="hover:underline">{{ $post['judul'] }}</a>
            </h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $post['ringkasan'] }}</p>
            <a href="{{ route('berita.show', $post['slug']) }}" class="inline-flex w-fit items-center gap-1.5 font-label text-label-lg text-primary hover:underline">
                <span>Baca Artikel Lengkap</span>
                <x-icon name="arrow-forward" class="w-4 h-4" />
            </a>
        </div>
    </article>
@else
    <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col h-full">
        <img src="{{ asset('images/' . $post['gambar']) }}" alt="" class="w-full h-44 object-cover" loading="lazy">
        <div class="p-6 flex flex-col justify-between gap-3 flex-1">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm text-secondary">{{ strtoupper($post['kategori']) }} • {{ strtoupper($post['tanggal_label']) }}</span>
                <h3 class="font-title text-title-lg text-on-surface text-balance">
                    <a href="{{ route('berita.show', $post['slug']) }}" class="hover:text-primary hover:underline">{{ $post['judul'] }}</a>
                </h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $post['ringkasan'] }}</p>
            </div>
            <a href="{{ route('berita.show', $post['slug']) }}" class="font-label text-label-md text-primary hover:underline">Baca selengkapnya →</a>
        </div>
    </article>
@endif
