<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Admin | TripPlan')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-krem font-sans text-gray-900 antialiased">

    {{-- Bilah atas --}}
    <header class="sticky top-0 z-30 border-b border-gray-200 bg-white">
        <div class="flex h-16 items-center justify-between px-5 lg:px-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="text-xl font-extrabold tracking-tight text-terakota">TripPlan</span>
                <span class="rounded-full bg-hijau-muda px-2.5 py-0.5 text-[11px] font-semibold text-hijau">Admin</span>
            </a>

            <div class="flex items-center gap-5 text-sm">
                <a href="{{ route('home') }}" class="hidden font-medium text-gray-600 hover:text-terakota sm:inline">
                    Lihat situs
                </a>

                <span class="hidden items-center gap-2 sm:flex">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-terakota text-sm font-bold text-white">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="font-semibold text-gray-800">{{ auth()->user()->name }}</span>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="lg:flex">
        @include('components.sidebar-admin')

        <main class="min-w-0 flex-1 px-5 py-8 lg:px-10">
            @yield('konten')
        </main>
    </div>

    @stack('scripts')
</body>

</html>
