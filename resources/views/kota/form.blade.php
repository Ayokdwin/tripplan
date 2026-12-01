@extends('layouts.admin')

@php $ubah = $kota->exists; @endphp

@section('judul', ($ubah ? 'Ubah kota' : 'Tambah kota') . ' | TripPlan')

@section('konten')
    <a href="{{ route('kota.index') }}" class="text-xs text-gray-500 hover:text-terakota">&larr; Data kota</a>

    <div class="mt-2">
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $ubah ? 'Ubah kota' : 'Tambah kota' }}</h1>
        <p class="mt-2 text-sm text-gray-500">
            {{ $ubah ? 'Perbarui informasi kota ' . $kota->nama_kota . '.' : 'Isi data kota tujuan baru.' }}
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            Periksa kembali isian Anda. {{ $errors->count() }} kolom perlu diperbaiki.
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
        action="{{ $ubah ? route('kota.update', $kota) : route('kota.store') }}"
        class="mt-6 max-w-6xl space-y-5 rounded-2xl bg-white p-6">
        @csrf
        @if ($ubah)
            @method('PUT')
        @endif

        @php
            $input = 'h-12 w-full rounded-xl border bg-white px-4 text-sm focus:outline-none focus:ring-2';
            $normal = 'border-gray-200 focus:border-terakota focus:ring-terakota/20';
            $galat = 'border-red-400 focus:border-red-500 focus:ring-red-200';
        @endphp

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="nama_kota" class="mb-1.5 block text-xs font-semibold text-gray-800">Nama kota</label>
                <input type="text" id="nama_kota" name="nama_kota" value="{{ old('nama_kota', $kota->nama_kota) }}"
                    required class="{{ $input }} {{ $errors->has('nama_kota') ? $galat : $normal }}">
                @error('nama_kota')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="provinsi" class="mb-1.5 block text-xs font-semibold text-gray-800">Provinsi</label>
                <input type="text" id="provinsi" name="provinsi" value="{{ old('provinsi', $kota->provinsi) }}" required
                    class="{{ $input }} {{ $errors->has('provinsi') ? $galat : $normal }}">
                @error('provinsi')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="latitude" class="mb-1.5 block text-xs font-semibold text-gray-800">Latitude</label>
                <input type="number" step="any" id="latitude" name="latitude"
                    value="{{ old('latitude', $kota->latitude) }}" required placeholder="-7.7956"
                    class="{{ $input }} {{ $errors->has('latitude') ? $galat : $normal }}">
                @error('latitude')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="longitude" class="mb-1.5 block text-xs font-semibold text-gray-800">Longitude</label>
                <input type="number" step="any" id="longitude" name="longitude"
                    value="{{ old('longitude', $kota->longitude) }}" required placeholder="110.3695"
                    class="{{ $input }} {{ $errors->has('longitude') ? $galat : $normal }}">
                @error('longitude')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="gambar" class="mb-1.5 block text-xs font-semibold text-gray-800">Gambar kota <span
                    class="font-normal text-gray-500">(opsional, maks. 2 MB)</span></label>

            @if ($ubah && $kota->gambar)
                <img src="{{ asset($kota->gambar) }}" alt="Gambar {{ $kota->nama_kota }}"
                    class="mb-3 h-28 w-48 rounded-xl object-cover">
            @endif

            <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
                class="block w-full text-sm text-gray-600 file:mr-4 file:h-11 file:rounded-xl file:border-0 file:bg-hijau-muda file:px-5 file:text-sm file:font-semibold file:text-hijau hover:file:bg-hijau-muda/70">
            @error('gambar')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
            @if ($ubah)
                <p class="mt-1.5 text-xs text-gray-500">Kosongkan bila tidak ingin mengganti gambar.</p>
            @endif
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="h-12 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
                {{ $ubah ? 'Simpan perubahan' : 'Tambah kota' }}
            </button>
            <a href="{{ route('kota.index') }}"
                class="flex h-12 items-center rounded-xl border border-gray-200 px-6 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
