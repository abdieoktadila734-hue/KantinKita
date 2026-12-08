@props([
    'title' => 'Dashboard',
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
<body
    x-data="{
        mobileOpen: false,
        collapsed: localStorage.getItem('kantinkita_sidebar_collapsed') === '1'
    }"
    class="min-h-full bg-canvas text-ink-body"
>
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-brand focus:text-on-brand focus:font-semibold">
        Lewati ke konten utama
    </a>

    <x-toast />

    <div class="min-h-screen flex">
        @include('partials.sidebar-dashboard')

        <div class="flex-1 min-w-0 flex flex-col">
            @include('partials.topbar-dashboard')

            <main id="main-content" class="flex-1 px-4 sm:px-6 lg:px-8 py-6 sm:py-8 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-modal-konfirmasi />
    @stack('scripts')
</body>
</html>

