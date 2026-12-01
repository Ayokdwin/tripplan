@props(['aktif' => 'ringkasan'])

@php
    // Perjalanan terakhir yang sudah punya itinerary, untuk menu "Rencana harian".
    $terakhir = auth()->user()->perjalanan()->has('itinerary')->latest()->first();

    $menu = [
        'ringkasan' => [
            'Ringkasan',
            route('perjalanan.dashboard'),
            '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        ],
        'jelajahi' => [
            'Jelajahi',
            route('destinasi.index'),
            '<circle cx="12" cy="12" r="10"/><path d="m16.2 7.8-2.1 6.3-6.3 2.1 2.1-6.3 6.3-2.1Z"/>',
        ],
        'perjalanan' => [
            'Perjalanan saya',
            route('perjalanan.index'),
            '<rect x="6" y="7" width="12" height="14" rx="2"/><path d="M9 7V4h6v3"/>',
        ],
        'rencana' => [
            'Rencana harian',
            $terakhir ? route('perjalanan.rencana', $terakhir) : route('perjalanan.index'),
            '<path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h2M10 18h10"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="8" cy="18" r="2"/>',
        ],
        'booking' => [
            'Penginapan & booking',
            Route::has('booking.index') ? route('booking.index') : route('perjalanan.index'),
            '<path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M2 18h20"/>',
        ],
        'profil' => [
            'Profil',
            Route::has('profil.edit') ? route('profil.edit') : '#',
            '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        ],
    ];
@endphp

<aside class="hidden lg:block">
    <div class="flex h-full flex-col">
        <p class="px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-gray-500">Ruang perjalananmu</p>

        <nav class="mt-3 space-y-1" aria-label="Menu pengguna">
            @foreach ($menu as $kunci => [$label, $href, $ikon])
                <a href="{{ $href }}" @class([
                    'flex h-12 items-center gap-3 rounded-xl px-3 text-sm transition',
                    'bg-orange-50 font-semibold text-terakota' => $aktif === $kunci,
                    'text-gray-600 hover:bg-gray-100' => $aktif !== $kunci,
                ])
                    @if ($aktif === $kunci) aria-current="page" @endif>
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">{!! $ikon !!}</svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="mt-8 rounded-2xl bg-hijau-muda p-5 text-hijau">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9Z" />
                <path d="M19 3v4M17 5h4" />
            </svg>
            <p class="mt-3 text-sm font-semibold">Mulai perjalananmu.</p>
            <p class="mt-1 text-xs">Pilih kota, atur preferensi, lalu simpan rencana perjalananmu.</p>
        </div>
    </div>
</aside>
