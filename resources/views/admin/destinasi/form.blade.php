@extends('layouts.admin')

@php
    $ubah = $destinasi->exists;
    $input = 'h-12 w-full rounded-xl border bg-white px-4 text-sm focus:outline-none focus:ring-2';
    $normal = 'border-gray-200 focus:border-terakota focus:ring-terakota/20';
    $galat = 'border-red-400 focus:border-red-500 focus:ring-red-200';
    $kelas = fn($f) => $input . ' ' . ($errors->has($f) ? $galat : $normal);
    $jamNilai = fn($f) => old($f, $destinasi->$f ? substr((string) $destinasi->$f, 0, 5) : '');
@endphp

@section('judul', ($ubah ? 'Ubah destinasi' : 'Tambah destinasi') . ' | TripPlan')

@section('konten')
    <a href="{{ route('admin.destinasi.index') }}" class="text-xs text-gray-500 hover:text-terakota">&larr; Destinasi</a>

    <div class="mt-2">
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $ubah ? 'Ubah destinasi' : 'Tambah destinasi' }}
        </h1>
        <p class="mt-2 text-sm text-gray-500">
            Semua kolom bertanda * wajib diisi agar destinasi dapat dipakai pada penyusunan itinerary.
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            Periksa kembali isian Anda. {{ $errors->count() }} kolom perlu diperbaiki.
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
        action="{{ $ubah ? route('admin.destinasi.update', $destinasi) : route('admin.destinasi.store') }}"
        class="mt-6 max-w-6xl space-y-5 rounded-2xl bg-white p-6">
        @csrf
        @if ($ubah)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="nama" class="mb-1.5 block text-xs font-semibold text-gray-800">Nama destinasi *</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $destinasi->nama) }}" required
                    class="{{ $kelas('nama') }}">
                @error('nama')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kota_id" class="mb-1.5 block text-xs font-semibold text-gray-800">Kota *</label>
                <select id="kota_id" name="kota_id" required class="{{ $kelas('kota_id') }}">
                    <option value="">Pilih kota</option>
                    @foreach ($daftarKota as $k)
                        <option value="{{ $k->id }}" @selected((int) old('kota_id', $destinasi->kota_id) === $k->id)>{{ $k->nama_kota }}</option>
                    @endforeach
                </select>
                @error('kota_id')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kategori" class="mb-1.5 block text-xs font-semibold text-gray-800">Kategori *</label>
                <input type="text" id="kategori" name="kategori" list="saran-kategori"
                    value="{{ old('kategori', $destinasi->kategori) }}" required class="{{ $kelas('kategori') }}">
                <datalist id="saran-kategori">
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat }}">
                    @endforeach
                </datalist>
                @error('kategori')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="latitude" class="mb-1.5 block text-xs font-semibold text-gray-800">Latitude *</label>
                <input type="number" step="any" id="latitude" name="latitude"
                    value="{{ old('latitude', $destinasi->latitude) }}" required placeholder="-7.7956"
                    class="{{ $kelas('latitude') }}">
                @error('latitude')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="longitude" class="mb-1.5 block text-xs font-semibold text-gray-800">Longitude *</label>
                <input type="number" step="any" id="longitude" name="longitude"
                    value="{{ old('longitude', $destinasi->longitude) }}" required placeholder="110.3695"
                    class="{{ $kelas('longitude') }}">
                @error('longitude')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="harga_tiket" class="mb-1.5 block text-xs font-semibold text-gray-800">Harga tiket (Rp) *</label>
                <input type="number" min="0" step="1" id="harga_tiket" name="harga_tiket"
                    value="{{ old('harga_tiket', $destinasi->harga_tiket) }}" required
                    class="{{ $kelas('harga_tiket') }}">
                @error('harga_tiket')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rating" class="mb-1.5 block text-xs font-semibold text-gray-800">Rating (0–5) *</label>
                <input type="number" min="0" max="5" step="0.1" id="rating" name="rating"
                    value="{{ old('rating', $destinasi->rating) }}" required class="{{ $kelas('rating') }}">
                @error('rating')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jam_buka" class="mb-1.5 block text-xs font-semibold text-gray-800">Jam buka *</label>
                <input type="time" id="jam_buka" name="jam_buka" value="{{ $jamNilai('jam_buka') }}" required
                    class="{{ $kelas('jam_buka') }}">
                @error('jam_buka')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jam_tutup" class="mb-1.5 block text-xs font-semibold text-gray-800">Jam tutup *</label>
                <input type="time" id="jam_tutup" name="jam_tutup" value="{{ $jamNilai('jam_tutup') }}" required
                    class="{{ $kelas('jam_tutup') }}">
                @error('jam_tutup')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="durasi_kunjungan" class="mb-1.5 block text-xs font-semibold text-gray-800">Durasi kunjungan
                    (menit) *</label>
                <input type="number" min="5" max="720" step="5" id="durasi_kunjungan"
                    name="durasi_kunjungan" value="{{ old('durasi_kunjungan', $destinasi->durasi_kunjungan) }}" required
                    class="{{ $kelas('durasi_kunjungan') }} sm:max-w-xs">
                @error('durasi_kunjungan')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- OPSIONAL --}}
            <div class="sm:col-span-2">
                <label for="deskripsi" class="mb-1.5 block text-xs font-semibold text-gray-800">Deskripsi <span
                        class="font-normal text-gray-500">(opsional)</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                    class="w-full rounded-xl border px-4 py-3 text-sm focus:outline-none focus:ring-2 {{ $errors->has('deskripsi') ? $galat : $normal }}">{{ old('deskripsi', $destinasi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- OPSIONAL --}}
        <div>
            <label for="gambar" class="mb-1.5 block text-xs font-semibold text-gray-800">Foto <span
                    class="font-normal text-gray-500">(opsional, maks. 2 MB)</span></label>
            @if ($ubah && $destinasi->gambar)
                <img src="{{ asset($destinasi->gambar) }}" alt="Foto {{ $destinasi->nama }}"
                    class="mb-3 h-28 w-48 rounded-xl object-cover">
            @endif
            <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
                class="block w-full text-sm text-gray-600 file:mr-4 file:h-11 file:rounded-xl file:border-0 file:bg-hijau-muda file:px-5 file:text-sm file:font-semibold file:text-hijau">
            @error('gambar')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
            @if ($ubah)
                <p class="mt-1.5 text-xs text-gray-500">Kosongkan bila tidak ingin mengganti foto.</p>
            @endif
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="h-12 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
                {{ $ubah ? 'Simpan perubahan' : 'Tambah destinasi' }}
            </button>
            <a href="{{ route('admin.destinasi.index') }}"
                class="flex h-12 items-center rounded-xl border border-gray-200 px-6 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
