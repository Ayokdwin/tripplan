@php
    $foto = $p->destinasi->first()->foto ?? ($p->kota->gambar ?? null);
    $tersimpan = $p->status === 'tersimpan';

    // Ke mana "Buka/Lanjutkan" mengarah, sesuai kemajuan perjalanan.
    if ($p->itinerary_exists) {
        $tujuan = route('perjalanan.rencana', $p);
    } elseif ($p->destinasi_count > 0) {
        $tujuan = route('perjalanan.tempat', $p);
    } else {
        $tujuan = Route::has('perjalanan.rekomendasi')
            ? route('perjalanan.rekomendasi', $p)
            : route('perjalanan.tempat', $p);
    }
@endphp

<article class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
    <div class="relative">
        <img src="{{ asset($foto ?? 'images/placeholder.jpg') }}" alt="{{ $p->kota->nama_kota }}"
            class="h-[170px] w-full object-cover">

        <span @class([
            'absolute left-3 top-3 rounded-full px-3 py-1 text-[11px] font-semibold',
            'bg-hijau-muda text-hijau' => $tersimpan,
            'bg-white text-terakota' => !$tersimpan,
        ])>{{ $tersimpan ? 'Tersimpan' : 'Draft' }}</span>

        {{-- Menu tindakan --}}
        <details class="menu-kartu absolute right-3 top-3">
            <summary
                class="flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded-full bg-white text-gray-700 shadow [&::-webkit-details-marker]:hidden"
                aria-label="Menu perjalanan {{ $p->judul }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="5" cy="12" r="1.8" />
                    <circle cx="12" cy="12" r="1.8" />
                    <circle cx="19" cy="12" r="1.8" />
                </svg>
            </summary>

            <div class="absolute right-0 z-20 mt-2 w-64 rounded-xl border border-gray-200 bg-white p-3 shadow-lg">
                <form method="POST" action="{{ route('perjalanan.judul', $p) }}">
                    @csrf
                    @method('PATCH')
                    <label for="judul-{{ $p->id }}" class="mb-1 block text-xs font-semibold text-gray-800">Ubah
                        judul</label>
                    <input type="text" id="judul-{{ $p->id }}" name="judul" value="{{ $p->judul }}"
                        maxlength="100" required
                        class="h-10 w-full rounded-lg border border-gray-200 px-3 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                    <button type="submit"
                        class="mt-2 h-9 w-full rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Simpan judul
                    </button>
                </form>

                <form method="POST" action="{{ route('perjalanan.hapus', $p) }}"
                    class="mt-2 border-t border-gray-100 pt-2"
                    onsubmit="return confirm('Hapus perjalanan {{ addslashes($p->judul) }}? Daftar tempat dan itinerary ikut terhapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="h-9 w-full rounded-lg text-left text-sm font-semibold text-red-700 hover:bg-red-50">
                        &nbsp;Hapus perjalanan
                    </button>
                </form>
            </div>
        </details>
    </div>

    <div class="p-5">
        <a href="{{ $tujuan }}"
            class="text-lg font-bold tracking-tight text-gray-900 hover:text-terakota">{{ $p->judul }}</a>

        <p class="mt-2 flex items-center gap-2 text-xs text-gray-500">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <path d="M16 2v4M8 2v4M3 10h18" />
            </svg>
            {{ $p->rentang_tanggal }} &bull; {{ $p->jumlah_hari }} hari
        </p>
        <p class="mt-1 pl-6 text-xs text-gray-500">
            {{ $p->destinasi_count }} tempat &bull;
            {{ $p->itinerary_exists ? 'Sudah dijadwalkan' : 'Belum dijadwalkan' }}
        </p>

        <a href="{{ $tujuan }}"
            class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4 text-sm font-semibold text-terakota">
            {{ $tersimpan ? 'Buka perjalanan' : 'Lanjutkan rencana' }}
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
            </svg>
        </a>
    </div>
</article>

@once
    @push('scripts')
        <script>
            // Tutup menu kartu bila klik di luar atau menekan Esc.
            document.addEventListener('click', function(e) {
                document.querySelectorAll('details.menu-kartu[open]').forEach(function(d) {
                    if (!d.contains(e.target)) d.removeAttribute('open');
                });
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('details.menu-kartu[open]').forEach(function(d) {
                        d.removeAttribute('open');
                    });
                }
            });
        </script>
    @endpush
@endonce
