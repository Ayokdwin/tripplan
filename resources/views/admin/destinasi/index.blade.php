@extends('layouts.admin')

@section('judul', 'Destinasi | TripPlan')

@section('konten')
    @php
        $rupiah = fn($n) => $n > 0 ? 'Rp' . number_format($n, 0, ',', '.') : 'Gratis';
        $jam = fn($t) => $t ? substr((string) $t, 0, 5) : '-';
        $kolom = 'md:grid-cols-[2fr_1fr_1fr_1fr_1.1fr_70px_130px]';
        $adaFilter = $q !== '' || $kotaId || $kategori !== '';
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Destinasi</h1>
            <p class="mt-2 text-sm text-gray-500">Kelola data destinasi wisata yang dipakai pada perencana perjalanan.</p>
        </div>
        <div class="flex gap-3">
            @if (Route::has('impor.index'))
                <a href="{{ route('impor.index') }}"
                    class="inline-flex h-11 items-center rounded-xl border border-gray-200 bg-white px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Impor CSV
                </a>
            @endif
            <a href="{{ route('admin.destinasi.create') }}"
                class="inline-flex h-11 items-center gap-2 rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah destinasi
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif
    @if ($errors->has('destinasi'))
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first('destinasi') }}</div>
    @endif

    <section class="mt-6 rounded-2xl bg-white p-6">
        {{-- Cari dan filter --}}
        <form method="GET" action="{{ route('admin.destinasi.index') }}"
            class="grid gap-3 md:grid-cols-[1.5fr_1fr_1fr_auto_auto]">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama destinasi"
                class="h-11 rounded-xl border border-gray-200 px-4 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">

            <select name="kota"
                class="h-11 rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                <option value="">Semua kota</option>
                @foreach ($daftarKota as $k)
                    <option value="{{ $k->id }}" @selected($kotaId === $k->id)>{{ $k->nama_kota }}</option>
                @endforeach
            </select>

            <select name="kategori"
                class="h-11 rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $kat)
                    <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                @endforeach
            </select>

            <button type="submit"
                class="h-11 rounded-xl border border-gray-200 px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Terapkan</button>

            @if ($adaFilter)
                <a href="{{ route('admin.destinasi.index') }}"
                    class="flex h-11 items-center px-2 text-sm font-semibold text-terakota hover:underline">Reset</a>
            @endif
        </form>

        <p class="mt-4 text-xs text-gray-500">{{ $daftar->total() }} destinasi ditemukan</p>

        @if ($daftar->isEmpty())
            <div class="mt-4 rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
                <p class="text-lg font-bold text-gray-900">
                    {{ $adaFilter ? 'Destinasi tidak ditemukan' : 'Belum ada destinasi' }}</p>
                <p class="mt-2 text-sm text-gray-500">
                    {{ $adaFilter ? 'Ubah kata kunci atau filter.' : 'Tambahkan destinasi pertama atau impor dari CSV.' }}
                </p>
            </div>
        @else
            <div
                class="mt-3 hidden gap-4 rounded-xl bg-krem px-4 py-3 text-xs font-semibold text-gray-500 md:grid {{ $kolom }}">
                <span>Destinasi</span><span>Kota</span><span>Kategori</span>
                <span>Harga tiket</span><span>Jam buka</span><span>Rating</span><span>Tindakan</span>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($daftar as $d)
                    <div class="grid items-center gap-2 px-4 py-4 text-sm md:gap-4 {{ $kolom }}">
                        <span class="flex items-center gap-3">
                            <img src="{{ asset($d->gambar ?? 'images/placeholder.jpg') }}" alt=""
                                class="h-11 w-11 shrink-0 rounded-lg object-cover">
                            <span>
                                <span class="block font-bold text-gray-900">{{ $d->nama }}</span>
                                @if (($dipakai[$d->id] ?? 0) > 0)
                                    <span class="block text-[11px] text-gray-400">Dipakai di {{ $dipakai[$d->id] }}
                                        perjalanan</span>
                                @endif
                            </span>
                        </span>
                        <span class="text-gray-600">{{ $d->kota->nama_kota ?? '-' }}</span>
                        <span><span
                                class="inline-flex rounded-full bg-hijau-muda px-2.5 py-0.5 text-[11px] font-semibold text-hijau">{{ $d->kategori }}</span></span>
                        <span class="text-xs text-gray-600">{{ $rupiah($d->harga_tiket) }}</span>
                        <span class="text-xs text-gray-600">{{ $jam($d->jam_buka) }}–{{ $jam($d->jam_tutup) }}</span>
                        <span
                            class="text-xs font-semibold text-gray-800">{{ number_format($d->rating, 1, ',', '.') }}</span>
                        <span class="flex items-center gap-4 text-xs font-semibold">
                            <a href="{{ route('admin.destinasi.edit', $d) }}" class="text-hijau hover:underline">Ubah</a>
                            <button type="button" class="text-terakota hover:underline"
                                data-hapus="{{ route('admin.destinasi.destroy', $d) }}" data-nama="{{ $d->nama }}"
                                data-dipakai="{{ $dipakai[$d->id] ?? 0 }}">Hapus</button>
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">{{ $daftar->links() }}</div>
        @endif
    </section>

    {{-- Dialog konfirmasi hapus (R8.4) --}}
    <dialog id="dialog-hapus" class="m-auto w-[min(92vw,26rem)] rounded-2xl p-0 backdrop:bg-black/40">
        <form method="POST" id="form-hapus" class="p-6">
            @csrf
            @method('DELETE')
            <h2 class="text-xl font-bold tracking-tight text-gray-900">Hapus destinasi?</h2>
            <p id="teks-hapus" class="mt-2 text-sm text-gray-600"></p>
            <p id="peringatan-hapus" class="mt-3 hidden rounded-xl bg-amber-50 px-4 py-3 text-xs text-amber-800"></p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="batal-hapus"
                    class="h-11 rounded-xl border border-gray-200 px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit"
                    class="h-11 rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">Ya,
                    hapus</button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script>
        (function() {
            const dialog = document.getElementById('dialog-hapus');
            const form = document.getElementById('form-hapus');
            const teks = document.getElementById('teks-hapus');
            const peringatan = document.getElementById('peringatan-hapus');

            document.querySelectorAll('[data-hapus]').forEach(function(tombol) {
                tombol.addEventListener('click', function() {
                    const n = parseInt(tombol.dataset.dipakai, 10);
                    form.action = tombol.dataset.hapus;
                    teks.textContent = 'Destinasi "' + tombol.dataset.nama +
                        '" akan dihapus. Tindakan ini tidak dapat dibatalkan.';

                    if (n > 0) {
                        peringatan.textContent = 'Destinasi ini dipakai di ' + n +
                            ' perjalanan pengguna dan akan dihapus dari perjalanan tersebut.';
                        peringatan.classList.remove('hidden');
                    } else {
                        peringatan.classList.add('hidden');
                    }
                    dialog.showModal();
                });
            });

            document.getElementById('batal-hapus').addEventListener('click', function() {
                dialog.close();
            });
            dialog.addEventListener('click', function(e) {
                if (e.target === dialog) {
                    dialog.close();
                }
            });
        })();
    </script>
@endpush
