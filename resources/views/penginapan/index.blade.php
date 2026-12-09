@extends('layouts.app')

@section('judul', 'Cari penginapan - TripPlan')

@section('konten')
    @php
        $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
        $malam = (int) round($masuk->diffInDays($keluar, true));
        $query = [
            'tanggal_masuk' => $masuk->toDateString(),
            'tanggal_keluar' => $keluar->toDateString(),
            'tamu' => $tamu,
        ];
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Cari tempat menginap</h1>
            <p class="mt-2 text-sm text-gray-500">Pilih penginapan untuk perjalananmu.</p>
        </div>

        <a href="{{ Route::has('booking.index') ? route('booking.index') : '#' }}"
            class="inline-flex h-11 items-center rounded-xl border border-gray-200 bg-white px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Pengajuan booking saya
        </a>
    </div>

    @include('perjalanan._tab', ['aktif' => 'penginapan'])

    @if ($galat)
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ $galat }}
        </div>
    @endif
    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('penginapan', $perjalanan) }}"
        class="mt-6 grid gap-4 rounded-2xl border border-gray-200 bg-white p-4 md:grid-cols-2 xl:grid-cols-[1.4fr_1fr_1fr_0.8fr_auto] xl:items-end">

        <div>
            <label for="destinasi" class="mb-1.5 block text-xs font-semibold text-gray-800">Destinasi</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <input type="text" id="destinasi" value="{{ $perjalanan->kota->nama_kota }}" readonly
                    class="h-12 w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 text-sm text-gray-700">
            </div>
        </div>

        <div>
            <label for="tanggal_masuk" class="mb-1.5 block text-xs font-semibold text-gray-800">Tanggal masuk</label>
            <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ $masuk->toDateString() }}" required
                class="h-12 w-full rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
        </div>

        <div>
            <label for="tanggal_keluar" class="mb-1.5 block text-xs font-semibold text-gray-800">Tanggal keluar</label>
            <input type="date" id="tanggal_keluar" name="tanggal_keluar" value="{{ $keluar->toDateString() }}" required
                class="h-12 w-full rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
        </div>

        <div>
            <label for="tamu" class="mb-1.5 block text-xs font-semibold text-gray-800">Tamu</label>
            <select id="tamu" name="tamu"
                class="h-12 w-full rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                @for ($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}" @selected($tamu === $i)>{{ $i }} tamu</option>
                @endfor
            </select>
        </div>

        <button type="submit"
            class="flex h-12 items-center justify-center gap-2 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua md:col-span-2 xl:col-span-1">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            Cari penginapan
        </button>
    </form>

    {{-- Daftar --}}
    <div class="mt-8 flex items-end justify-between">
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Penginapan tersedia</h2>
        <p class="text-xs text-gray-500">{{ $daftar->count() }} pilihan penginapan &middot;
            {{ $perjalanan->kota->nama_kota }} &middot; {{ $malam }} malam</p>
    </div>

    @if ($daftar->isEmpty())
        <div class="mt-5 rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
            <p class="text-lg font-bold text-gray-900">Belum ada penginapan di {{ $perjalanan->kota->nama_kota }}</p>
            <p class="mt-2 text-sm text-gray-500">Data penginapan untuk kota ini belum tersedia.</p>
        </div>
    @else
        @if ($tempat->isNotEmpty())
            <p class="mt-2 text-xs text-gray-500">Diurutkan dari yang terdekat ke {{ $tempat->count() }} tempat kunjunganmu.</p>
        @endif

        <div class="mt-4 space-y-4">
            @foreach ($daftar as $p)
                @php $harga = $p->tipeKamar->min('harga_per_malam'); @endphp
                <article class="flex flex-wrap items-center gap-5 rounded-2xl border border-gray-200 bg-white p-3">
                    <img src="{{ asset($p->foto ?? 'images/placeholder.jpg') }}" alt="{{ $p->nama }}"
                        class="h-[90px] w-[150px] shrink-0 rounded-xl object-cover">

                    <div class="min-w-[220px] flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-bold tracking-tight text-gray-900">{{ $p->nama }}</h3>
                            @if ($loop->first && $p->jarak_rata !== null)
                                <span
                                    class="rounded-full bg-hijau-muda px-2.5 py-0.5 text-[11px] font-semibold text-hijau">Terdekat</span>
                            @endif
                        </div>
                        <p class="mt-1 flex items-center gap-1.5 text-xs text-gray-500">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            {{ $p->alamat }}
                            @if ($p->jarak_rata !== null)
                                &middot; ± {{ number_format($p->jarak_rata, 1, ',', '.') }} km dari tempat kunjungan
                            @endif
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-xs text-gray-500">Harga per malam</p>
                        <p class="text-sm font-bold text-gray-900">
                            {{ $harga !== null ? 'Mulai ' . $rupiah($harga) : 'Belum ada tipe kamar' }}
                        </p>
                    </div>

                    <a href="{{ route('penginapan.detail', ['perjalanan' => $perjalanan, 'penginapan' => $p] + $query) }}"
                        @class([
                            'flex h-11 items-center gap-2 rounded-xl px-5 text-sm font-semibold',
                            'bg-terakota text-white hover:bg-terakota-tua' => $loop->first,
                            'border border-gray-200 bg-white text-gray-800 hover:bg-gray-50' => !$loop->first,
                        ])>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7M8 7h9v9" />
                        </svg>
                        Lihat detail
                    </a>
                </article>
            @endforeach
        </div>
    @endif
@endsection
