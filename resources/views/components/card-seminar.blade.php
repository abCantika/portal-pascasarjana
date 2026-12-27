@props(['seminar'])
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 h-full">
    <div class="flex flex-col gap-3">
        <header class="flex flex-wrap items-center justify-between gap-2">
            <x-badge :variant="$seminar['jenjang'] === 'S3' ? 'primary' : 'gold'">
                {{ strtoupper($seminar['jenjang']) }} • {{ strtoupper($seminar['jenis']) }}
            </x-badge>
            <x-badge :variant="($seminar['status'] ?? '') === 'selesai' ? 'neutral' : 'success'">
                {{ ($seminar['status'] ?? '') === 'selesai' ? 'Selesai' : 'Terjadwal' }}
            </x-badge>
        </header>
        <h3 class="font-title text-title-lg text-on-surface text-balance">
            <a href="{{ route('seminar.show', $seminar['slug']) }}" class="hover:text-primary hover:underline">{{ $seminar['judul'] }}</a>
        </h3>
        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $seminar['waktu_label'] }}</p>
        <p class="font-body text-body-md text-on-surface-variant">
            {{ $seminar['pemateri'] }} • {{ $seminar['lokasi'] }}
        </p>
    </div>
    <footer class="pt-4 border-t border-outline-variant flex items-center justify-between gap-3">
        <a href="{{ route('seminar.show', $seminar['slug']) }}" class="font-label text-label-lg text-primary hover:underline">Lihat Detail</a>
        <a href="{{ route('seminar.show', $seminar['slug']) }}" class="inline-flex items-center gap-1 px-4 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors duration-150">
            <span>Agenda</span>
            <x-icon name="arrow-forward" class="w-4 h-4" />
        </a>
    </footer>
</article>
