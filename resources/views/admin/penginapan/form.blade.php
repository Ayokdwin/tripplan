@extends('layouts.admin')

@php
    $ubah = $penginapan->exists;
    $input = 'h-12 w-full rounded-xl border bg-white px-4 text-sm focus:outline-none focus:ring-2';
    $normal = 'border-gray-200 focus:border-terakota focus:ring-terakota/20';
    $galat = 'border-red-400 focus:border-red-500 focus:ring-red-200';
    $kelas = fn ($f) => $input . ' ' . ($errors->has($f) ? $galat : $normal);

    $baris = old('tipe_kamar', $ubah
        ? $penginapan->tipeKamar->map(fn ($t) => [
            'id' => $t->id, 'nama_tipe' => $t->nama_tipe, 'harga_per_malam' => (int) $t->harga_per_malam,
        ])->values()->all()
        : [['id' => '', 'nama_tipe' => '', 'harga_per_malam' => '']]);
    $baris = array_values($baris);
@endphp

@section('judul', ($ubah ? 'Ubah penginapan' : 'Tambah penginapan') . ' | TripPlan')

@section('konten')
<a href="{{ route('penginapan.index') }}" class="text-xs text-gray-500 hover:text-terakota">&larr; Penginapan</a>

<div class="mt-2">
    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $ubah ? 'Ubah penginapan' : 'Tambah penginapan' }}</h1>
    <p class="mt-2 text-sm text-gray-500">Isi data penginapan dan minimal satu tipe kamar beserta harganya.</p>
</div>

@if ($errors->any())
    <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
        Periksa kembali isian Anda. {{ $errors->count() }} kolom perlu diperbaiki.
    </div>
@endif

<form method="POST" enctype="multipart/form-data"
      action="{{ $ubah ? route('penginapan.update', $penginapan) : route('penginapan.store') }}"
      class="mt-6 max-w-6xl space-y-6">
    @csrf
    @if ($ubah) @method('PUT') @endif

    {{-- Data penginapan --}}
    <section class="space-y-5 rounded-2xl bg-white p-6">
        <h2 class="text-lg font-bold tracking-tight text-gray-900">Data penginapan</h2>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="nama" class="mb-1.5 block text-xs font-semibold text-gray-800">Nama penginapan *</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $penginapan->nama) }}" required class="{{ $kelas('nama') }}">
                @error('nama')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="kota_id" class="mb-1.5 block text-xs font-semibold text-gray-800">Kota *</label>
                <select id="kota_id" name="kota_id" required class="{{ $kelas('kota_id') }}">
                    <option value="">Pilih kota</option>
                    @foreach ($daftarKota as $k)
                        <option value="{{ $k->id }}" @selected((int) old('kota_id', $penginapan->kota_id) === $k->id)>{{ $k->nama_kota }}</option>
                    @endforeach
                </select>
                @error('kota_id')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="alamat" class="mb-1.5 block text-xs font-semibold text-gray-800">Alamat *</label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $penginapan->alamat) }}" required class="{{ $kelas('alamat') }}">
                @error('alamat')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="latitude" class="mb-1.5 block text-xs font-semibold text-gray-800">Latitude *</label>
                <input type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude', $penginapan->latitude) }}"
                       required placeholder="-7.7956" class="{{ $kelas('latitude') }}">
                @error('latitude')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="longitude" class="mb-1.5 block text-xs font-semibold text-gray-800">Longitude *</label>
                <input type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude', $penginapan->longitude) }}"
                       required placeholder="110.3695" class="{{ $kelas('longitude') }}">
                @error('longitude')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="fasilitas" class="mb-1.5 block text-xs font-semibold text-gray-800">Fasilitas <span class="font-normal text-gray-500">(pisahkan dengan koma)</span></label>
                <input type="text" id="fasilitas" name="fasilitas" value="{{ old('fasilitas', $penginapan->fasilitas) }}"
                       placeholder="Wi-Fi, Sarapan, Kolam renang, AC" class="{{ $kelas('fasilitas') }}">
                @error('fasilitas')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="foto" class="mb-1.5 block text-xs font-semibold text-gray-800">Foto <span class="font-normal text-gray-500">(opsional, maks. 2 MB)</span></label>
            @if ($ubah && $penginapan->foto)
                <img src="{{ asset($penginapan->foto) }}" alt="Foto {{ $penginapan->nama }}" class="mb-3 h-28 w-48 rounded-xl object-cover">
            @endif
            <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp"
                   class="block w-full text-sm text-gray-600 file:mr-4 file:h-11 file:rounded-xl file:border-0 file:bg-hijau-muda file:px-5 file:text-sm file:font-semibold file:text-hijau">
            @error('foto')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            @if ($ubah)<p class="mt-1.5 text-xs text-gray-500">Kosongkan bila tidak ingin mengganti foto.</p>@endif
        </div>
    </section>

    {{-- Tipe kamar --}}
    <section class="rounded-2xl bg-white p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold tracking-tight text-gray-900">Tipe kamar dan harga</h2>
                <p class="mt-1 text-xs text-gray-500">Harga dalam rupiah per malam.</p>
            </div>
            <button type="button" id="tambah-kamar"
                    class="h-10 rounded-xl border border-gray-200 px-4 text-xs font-semibold text-hijau hover:bg-hijau-muda">
                + Tambah tipe kamar
            </button>
        </div>

        @error('tipe_kamar')<p class="mt-3 rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-700">{{ $message }}</p>@enderror

        <div id="daftar-kamar" class="mt-5 space-y-3">
            @foreach ($baris as $i => $row)
                @include('admin.penginapan._baris-kamar', ['i' => $i, 'row' => $row])
            @endforeach
        </div>

        <template id="templat-kamar">
            @include('admin.penginapan._baris-kamar', ['i' => '__I__', 'row' => ['id' => '', 'nama_tipe' => '', 'harga_per_malam' => '']])
        </template>
    </section>

    <div class="flex gap-3">
        <button type="submit" class="h-12 rounded-xl bg-terakota px-6 text-sm font-semibold text-white hover:bg-terakota-tua">
            {{ $ubah ? 'Simpan perubahan' : 'Tambah penginapan' }}
        </button>
        <a href="{{ route('penginapan.index') }}"
           class="flex h-12 items-center rounded-xl border border-gray-200 px-6 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    const daftar = document.getElementById('daftar-kamar');
    const templat = document.getElementById('templat-kamar').innerHTML;
    let indeks = {{ count($baris) }};

    document.getElementById('tambah-kamar').addEventListener('click', function () {
        if (daftar.children.length >= 10) { return; }
        daftar.insertAdjacentHTML('beforeend', templat.replaceAll('__I__', indeks++));
    });

    daftar.addEventListener('click', function (e) {
        const tombol = e.target.closest('[data-hapus-baris]');
        if (!tombol) { return; }
        if (daftar.children.length <= 1) { return; }   // minimal satu tipe kamar
        tombol.closest('[data-baris]').remove();
    });
})();
</script>
@endpush
