@extends('layouts.app')

@section('judul', 'Perjalanan saya | TripPlan')

@section('konten')
    @php
        $tab = [
            'semua' => 'Semua',
            'tersimpan' => 'Tersimpan',
            'draft' => 'Draft',
        ];
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Perjalanan saya</h1>
            <p class="mt-2 text-sm text-gray-500">Kelola semua perjalanan Draft dan Tersimpan di satu tempat.</p>
        </div>

        <a href="{{ route('perjalanan.preferensi') }}"
            class="inline-flex h-12 items-center gap-2 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                aria-hidden="true">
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

    {{-- Tab filter --}}
    <div class="mt-6 flex flex-wrap gap-2 border-b border-gray-200 pb-4">
        @foreach ($tab as $kunci => $label)
            <a href="{{ $kunci === 'semua' ? route('perjalanan.index') : route('perjalanan.index', ['status' => $kunci]) }}"
                @class([
                    'inline-flex h-11 items-center gap-2 rounded-xl px-5 text-sm transition',
                    'bg-orange-50 font-semibold text-terakota' => $status === $kunci,
                    'text-gray-600 hover:bg-gray-100' => $status !== $kunci,
                ])>
                {{ $label }}
                <span
                    class="text-xs {{ $status === $kunci ? 'text-terakota' : 'text-gray-400' }}">{{ $hitung[$kunci] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Daftar --}}
    @if ($daftar->isEmpty())
        <div class="mt-8 rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-bold text-gray-900">
                {{ $status === 'semua' ? 'Belum ada perjalanan' : 'Tidak ada perjalanan berstatus ' . strtolower($tab[$status]) }}
            </p>
            <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                Mulai dari memilih kota tujuan dan mengatur preferensi Anda.
            </p>
            <a href="{{ route('perjalanan.preferensi') }}"
                class="mt-6 inline-flex h-11 items-center rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                Buat perjalanan
            </a>
        </div>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($daftar as $p)
                @include('perjalanan._kartu', ['p' => $p])
            @endforeach
        </div>
    @endif

    {{-- Ajakan --}}
    <div class="mt-8 flex flex-wrap items-center gap-5 rounded-2xl bg-hijau-muda p-6">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white text-hijau">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m16.2 7.8-2.1 6.3-6.3 2.1 2.1-6.3 6.3-2.1Z" />
            </svg>
        </span>
        <div class="min-w-[220px] flex-1">
            <p class="text-lg font-bold tracking-tight text-gray-900">Ke mana petualangan Anda berikutnya?</p>
            <p class="text-sm text-hijau">Temukan tempat favorit baru untuk perjalanan berikutnya.</p>
        </div>
        <a href="{{ route('destinasi.index') }}"
            class="inline-flex h-12 items-center gap-2 rounded-xl border border-gray-200 bg-white px-5 text-sm font-semibold text-gray-900 hover:bg-gray-50">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
            </svg>
            Jelajahi destinasi
        </a>
    </div>
@endsection
