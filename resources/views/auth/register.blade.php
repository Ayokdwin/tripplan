@extends('layouts.auth')

@section('judul', 'Daftar - TripPlan')
@section('judul-panel', 'Buka ruang untuk kenangan baru.')
@section('subjudul-panel', 'Semua rencana liburanmu di satu tempat.')

@section('formulir')
    @php
        $kelas = fn(string $field) => $errors->has($field)
            ? 'border-red-600 focus:ring-red-600/20'
            : 'border-gray-200 focus:border-terakota focus:ring-terakota/20';
    @endphp

    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Buat akun TripPlan</h1>
    <p class="mt-2 text-sm text-gray-500">Susun rencana liburanmu dari sini.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-7" novalidate>
        @csrf

        {{-- Nama lengkap --}}
        <label for="name" class="mb-1.5 block text-xs font-semibold text-gray-800">Nama lengkap</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21a8 8 0 0 1 16 0" />
            </svg>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap"
                autocomplete="name" required autofocus
                class="h-12 w-full rounded-xl border bg-white pl-11 pr-4 text-sm focus:outline-none focus:ring-2 {{ $kelas('name') }}">
        </div>
        @error('name')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror

        {{-- Email --}}
        <label for="email" class="mb-1.5 mt-4 block text-xs font-semibold text-gray-800">Email</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="m22 7-10 6L2 7" />
            </svg>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@contoh.id"
                autocomplete="email" required
                class="h-12 w-full rounded-xl border bg-white pl-11 pr-4 text-sm focus:outline-none focus:ring-2 {{ $kelas('email') }}">
        </div>
        @error('email')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror

        {{-- Kata sandi --}}
        <label for="password" class="mb-1.5 mt-4 block text-xs font-semibold text-gray-800">Kata sandi</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                autocomplete="new-password" required minlength="8"
                class="h-12 w-full rounded-xl border bg-white pl-11 pr-4 text-sm focus:outline-none focus:ring-2 {{ $kelas('password') }}">
        </div>
        @error('password')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @else
            <p class="mt-1.5 text-xs text-gray-500">Minimal 8 karakter.</p>
        @enderror

        {{-- Konfirmasi kata sandi --}}
        <label for="password_confirmation" class="mb-1.5 mt-4 block text-xs font-semibold text-gray-800">
            Konfirmasi kata sandi
        </label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi"
                autocomplete="new-password" required
                class="h-12 w-full rounded-xl border bg-white pl-11 pr-4 text-sm focus:outline-none focus:ring-2 {{ $kelas('password_confirmation') }}">
        </div>
        @error('password_confirmation')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror

        <button type="submit"
            class="mt-6 h-12 w-full rounded-xl bg-terakota text-sm font-semibold text-white hover:bg-terakota-tua">
            Daftar
        </button>

        <p class="mt-5 text-center text-sm text-gray-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-terakota hover:underline">Masuk</a>
        </p>
    </form>
@endsection
