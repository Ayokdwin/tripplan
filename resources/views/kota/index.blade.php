@extends('layouts.admin')

@section('judul', 'Data kota | TripPlan')

@section('konten')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Data kota</h1>
            <p class="mt-2 text-sm text-gray-500">Kelola kota tujuan beserta jumlah destinasi dan penginapannya.</p>
        </div>

        <a href="{{ route('kota.create') }}"
            class="inline-flex h-11 items-center gap-2 rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah kota
        </a>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif
    @if ($errors->has('kota'))
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first('kota') }}</div>
    @endif

    <section class="mt-6 rounded-2xl bg-white p-6">
        {{-- Pencarian --}}
        <form method="GET" action="{{ route('kota.index') }}" class="flex flex-wrap gap-3">
            <div class="relative min-w-[240px] flex-1 sm:max-w-sm">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama kota atau provinsi"
                    class="h-11 w-full rounded-xl border border-gray-200 pl-10 pr-4 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
            </div>
            <button type="submit"
                class="h-11 rounded-xl border border-gray-200 px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cari</button>
            @if ($q !== '')
                <a href="{{ route('admin.kota.index') }}"
                    class="flex h-11 items-center px-2 text-sm font-semibold text-terakota hover:underline">Reset</a>
            @endif
        </form>

        @if ($daftar->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
                <p class="text-lg font-bold text-gray-900">{{ $q !== '' ? 'Kota tidak ditemukan' : 'Belum ada data kota' }}
                </p>
                <p class="mt-2 text-sm text-gray-500">
                    {{ $q !== '' ? 'Coba kata kunci lain.' : 'Tambahkan kota pertama untuk memulai.' }}</p>
            </div>
        @else
            @php $kolom = 'md:grid-cols-[1.6fr_1fr_1.1fr_90px_100px_150px]'; @endphp

            <div
                class="mt-6 hidden gap-4 rounded-xl bg-krem px-4 py-3 text-xs font-semibold text-gray-500 md:grid {{ $kolom }}">
                <span>Kota</span><span>Provinsi</span><span>Koordinat</span>
                <span>Destinasi</span><span>Penginapan</span><span>Tindakan</span>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($daftar as $k)
                    <div class="grid items-center gap-2 px-4 py-4 text-sm md:gap-4 {{ $kolom }}">
                        <span class="flex items-center gap-3">
                            <img src="{{ asset($k->gambar ?? 'images/placeholder.jpg') }}" alt=""
                                class="h-11 w-11 shrink-0 rounded-lg object-cover">
                            <span class="font-bold text-gray-900">{{ $k->nama_kota }}</span>
                        </span>
                        <span class="text-gray-600">{{ $k->provinsi }}</span>
                        <span class="text-xs text-gray-500">
                            {{ number_format($k->latitude, 4, ',', '.') }},
                            {{ number_format($k->longitude, 4, ',', '.') }}
                        </span>
                        <span class="font-semibold text-gray-800">{{ $k->jumlah_destinasi }}</span>
                        <span class="font-semibold text-gray-800">{{ $k->jumlah_penginapan }}</span>
                        <span class="flex items-center gap-4 text-xs font-semibold">
                            <a href="{{ route('kota.edit', $k) }}" class="text-hijau hover:underline">Ubah</a>
                            <button type="button" class="text-terakota hover:underline"
                                data-hapus="{{ route('kota.destroy', $k) }}" data-nama="{{ $k->nama_kota }}"
                                data-destinasi="{{ $k->jumlah_destinasi }}" data-penginapan="{{ $k->jumlah_penginapan }}">
                                Hapus
                            </button>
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
            <h2 class="text-xl font-bold tracking-tight text-gray-900">Hapus kota?</h2>
            <p id="teks-hapus" class="mt-2 text-sm text-gray-600"></p>
            <p id="peringatan-hapus" class="mt-3 hidden rounded-xl bg-red-50 px-4 py-3 text-xs text-red-800"></p>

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
                    const d = parseInt(tombol.dataset.destinasi, 10);
                    const p = parseInt(tombol.dataset.penginapan, 10);

                    form.action = tombol.dataset.hapus;
                    teks.textContent = 'Kota "' + tombol.dataset.nama +
                        '" akan dihapus. Tindakan ini tidak dapat dibatalkan.';

                    if (d > 0 || p > 0) {
                        peringatan.textContent = 'Kota ini masih memiliki ' + d + ' destinasi dan ' +
                            p +
                            ' penginapan, sehingga penghapusan akan ditolak.';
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
