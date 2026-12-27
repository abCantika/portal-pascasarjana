@props(['eyebrow' => '', 'title', 'href' => '', 'linkText' => 'Lihat Semua'])
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="flex flex-col gap-1.5">
        @if ($eyebrow)
            <span class="font-label text-label-md text-secondary">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary text-balance">{{ $title }}</h2>
    </div>
    @if ($href)
        <a href="{{ $href }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:underline whitespace-nowrap">
            <span>{{ $linkText }}</span>
            <x-icon name="arrow-forward" class="w-4 h-4" />
        </a>
    @endif
</div>
