<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administrasi') — Admin SPs URI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-surface text-on-surface font-body antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="hidden lg:flex lg:w-64 lg:shrink-0 bg-primary text-on-primary flex-col justify-between min-h-screen border-r border-primary-hover">
            <div class="flex flex-col">
                <div class="p-6 border-b border-primary-hover flex items-center gap-3">
                    <div class="w-9 h-9 rounded bg-accent-gold text-on-accent-gold flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg leading-none shrink-0" aria-hidden="true">school</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-on-primary leading-tight truncate">Admin SPs URI</span>
                        <span class="font-body text-body-sm text-primary-container truncate">Portal Pascasarjana</span>
                    </div>
                </div>
                <nav class="p-4 flex flex-col gap-1.5" aria-label="Menu Admin">
                    @php($nav = \App\Support\AdminResources::nav())
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg transition-colors duration-150 whitespace-nowrap',
                        'bg-primary-hover text-accent-gold border-l-4 border-accent-gold' => request()->routeIs('admin.dashboard'),
                        'text-on-primary hover:bg-primary-hover' => ! request()->routeIs('admin.dashboard'),
                    ])>
                        <span class="material-symbols-outlined text-title-lg leading-none shrink-0" aria-hidden="true">dashboard</span>
                        <span class="truncate">Dashboard</span>
                    </a>
                    @foreach ($nav as $key => $item)
                        @continue(auth()->user()->isEditor() && $key !== 'posts')
                        <a href="{{ route('admin.'.$key.'.index') }}" @class([
                            'flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg transition-colors duration-150 whitespace-nowrap',
                            'bg-primary-hover text-accent-gold border-l-4 border-accent-gold' => request()->routeIs('admin.'.$key.'.*'),
                            'text-on-primary hover:bg-primary-hover' => ! request()->routeIs('admin.'.$key.'.*'),
                        ])>
                            <span class="material-symbols-outlined text-title-lg leading-none shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-primary-container hover:bg-primary-hover font-label text-label-lg transition-colors duration-150 whitespace-nowrap">
                        <span class="material-symbols-outlined text-title-lg leading-none shrink-0" aria-hidden="true">public</span>
                        <span class="truncate">Lihat Portal Publik</span>
                    </a>
                </nav>
            </div>
            <div class="p-4 border-t border-primary-hover">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded text-on-primary hover:bg-primary-hover font-label text-label-md whitespace-nowrap">
                        <span class="material-symbols-outlined text-title-lg leading-none shrink-0" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-surface-container-lowest border-b border-outline-variant px-4 md:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" x-on:click="sidebarOpen = ! sidebarOpen" aria-label="Buka menu admin" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant text-on-surface shrink-0">
                        <span class="material-symbols-outlined text-title-lg leading-none" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="font-headline text-headline-sm md:text-headline-md text-primary truncate">@yield('heading', 'Dashboard Administrasi')</h1>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="hidden sm:inline font-body text-body-sm text-on-surface-variant whitespace-nowrap">{{ auth()->user()->name }} ({{ config('portal.roles.'.auth()->user()->role) }})</span>
                    <div class="w-9 h-9 rounded-full bg-primary text-accent-gold flex items-center justify-center font-label text-label-md shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                </div>
            </header>
            <div x-show="sidebarOpen" x-cloak class="lg:hidden bg-primary text-on-primary px-4 py-4 border-b border-primary-hover">
                <nav class="flex flex-col gap-2" aria-label="Menu Admin Seluler">
                    <a href="{{ route('admin.dashboard') }}" class="font-label text-label-lg text-accent-gold py-1.5">Dashboard</a>
                    @foreach ($nav as $key => $item)
                        @continue(auth()->user()->isEditor() && $key !== 'posts')
                        <a href="{{ route('admin.'.$key.'.index') }}" class="font-label text-label-lg text-on-primary py-1.5">{{ $item['label'] }}</a>
                    @endforeach
                    <a href="{{ route('home') }}" class="font-label text-label-lg text-primary-container py-1.5">Lihat Portal Publik</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="font-label text-label-lg text-on-primary py-1.5 text-left">Keluar</button>
                    </form>
                </nav>
            </div>
            <main class="flex-1 p-4 md:p-8 flex flex-col gap-6">
                @if (session('status'))
                    <div class="rounded border border-success bg-success-container text-on-success-container px-4 py-3 font-body text-body-md" role="status">
                        {{ session('status') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>