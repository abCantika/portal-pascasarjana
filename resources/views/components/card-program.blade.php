@props(['program'])
<a href="{{ route('program.show', $program['slug']) }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 hover:border-primary transition-colors duration-150 h-full">
    <div class="flex flex-col gap-3">
        <header class="flex items-center justify-between gap-2">
            <x-badge :variant="$program['jenjang'] === 'S3' ? 'primary' : 'gold'">
                {{ strtoupper($program['jenjang']) === 'S3' ? 'DOKTOR (S3)' : 'MAGISTER (S2)' }} • {{ $program['akreditasi'] }}
            </x-badge>
            <x-icon name="arrow-forward" class="w-5 h-5 text-primary shrink-0" />
        </header>
        <h2 class="font-title text-title-lg text-on-surface">{{ $program['nama'] }}</h2>
        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $program['deskripsi'] }}</p>
    </div>
    <div class="pt-3 border-t border-outline-variant flex items-center justify-between font-mono text-mono-md text-on-surface-variant">
        <span>Gelar: {{ $program['gelar'] }}</span>
        <span>{{ $program['sks'] }} SKS • {{ $program['semester'] }} Smt</span>
    </div>
</a>
