@props(['variant' => 'primary'])
@php
    $variants = [
        'primary' => 'bg-primary-container text-on-primary-container',
        'gold' => 'bg-secondary-container text-on-secondary-container',
        'accent' => 'bg-accent-gold text-on-accent-gold',
        'success' => 'bg-success-container text-on-success-container',
        'error' => 'bg-error-container text-on-error-container',
        'neutral' => 'bg-surface-container text-on-surface-variant',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex w-fit px-2.5 py-0.5 rounded-sm font-label text-label-sm ' . ($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</span>
