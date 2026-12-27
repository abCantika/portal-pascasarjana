<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Administrator — Portal SPs URI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-body antialiased" x-data="{ showPassword: false }">
    <div class="min-h-screen flex flex-col justify-between p-4 md:p-8">
        <div class="max-w-md w-full mx-auto my-auto flex flex-col gap-6">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-14 h-14 rounded-md bg-primary text-accent-gold flex items-center justify-center border border-accent-gold">
                    <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-md text-primary">Panel Administrasi Portal</h1>
                    <p class="font-body text-body-md text-on-surface-variant">Sekolah Pascasarjana Universitas Republik Indonesia</p>
                </div>
            </div>

            <main class="bg-surface-container-lowest border border-outline-variant rounded-md p-6 md:p-8 flex flex-col gap-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-title-lg text-on-surface">Masuk Administrator</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">Gunakan akun staf akademik resmi untuk mengelola portal.</p>
                </div>

                @if (session('status'))
                    <div class="rounded border border-success bg-success-container text-on-success-container px-4 py-3 font-body text-body-sm" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded border border-error bg-error-container text-on-error-container px-4 py-3 font-body text-body-sm" role="alert">
                        <ul class="list-disc pl-5 flex flex-col gap-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
                    @csrf

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Email Institusi</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">mail</span>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@uri.ac.id" class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Kata Sandi</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">lock</span>
                            <input x-bind:type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-10 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                            <button type="button" x-on:click="showPassword = ! showPassword" aria-label="Tampilkan kata sandi" class="absolute right-3 text-on-surface-variant hover:text-on-surface">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </label>

                    <button type="submit" class="w-full inline-flex items-center justify-center px-5 py-3 rounded bg-primary text-on-primary hover:bg-primary-hover transition-colors duration-150">
                        <span class="font-label text-label-lg">Masuk ke Dashboard</span>
                    </button>
                </form>

                <div class="pt-4 border-t border-outline-variant text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Beranda Portal</span>
                    </a>
                </div>
            </main>
        </div>

        <footer class="text-center py-4 font-body text-body-sm text-on-surface-variant">
            © {{ date('Y') }} Sekolah Pascasarjana Universitas Republik Indonesia
        </footer>
    </div>
</body>
</html>
