@props([
    'title' => 'Portal Siswa',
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

    <x-toast />

    @include('partials.navbar-murid')

    <main id="main-content" class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        {{ $slot }}
    </main>

    <footer class="nav-dark border-t mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm text-ink-muted">
            <p>© {{ date('Y') }} <span class="font-semibold text-ink">KantinKita</span> — Sistem Manajemen Kantin Sekolah Digital.</p>
            <p>Jam layanan mengikuti operasional masing-masing kantin (WIB).</p>
        </div>
    </footer>

</body>
</html>

