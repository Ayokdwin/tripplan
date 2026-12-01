@extends('layouts.app')

@section('judul', 'Jelajahi destinasi | TripPlan')

@section('konten')
    @php
        $bintang = function ($r) {
            $n = (int) round($r);
            return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
        };
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Jelajahi destinasi</h1>
            <p class="mt-2 text-sm text-gray-500">Temukan tempat sesuai minat Anda.</p>
        </div>
        <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-terakota">Beragam pilihan
            perjalanan</span>
    </div>

    {{-- ===== Filter ===== --}}
    <form method="GET" action="{{ route('destinasi.index') }}"
        class="mt-6 grid gap-4 rounded-2xl border border-gray-200 bg-white p-4 md:grid-cols-[1fr_220px_220px_auto] md:items-end">

        <div>
            <label for="q" class="mb-1.5 block text-xs font-semibold text-gray-800">Cari tempat</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" id="q" name="q" value="{{ $q }}"
                    placeholder="Kota, objek wisata, atau wilayah"
                    class="h-12 w-full rounded-xl border border-gray-200 bg-white pl-11 pr-4 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
            </div>
        </div>

        <div>
            <label for="kategori" class="mb-1.5 block text-xs font-semibold text-gray-800">Kategori</label>
            <select id="kategori" name="kategori"
                class="h-12 w-full rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                <option value="">Semua kategori</option>
                @foreach ($kategoriTersedia as $k)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="urut" class="mb-1.5 block text-xs font-semibold text-gray-800">Urutkan</label>
            <select id="urut" name="urut"
                class="h-12 w-full rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                <option value="rekomendasi" @selected($urut === 'rekomendasi')>Rekomendasi</option>
                <option value="harga" @selected($urut === 'harga')>Harga tiket terendah</option>
                <option value="nama" @selected($urut === 'nama')>Nama A–Z</option>
            </select>
        </div>

        <button type="submit"
            class="flex h-12 items-center justify-center gap-2 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h2M10 18h10" />
                <circle cx="16" cy="6" r="2" />
                <circle cx="10" cy="12" r="2" />
                <circle cx="8" cy="18" r="2" />
            </svg>
            Terapkan filter
        </button>
    </form>

    {{-- ===== Daftar ===== --}}
    <div class="mt-8 flex items-end justify-between">
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">
            {{ $adaFilter ? 'Hasil pencarian' : 'Populer di Indonesia' }}
        </h2>
        <p class="text-xs text-gray-500">{{ $destinasi->total() }} destinasi untuk inspirasi perjalanan Anda</p>
    </div>

    @if ($destinasi->isEmpty())
        <div class="mt-5 rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
            <p class="text-lg font-bold text-gray-900">Tidak ada destinasi yang cocok</p>
            <p class="mt-2 text-sm text-gray-500">Coba kata kunci lain atau longgarkan kategori.</p>
            <a href="{{ route('destinasi.index') }}"
                class="mt-5 inline-flex h-11 items-center rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                Hapus semua filter
            </a>
        </div>
    @else
        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($destinasi as $d)
                <a href="{{ route('destinasi.show', $d) }}"
                    class="group overflow-hidden rounded-2xl border border-gray-200 bg-white transition hover:shadow-md">
                    <img src="{{ asset($d->foto ?? 'images/placeholder.jpg') }}" alt="{{ $d->nama }}"
                        class="h-32 w-full object-cover transition group-hover:scale-[1.02]">
                    <div class="p-4">
                        <h3 class="text-base font-bold text-gray-900">{{ $d->nama }}</h3>
                        <p class="mt-1 text-xs tracking-wider text-terakota"
                            aria-label="Rating {{ number_format($d->rating, 1) }} dari 5">
                            {{ $bintang($d->rating) }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">{{ $d->kategori }} &bull; {{ $d->kota->nama_kota }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        @if ($destinasi->hasPages())
            <nav class="mt-8 flex items-center justify-between" aria-label="Halaman">
                @if ($destinasi->onFirstPage())
                    <span class="rounded-xl border border-gray-200 px-4 py-2 text-sm text-gray-400">&larr; Sebelumnya</span>
                @else
                    <a href="{{ $destinasi->previousPageUrl() }}"
                        class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">&larr;
                        Sebelumnya</a>
                @endif

                <span class="text-sm text-gray-500">Halaman {{ $destinasi->currentPage() }} dari
                    {{ $destinasi->lastPage() }}</span>

                @if ($destinasi->hasMorePages())
                    <a href="{{ $destinasi->nextPageUrl() }}"
                        class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Berikutnya
                        &rarr;</a>
                @else
                    <span class="rounded-xl border border-gray-200 px-4 py-2 text-sm text-gray-400">Berikutnya &rarr;</span>
                @endif
            </nav>
        @endif
    @endif
@endsection
