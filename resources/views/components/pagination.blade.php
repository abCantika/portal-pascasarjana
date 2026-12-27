@props(['paginator'])
@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $start = max(1, $current - 2);
    $end = min($last, $current + 2);
    $pages = range($start, $end);
@endphp
@if ($last > 1)
    <nav class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-outline-variant" aria-label="Paginasi">
        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Halaman {{ $current }} dari {{ $last }}</span>
        <div class="flex flex-wrap items-center gap-2">
            @if ($current > 1)
                <a href="{{ $paginator->url($current - 1) }}" rel="prev" class="px-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-label text-label-md">Sebelumnya</a>
            @else
                <span class="px-3 py-2 rounded border border-outline-variant bg-surface-container-low text-on-surface-variant font-label text-label-md opacity-60">Sebelumnya</span>
            @endif

            @foreach ($pages as $page)
                @if ($page === $current)
                    <span aria-current="page" class="w-9 h-9 inline-flex items-center justify-center rounded bg-primary text-on-primary font-label text-label-md tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="w-9 h-9 inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-label text-label-md tabular-nums">{{ $page }}</a>
                @endif
            @endforeach

            @if ($current < $last)
                <a href="{{ $paginator->url($current + 1) }}" rel="next" class="px-3 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-label text-label-md">Berikutnya</a>
            @else
                <span class="px-3 py-2 rounded border border-outline-variant bg-surface-container-low text-on-surface-variant font-label text-label-md opacity-60">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
