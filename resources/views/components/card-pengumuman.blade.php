@props(['item'])
<a href="{{ route('berita.show', $item['slug']) }}" class="p-5 flex-1 flex flex-col justify-center gap-1.5 hover:bg-surface-container-low transition-colors duration-150">
    <div class="flex items-center justify-between gap-2">
        <x-badge :variant="($item['kategori'] ?? '') === 'Penting' ? 'gold' : 'primary'">{{ strtoupper($item['kategori']) }}</x-badge>
        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $item['tanggal_label'] }}</span>
    </div>
    <h3 class="font-title text-title-md text-on-surface">{{ $item['judul'] }}</h3>
    <p class="font-body text-body-sm text-on-surface-variant">{{ $item['ringkasan'] }}</p>
</a>
