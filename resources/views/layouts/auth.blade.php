<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'TripPlan')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-gray-800 antialiased">
    <div class="grid min-h-screen lg:grid-cols-[620px_1fr]">

        {{-- Panel kiri: foto + teks --}}
        <aside class="relative hidden overflow-hidden bg-hijau lg:block">
            <img src="{{ asset('images/auth-bali.jpg') }}" alt="Pura Ulun Danu Beratan, Bali"
                class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-black/20"></div>

            <div class="relative flex h-full flex-col justify-between p-14">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-terakota">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 2 11 13" />
                            <path d="M22 2 15 22l-4-9-9-4 20-7Z" />
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-white">TRIPPLAN</span>
                </a>

                <div class="text-white">
                    <span
                        class="inline-block rounded-full bg-orange-50 px-3 py-1 text-[11px] font-semibold text-terakota">
                        Rencana sederhana. Cerita tak terbatas.
                    </span>
                    <h2 class="mt-4 text-5xl font-extrabold leading-tight tracking-tight">
                        @yield('judul-panel')
                    </h2>
                    <p class="mt-4 text-lg text-white/85">@yield('subjudul-panel')</p>

                    <p class="mt-14 flex items-center gap-2 text-sm text-white/90">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        Ulun Danu Beratan &middot; Bali, Indonesia
                    </p>
                </div>
            </div>
        </aside>

        {{-- Panel kanan: formulir --}}
        <main class="flex flex-col px-6 py-8 sm:px-12 lg:px-24">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-900">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5" />
                    <path d="m12 19-7-7 7-7" />
                </svg>
                Kembali ke beranda
            </a>

            <div class="flex flex-1 items-center">
                <div class="mx-auto w-full max-w-[520px] py-10">
                    @yield('formulir')
                </div>
            </div>

            <p class="text-xs text-gray-500">&copy; TRIPPLAN &middot; Semua rencana dalam satu tempat.</p>
        </main>
    </div>
</body>

</html>
