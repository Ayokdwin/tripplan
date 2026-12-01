@extends('layouts.app')

@section('judul', 'Ringkasan | TripPlan')

@section('konten')
    <div class="grid gap-8 lg:grid-cols-[220px_1fr]">

        <x-sidebar-pengguna aktif="ringkasan" />

        <div class="min-w-0">
            {{-- Sapaan --}}
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $salam }},
                        {{ $namaDepan }}!</h1>
                    <p class="mt-2 text-sm text-gray-500">Lanjutkan rencanamu atau mulai perjalanan baru.</p>
                </div>
                <a href="{{ route('perjalanan.preferensi') }}"
                    class="inline-flex h-12 items-center gap-2 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Buat perjalanan
                </a>
            </div>

            @if (session('status'))
                <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
                    {{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                    {{ $errors->first() }}</div>
            @endif

            {{-- Perjalanan saya --}}
            <div class="mt-8 flex items-end justify-between">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Perjalanan saya</h2>
                <a href="{{ route('perjalanan.index') }}" class="text-xs font-semibold text-terakota hover:underline">
                    Lihat semua perjalanan &rarr;
                </a>
            </div>

            <div class="mt-5 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($terbaru as $p)
                    @include('perjalanan._kartu', ['p' => $p])
                @endforeach

                <a href="{{ route('perjalanan.preferensi') }}"
                    class="flex min-h-[260px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-orange-200 bg-orange-50/60 p-6 text-center transition hover:bg-orange-50">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-terakota">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                    </span>
                    <p class="mt-4 text-lg font-bold text-gray-900">Buat perjalanan</p>
                    <p class="mt-1 text-xs text-gray-500">Mulai dari kota tujuan</p>
                    <p class="mt-3 text-xs font-semibold text-terakota">Atur preferensi &rarr;</p>
                </a>
            </div>

            {{-- Rekomendasi --}}
            <div class="mt-10 flex items-end justify-between">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Rekomendasi untukmu</h2>
                <p class="text-xs text-gray-500">
                    {{ $kotaAcuan ? 'Sekitar ' . $kotaAcuan->nama_kota : 'Populer di Indonesia' }}</p>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($rekomendasi as $d)
                    <a href="{{ route('destinasi.show', $d) }}"
                        class="overflow-hidden rounded-2xl border border-gray-200 bg-white transition hover:shadow-md">
                        <img src="{{ asset($d->foto ?? 'images/placeholder.jpg') }}" alt="{{ $d->nama }}"
                            class="h-[130px] w-full object-cover">
                        <div class="p-4">
                            <h3 class="text-base font-bold text-gray-900">{{ $d->nama }}</h3>
                            <p class="mt-1 text-xs text-gray-500">{{ $d->kategori }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
