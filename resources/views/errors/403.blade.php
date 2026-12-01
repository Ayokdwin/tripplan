@extends('layouts.app')

@section('judul', 'Akses ditolak | TripPlan')

@section('konten')
    <div class="mx-auto max-w-md py-20 text-center">
        <p class="text-6xl font-extrabold tracking-tight text-terakota">403</p>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-gray-900">Akses ditolak</h1>
        <p class="mt-2 text-sm text-gray-500">
            Anda tidak memiliki izin untuk membuka halaman ini.
        </p>
        <a href="{{ auth()->check() ? route('perjalanan.dashboard') : route('home') }}"
            class="mt-6 inline-flex h-11 items-center rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
            Kembali
        </a>
    </div>
@endsection
