@extends('layouts.auth')

@section('judul', 'Masuk | TripPlan')
@section('judul-panel', 'Perjalanan baru dimulai di sini.')
@section('subjudul-panel', 'Rencanakan mudah. Jelajahi lebih jauh.')

@section('formulir')
    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Selamat datang kembali</h1>
    <p class="mt-2 text-sm text-gray-500">Masuk untuk melanjutkan rencana perjalananmu.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-8" novalidate>
        @csrf

        {{-- Email --}}
        <label for="email" class="mb-1.5 block text-xs font-semibold text-gray-800">Email</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="m22 7-10 6L2 7" />
            </svg>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@contoh.id"
                autocomplete="email" required autofocus @class([
                    'h-12 w-full rounded-xl border bg-white pl-11 pr-4 text-sm focus:outline-none focus:ring-2',
                    'border-red-600 focus:ring-red-600/20' => $errors->any(),
                    'border-gray-200 focus:border-terakota focus:ring-terakota/20' => !$errors->any(),
                ])>
        </div>

        {{-- Kata sandi --}}
        <label for="password" class="mb-1.5 mt-5 block text-xs font-semibold text-gray-800">Kata sandi</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi"
                autocomplete="current-password" required @class([
                    'h-12 w-full rounded-xl border bg-white pl-11 pr-12 text-sm focus:outline-none focus:ring-2',
                    'border-red-600 focus:ring-red-600/20' => $errors->any(),
                    'border-gray-200 focus:border-terakota focus:ring-terakota/20' => !$errors->any(),
                ])>
            <button type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi"
                class="absolute right-3 top-1/2 -translate-y-1/2 rounded p-1 text-gray-500 hover:text-gray-900">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </button>
        </div>

        {{-- Pesan galat umum (R1.4: tidak menyebut isian mana yang salah) --}}
        @if ($errors->any())
            <div class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                {{ $errors->first() }}
            </div>
        @endif
        <label class="mt-4 flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember"
                class="h-4 w-4 rounded border-gray-300 text-terakota focus:ring-terakota">
            Ingat saya
        </label>

        <button type="submit"
            class="mt-5 h-12 w-full rounded-xl bg-terakota text-sm font-semibold text-white hover:bg-terakota-tua">
            Masuk
        </button>

        <p class="mt-5 text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-terakota hover:underline">Daftar</a>
        </p>
    </form>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function(tombol) {
            tombol.addEventListener('click', function() {
                const input = document.getElementById(tombol.dataset.togglePassword);
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
@endsection
