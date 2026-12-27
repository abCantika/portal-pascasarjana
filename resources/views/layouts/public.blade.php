@php
    $routeName = request()->route()?->getName();
    $active = match (true) {
        $routeName === 'home' => 'beranda',
        $routeName === 'profil' => 'profil',
        $routeName === 'fasilitas' => 'fasilitas',
        str_starts_with((string) $routeName, 'program.') => 'program',
        str_starts_with((string) $routeName, 'seminar.') => 'seminar',
        str_starts_with((string) $routeName, 'berita.') => 'berita',
        default => '',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal resmi Sekolah Pascasarjana Universitas Republik Indonesia: informasi program S2/S3, jadwal seminar akademik, fasilitas, dan berita.">
    <title>
        @hasSection('title')
            @yield('title') |
        @endif
        Sekolah Pascasarjana Universitas Republik Indonesia
    </title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
<div class="min-h-screen flex flex-col">
    <x-navbar :active="$active" />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />
</div>
@stack('scripts')
</body>
</html>
