@props(['eyebrow' => '', 'title', 'description' => ''])
<section class="bg-surface-container-lowest border-b border-outline-variant py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-2">
        @if ($eyebrow)
            <span class="font-label text-label-md text-secondary">{{ $eyebrow }}</span>
        @endif
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary text-balance">{{ $title }}</h1>
        @if ($description)
            <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">{{ $description }}</p>
        @endif
    </div>
</section>
