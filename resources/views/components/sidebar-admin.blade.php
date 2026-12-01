@php
    $menunggu = \App\Models\Booking::where('status', \App\Models\Booking::STATUS_MENUNGGU)->count();

    $menu = [
        ['Ringkasan', 'admin.dashboard', 'admin.dashboard', 'M3 12 12 3l9 9M5 10v10h5v-6h4v6h5V10'],
        ['Data kota', 'kota.index', 'kota.*', 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
        [
            'Destinasi',
            'admin.destinasi.index',
            'admin.destinasi.*',
            'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0ZM12 7a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z',
        ],
        ['Penginapan', 'penginapan.index', 'penginapan.*', 'M3 20V8l9-5 9 5v12M9 20v-6h6v6'],
        ['Impor CSV', 'admin.impor.index', 'admin.impor.*', 'M12 3v12m0 0-4-4m4 4 4-4M4 17v3h16v-3'],
        [
            'Pengajuan booking',
            'admin.booking.index',
            'admin.booking.*',
            'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z',
        ],
    ];
@endphp

<aside
    class="border-b border-gray-200 bg-white lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:w-64 lg:shrink-0 lg:overflow-y-auto lg:border-b-0 lg:border-r">
    <p class="hidden px-6 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-gray-400 lg:block">
        Area kerja admin
    </p>

    <nav class="flex gap-1 overflow-x-auto px-3 py-3 lg:flex-col lg:px-4 lg:py-0" aria-label="Menu admin">
        @foreach ($menu as [$label, $rute, $pola, $ikon])
            @php
                $ada = Route::has($rute);
                $aktif = $ada && request()->routeIs($pola);
            @endphp

            @if ($ada)
                <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                    @class([
                        'flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm transition',
                        'bg-hijau-muda font-semibold text-hijau' => $aktif,
                        'font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !$aktif,
                    ])>
                    <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $ikon }}" />
                    </svg>
                    <span class="whitespace-nowrap">{{ $label }}</span>

                    @if ($rute === 'admin.booking.index' && $menunggu > 0)
                        <span
                            class="ml-auto rounded-full bg-terakota px-2 py-0.5 text-[11px] font-bold text-white">{{ $menunggu }}</span>
                    @endif
                </a>
            @else
                {{-- Rute belum dibuat: tampil nonaktif --}}
                <span
                    class="flex shrink-0 cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-300"
                    title="Belum tersedia">
                    <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $ikon }}" />
                    </svg>
                    <span class="whitespace-nowrap">{{ $label }}</span>
                </span>
            @endif
        @endforeach
    </nav>
</aside>
