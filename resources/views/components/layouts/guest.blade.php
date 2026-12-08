@props([
    'title' => 'Masuk',
])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — KantinKita</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-canvas text-ink-body flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-brand focus:text-on-brand focus:font-semibold">
        Lewati ke konten utama
    </a>

    <div class="auth-stage flex-1 w-full flex flex-col">
        <div class="auth-blob auth-blob--one" aria-hidden="true"></div>
        <div class="auth-blob auth-blob--two" aria-hidden="true"></div>
        <div class="auth-blob auth-blob--three" aria-hidden="true"></div>

        <main id="main-content" class="relative z-10 flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
            {{ $slot }}
        </main>

        <footer class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">
            <p class="text-center text-xs text-ink-muted">
                KantinKita · Sistem Informasi Kantin Sekolah · Pembayaran tunai di kasir
            </p>
        </footer>
    </div>
</body>
</html>
