@extends('layouts.app')

@section('judul', 'Profil | TripPlan')

@section('konten')
    @php
        $input = 'h-12 w-full rounded-xl border bg-white px-4 text-sm focus:outline-none focus:ring-2';
        $normal = 'border-gray-200 focus:border-terakota focus:ring-terakota/20';
        $galat = 'border-red-400 focus:border-red-500 focus:ring-red-200';

        $ep = $errors->getBag('profil');
        $es = $errors->getBag('sandi');
    @endphp

    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Profil</h1>
        <p class="mt-2 text-sm text-gray-500">Kelola informasi pribadi dan keamanan akun Anda.</p>
    </div>

    {{-- Ringkasan akun --}}
    <div class="mt-6 flex items-center gap-4 rounded-2xl bg-white p-6">
        <span
            class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-terakota text-xl font-bold text-white">
            {{ strtoupper(mb_substr($pengguna->name, 0, 1)) }}
        </span>
        <div class="min-w-0">
            <p class="truncate text-lg font-bold text-gray-900">{{ $pengguna->name }}</p>
            <p class="truncate text-sm text-gray-500">{{ $pengguna->email }}</p>
            <p class="mt-1 text-xs text-gray-400">
                {{ $pengguna->isAdmin() ? 'Admin' : 'Pengguna' }}
                @if ($pengguna->created_at)
                    &middot; Bergabung sejak {{ $pengguna->created_at->translatedFormat('j F Y') }}
                @endif
            </p>
        </div>
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-2">
        {{-- Informasi pribadi --}}
        <section class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-bold tracking-tight text-gray-900">Informasi pribadi</h2>

            @if (session('status_profil'))
                <div class="mt-4 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
                    {{ session('status_profil') }}</div>
            @endif

            <form method="POST" action="{{ route('profil.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="mb-1.5 block text-xs font-semibold text-gray-800">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $pengguna->name) }}" required
                        autocomplete="name" class="{{ $input }} {{ $ep->has('name') ? $galat : $normal }}">
                    @if ($ep->has('name'))
                        <p class="mt-1.5 text-xs text-red-600">{{ $ep->first('name') }}</p>
                    @endif
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-semibold text-gray-800">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}"
                        required autocomplete="email"
                        class="{{ $input }} {{ $ep->has('email') ? $galat : $normal }}">
                    @if ($ep->has('email'))
                        <p class="mt-1.5 text-xs text-red-600">{{ $ep->first('email') }}</p>
                    @endif
                    <p class="mt-1.5 text-xs text-gray-500">Email dipakai untuk masuk ke TripPlan.</p>
                </div>

                <button type="submit"
                    class="h-12 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
                    Simpan perubahan
                </button>
            </form>
        </section>

        {{-- Keamanan akun --}}
        <section class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-bold tracking-tight text-gray-900">Keamanan akun</h2>

            @if (session('status_sandi'))
                <div class="mt-4 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
                    {{ session('status_sandi') }}</div>
            @endif

            <form method="POST" action="{{ route('profil.sandi') }}" class="mt-5 space-y-5" id="form-sandi">
                @csrf
                @method('PUT')

                <div>
                    <label for="sandi_lama" class="mb-1.5 block text-xs font-semibold text-gray-800">Kata sandi saat
                        ini</label>
                    <input type="password" id="sandi_lama" name="sandi_lama" required autocomplete="current-password"
                        class="{{ $input }} {{ $es->has('sandi_lama') ? $galat : $normal }}">
                    @if ($es->has('sandi_lama'))
                        <p class="mt-1.5 text-xs text-red-600">{{ $es->first('sandi_lama') }}</p>
                    @endif
                </div>

                <div>
                    <label for="sandi_baru" class="mb-1.5 block text-xs font-semibold text-gray-800">Kata sandi baru</label>
                    <input type="password" id="sandi_baru" name="sandi_baru" required minlength="8"
                        autocomplete="new-password"
                        class="{{ $input }} {{ $es->has('sandi_baru') ? $galat : $normal }}">
                    @if ($es->has('sandi_baru'))
                        <p class="mt-1.5 text-xs text-red-600">{{ $es->first('sandi_baru') }}</p>
                    @endif
                    <p class="mt-1.5 text-xs text-gray-500">Minimal 8 karakter.</p>
                </div>

                <div>
                    <label for="sandi_baru_confirmation" class="mb-1.5 block text-xs font-semibold text-gray-800">Konfirmasi
                        kata sandi baru</label>
                    <input type="password" id="sandi_baru_confirmation" name="sandi_baru_confirmation" required
                        autocomplete="new-password" class="{{ $input }} {{ $normal }}">
                </div>

                <label class="flex items-center gap-2 text-xs text-gray-600">
                    <input type="checkbox" id="tampil-sandi" class="h-4 w-4 rounded border-gray-300 accent-[#3D6B56]">
                    Tampilkan kata sandi
                </label>

                <button type="submit"
                    class="h-12 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
                    Ubah kata sandi
                </button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('tampil-sandi').addEventListener('change', function(e) {
            document.querySelectorAll('#form-sandi input[type="password"], #form-sandi input[data-sandi]').forEach(
                function(el) {
                    el.type = e.target.checked ? 'text' : 'password';
                });
        });
    </script>
@endpush
