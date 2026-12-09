@php
    $routeRingkasan = Route::has('dashboard') ? 'dashboard' : 'perjalanan.dashboard';
    $menu = array_values(array_filter([
        ['label' => 'Beranda', 'route' => 'home', 'aktif' => request()->routeIs('home')],
        auth()->check()
            ? ['label' => 'Ringkasan', 'route' => $routeRingkasan, 'aktif' => request()->routeIs('dashboard', 'perjalanan.dashboard')]
            : null,
        ['label' => 'Jelajahi', 'route' => 'destinasi.index', 'aktif' => request()->routeIs('destinasi.*')],
        auth()->check()
            ? ['label' => 'Perjalanan saya', 'route' => 'perjalanan.index', 'aktif' => request()->routeIs('perjalanan.*') && !request()->routeIs('perjalanan.dashboard')]
            : null,
    ]));

    $inisial = auth()->check()
        ? \Illuminate\Support\Str::of(auth()->user()->name)
            ->explode(' ')
            ->filter()
            ->map(fn($kata) => mb_substr($kata, 0, 1))
            ->take(2)
            ->implode('')
        : '';
@endphp

<header class="sticky top-0 z-40 border-b border-gray-200 bg-white">
    <nav class="mx-auto flex h-[75px] max-w-[1440px] items-center justify-between px-6 lg:px-10"
        aria-label="Navigasi utama">

        {{-- Kiri: logo + menu --}}
        <div class="flex items-center gap-8 lg:gap-12">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-terakota text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 2 11 13" />
                        <path d="M22 2 15 22l-4-9-9-4 20-7Z" />
                    </svg>
                </span>
                <span class="text-xl font-extrabold tracking-tight text-gray-900">TRIPPLAN</span>
            </a>

            <ul class="hidden items-center gap-8 md:flex">
                @foreach ($menu as $item)
                    @php $aktif = $item['aktif']; @endphp
                    <li>
                        <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                            @class([
                                'relative block py-[26px] text-sm font-medium transition-colors',
                                'text-terakota after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-terakota' => $aktif,
                                'text-gray-500 hover:text-gray-900' => !$aktif,
                            ]) @if ($aktif) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Kanan --}}
        <div class="flex items-center gap-3">
            @auth
                {{-- Notifikasi --}}
                <button type="button" class="rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900"
                    aria-label="Notifikasi">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                    </svg>
                </button>

                <span class="hidden h-7 w-px bg-gray-200 sm:block"></span>

                {{-- Dropdown akun --}}
                <div class="relative" id="menu-akun">
                    <button type="button" id="tombol-akun"
                        class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 hover:bg-gray-100" aria-haspopup="true"
                        aria-expanded="false">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-hijau-muda text-xs font-bold text-hijau">
                            {{ $inisial }}
                        </span>
                        <span class="hidden text-sm font-medium text-gray-800 sm:block">Akun</span>
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="panel-akun"
                        class="absolute right-0 mt-2 hidden w-56 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 shadow-lg"
                        role="menu">
                        <div class="border-b border-gray-100 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ Route::has('profil.edit') ? route('profil.edit') : '#' }}"
                            class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">
                            Profil
                        </a>

                        @if (!auth()->user()->isAdmin())
                            <a href="{{ Route::has('booking.index') ? route('booking.index') : '#' }}"
                                class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">
                                Pengajuan booking saya
                            </a>
                        @endif

                        @if (auth()->user()->isAdmin())
                            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
                                class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">
                                Area admin
                            </a>
                        @endif

                        <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2.5 text-left text-sm text-terakota hover:bg-gray-50"
                                role="menuitem">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                    class="rounded-lg px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                    class="rounded-lg bg-terakota px-4 py-2 text-sm font-semibold text-white hover:bg-terakota-tua">
                    Daftar
                </a>
            @endguest

            {{-- Tombol menu seluler --}}
            <button type="button" id="tombol-menu-mobile"
                class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 md:hidden" aria-label="Buka menu"
                aria-expanded="false">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Menu seluler --}}
    <div id="menu-mobile" class="hidden border-t border-gray-100 bg-white px-6 pb-4 md:hidden">
        <ul class="space-y-1 pt-3">
            @foreach ($menu as $item)
                <li>
                    <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                        @class([
                            'block rounded-lg px-3 py-2 text-sm font-medium',
                            'bg-orange-50 text-terakota' => $item['aktif'],
                            'text-gray-600 hover:bg-gray-50' => !$item['aktif'],
                        ])>
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <script>
        (function() {
            const tombolAkun = document.getElementById('tombol-akun');
            const panelAkun = document.getElementById('panel-akun');
            const tombolMobile = document.getElementById('tombol-menu-mobile');
            const menuMobile = document.getElementById('menu-mobile');

            if (tombolAkun && panelAkun) {
                tombolAkun.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const terbuka = panelAkun.classList.toggle('hidden') === false;
                    tombolAkun.setAttribute('aria-expanded', terbuka);
                });
                document.addEventListener('click', function(e) {
                    if (!panelAkun.contains(e.target)) {
                        panelAkun.classList.add('hidden');
                        tombolAkun.setAttribute('aria-expanded', 'false');
                    }
                });
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') panelAkun.classList.add('hidden');
                });
            }

            if (tombolMobile && menuMobile) {
                tombolMobile.addEventListener('click', function() {
                    const terbuka = menuMobile.classList.toggle('hidden') === false;
                    tombolMobile.setAttribute('aria-expanded', terbuka);
                });
            }
        })();
    </script>
</header>
