@props(['facility'])
<div class="p-4 rounded-md bg-surface-container-low border border-outline-variant flex items-start gap-3">
    <x-icon :name="$facility['ikon']" class="w-6 h-6 text-primary shrink-0" />
    <div class="flex flex-col gap-0.5">
        <h3 class="font-title text-title-md text-on-surface">{{ $facility['nama'] }}</h3>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $facility['deskripsi'] }}</p>
    </div>
</div>
