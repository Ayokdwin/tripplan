@extends('layouts.admin')

@section('judul', 'Penginapan | TripPlan')

@section('konten')
    @php
        $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
        $kolom = 'md:grid-cols-[2.2fr_1fr_90px_1.2fr_130px]';
        $adaFilter = $q !== '' || $kotaId;
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Penginapan</h1>
            <p class="mt-2 text-sm text-gray-500">Kelola penginapan, tipe kamar, dan harga per malam.</p>
        </div>
        <a href="{{ route('penginapan.create') }}"
            class="inline-flex h-11 items-center gap-2 rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah penginapan
        </a>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif
    @if ($errors->has('penginapan'))
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first('penginapan') }}</div>
    @endif

    <section class="mt-6 rounded-2xl bg-white p-6">
        <form method="GET" action="{{ route('penginapan.index') }}"
            class="grid gap-3 md:grid-cols-[1.5fr_1fr_auto_auto]">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama penginapan"
                class="h-11 rounded-xl border border-gray-200 px-4 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">

            <select name="kota"
                class="h-11 rounded-xl border border-gray-200 bg-white px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                <option value="">Semua kota</option>
                @foreach ($daftarKota as $k)
                    <option value="{{ $k->id }}" @selected($kotaId === $k->id)>{{ $k->nama_kota }}</option>
                @endforeach
            </select>

            <button type="submit"
                class="h-11 rounded-xl border border-gray-200 px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Terapkan</button>

            @if ($adaFilter)
                <a href="{{ route('penginapan.index') }}"
                    class="flex h-11 items-center px-2 text-sm font-semibold text-terakota hover:underline">Reset</a>
            @endif
        </form>

        <p class="mt-4 text-xs text-gray-500">{{ $daftar->total() }} penginapan ditemukan</p>

        @if ($daftar->isEmpty())
            <div class="mt-4 rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
                <p class="text-lg font-bold text-gray-900">
                    {{ $adaFilter ? 'Penginapan tidak ditemukan' : 'Belum ada penginapan' }}</p>
                <p class="mt-2 text-sm text-gray-500">
                    {{ $adaFilter ? 'Ubah kata kunci atau filter.' : 'Tambahkan penginapan pertama.' }}</p>
            </div>
        @else
            <div
                class="mt-3 hidden gap-4 rounded-xl bg-krem px-4 py-3 text-xs font-semibold text-gray-500 md:grid {{ $kolom }}">
                <span>Penginapan</span><span>Kota</span><span>Tipe kamar</span><span>Harga mulai</span><span>Tindakan</span>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($daftar as $p)
                    <div class="grid items-center gap-2 px-4 py-4 text-sm md:gap-4 {{ $kolom }}">
                        <span class="flex items-center gap-3">
                            <img src="{{ asset($p->foto ?? 'images/placeholder.jpg') }}" alt=""
                                class="h-11 w-11 shrink-0 rounded-lg object-cover">
                            <span class="min-w-0">
                                <span class="block font-bold text-gray-900">{{ $p->nama }}</span>
                                <span class="block truncate text-[11px] text-gray-400">{{ $p->alamat }}</span>
                            </span>
                        </span>
                        <span class="text-gray-600">{{ $p->kota->nama_kota ?? '-' }}</span>
                        <span class="font-semibold text-gray-800">{{ $p->tipe_kamar_count }}</span>
                        <span class="text-xs text-gray-600">
                            {{ $p->tipe_kamar_min_harga_per_malam !== null ? $rupiah($p->tipe_kamar_min_harga_per_malam) : 'Belum ada tipe kamar' }}
                        </span>
                        <span class="flex items-center gap-4 text-xs font-semibold">
                            <a href="{{ route('penginapan.edit', $p) }}" class="text-hijau hover:underline">Ubah</a>
                            <button type="button" class="text-terakota hover:underline"
                                data-hapus="{{ route('penginapan.destroy', $p) }}"
                                data-nama="{{ $p->nama }}">Hapus</button>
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
            <h2 class="text-xl font-bold tracking-tight text-gray-900">Hapus penginapan?</h2>
            <p id="teks-hapus" class="mt-2 text-sm text-gray-600"></p>
            <p class="mt-3 rounded-xl bg-amber-50 px-4 py-3 text-xs text-amber-800">
                Semua tipe kamar milik penginapan ini ikut terhapus. Penginapan dengan booking menunggu atau dikonfirmasi
                akan ditolak.
            </p>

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

            document.querySelectorAll('[data-hapus]').forEach(function(tombol) {
                tombol.addEventListener('click', function() {
                    form.action = tombol.dataset.hapus;
                    teks.textContent = 'Penginapan "' + tombol.dataset.nama +
                        '" akan dihapus. Tindakan ini tidak dapat dibatalkan.';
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
