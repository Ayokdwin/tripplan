@extends('layouts.app')

@section('judul', 'Beranda - TripPlan')

@section('konten')

    {{-- ===== Hero + formulir pencarian ===== --}}
    <section class="grid overflow-hidden rounded-3xl bg-hijau-muda lg:grid-cols-[1fr_484px]">
        <div class="p-8 lg:p-[30px] lg:pl-[30px]">
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-hijau">
                Sedikit rencana. Banyak cerita.
            </p>
            <h1 class="mt-5 text-5xl font-extrabold tracking-tight text-gray-900">
                Mau liburan ke <span class="text-terakota">mana?</span>
            </h1>
            <p class="mt-4 text-gray-500">Temukan destinasi dan susun perjalanan dalam satu tempat.</p>

            <form method="GET" action="{{ route('perjalanan.preferensi') }}"
                class="mt-8 grid gap-4 rounded-2xl bg-white p-3 sm:grid-cols-2 xl:grid-cols-[1.2fr_1fr_0.8fr_auto] xl:items-end">

                {{-- Kota tujuan --}}
                <div>
                    <label for="kota" class="mb-1.5 block text-xs font-semibold text-gray-700">Kota tujuan</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <select id="kota" name="kota" required
                            class="h-12 w-full appearance-none rounded-xl border border-gray-200 bg-white pl-10 pr-9 text-sm text-gray-800 focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                            @foreach ($kota->where('jumlah_destinasi', '>', 0) as $k)
                                <option value="{{ $k->id }}" @selected(old('kota') == $k->id)>{{ $k->nama_kota }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>

                {{-- Tanggal mulai --}}
                <div>
                    <label for="tanggal_mulai" class="mb-1.5 block text-xs font-semibold text-gray-700">Tanggal
                        mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" required min="{{ now()->toDateString() }}"
                        value="{{ old('tanggal_mulai') }}"
                        class="h-12 w-full rounded-xl border border-gray-200 bg-white px-3 text-sm text-gray-800 focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                </div>

                {{-- Durasi --}}
                <div>
                    <label for="durasi" class="mb-1.5 block text-xs font-semibold text-gray-700">Durasi (1–7 hari)</label>
                    <div class="relative">
                        <select id="durasi" name="durasi" required
                            class="h-12 w-full appearance-none rounded-xl border border-gray-200 bg-white pl-3 pr-9 text-sm text-gray-800 focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                            @for ($i = 1; $i <= 7; $i++)
                                <option value="{{ $i }}" @selected(old('durasi', 3) == $i)>{{ $i }} hari
                                </option>
                            @endfor
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>

                <button type="submit"
                    class="flex h-12 items-center justify-center gap-2 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua sm:col-span-2 xl:col-span-1">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    Mulai rencanakan
                </button>
            </form>

            @if ($errors->any())
                <p class="mt-3 text-sm text-red-700">{{ $errors->first() }}</p>
            @endif
        </div>

        <div class="hidden lg:block">
            <img src="{{ asset('images/hero-nusa-penida.jpg') }}" alt="Pantai Nusa Penida"
                class="h-full w-full object-cover">
        </div>
    </section>

    {{-- ===== Kota untuk perjalananmu ===== --}}
    <section class="mt-10">
        <div class="flex items-end justify-between">
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Kota untuk perjalananmu</h2>
            @if ($kota->count() > 4)
                <a href="{{ route('kota.index') }}"
                    class="text-sm font-semibold text-terakota hover:underline">Jelajahi semua kota &rarr;</a>
            @endif
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($kota as $k)
                @php $tersedia = $k->jumlah_destinasi > 0; @endphp
                <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                    <img src="{{ asset($k->gambar ?? 'images/placeholder.jpg') }}" alt="{{ $k->nama_kota }}"
                        class="h-[135px] w-full object-cover">
                    <div class="p-4">
                        <h3 class="text-base font-bold text-gray-900">{{ $k->nama_kota }}</h3>
                        <p class="mt-1 text-xs text-gray-500">
                            {{ $tersedia ? 'Tersedia • ' . $k->nama_kota : 'Belum tersedia' }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ===== Cara merencanakan perjalanan ===== --}}
    <section class="mt-10">
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Cara merencanakan perjalanan</h2>

        @php
            $langkah = [
                [
                    'no' => '01',
                    'judul' => 'Pilih kota tujuan',
                    'isi' => 'Pilih dari kota yang tersedia.',
                    'ikon' => '<circle cx="12" cy="12" r="10"/><path d="m16.2 7.8-2.1 6.3-6.3 2.1 2.1-6.3 6.3-2.1Z"/>',
                ],
                [
                    'no' => '02',
                    'judul' => 'Atur preferensi',
                    'isi' => 'Tentukan minat dan anggaranmu.',
                    'ikon' =>
                        '<path d="M4 6h10"/><path d="M18 6h2"/><circle cx="16" cy="6" r="2"/><path d="M4 18h2"/><path d="M10 18h10"/><circle cx="8" cy="18" r="2"/><path d="M4 12h4"/><path d="M12 12h8"/><circle cx="10" cy="12" r="2"/>',
                ],
                [
                    'no' => '03',
                    'judul' => 'Nikmati perjalanan',
                    'isi' => 'Simpan rencana, jelajahi lebih banyak.',
                    'ikon' =>
                        '<rect x="6" y="7" width="12" height="14" rx="2"/><path d="M9 7V4h6v3"/><path d="M10 11v6M14 11v6"/>',
                ],
            ];
        @endphp

        <div class="mt-5 grid gap-5 md:grid-cols-3">
            @foreach ($langkah as $l)
                <div class="flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-terakota">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $l['ikon'] !!}</svg>
                    </span>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">{{ $l['judul'] }}</p>
                        <p class="text-xs text-gray-500">{{ $l['isi'] }}</p>
                    </div>
                    <span class="text-xs text-gray-400">{{ $l['no'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

@endsection
