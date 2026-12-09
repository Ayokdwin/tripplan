@extends('layouts.app')

@section('judul', $penginapan->nama . ' | TripPlan')

@section('konten')
    @php
        $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.');

        $rentang =
            $masuk->month === $keluar->month && $masuk->year === $keluar->year
                ? $masuk->translatedFormat('j') . '–' . $keluar->translatedFormat('j M Y')
                : $masuk->translatedFormat('j M') . '–' . $keluar->translatedFormat('j M Y');

        $pilihAwal = old('tipe_kamar_id', optional($kamar->first())->id);
    @endphp

    <a href="{{ route('penginapan', ['perjalanan' => $perjalanan, 'tanggal_masuk' => $masuk->toDateString(), 'tanggal_keluar' => $keluar->toDateString(), 'tamu' => $tamu]) }}"
        class="text-xs text-gray-500 hover:text-terakota">&larr; Kembali ke daftar penginapan</a>

    <div class="mt-2">
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Detail penginapan</h1>
        <p class="mt-2 text-sm text-gray-500">Lihat informasi penginapan dan bandingkan pilihan kamar.</p>
    </div>

    @include('perjalanan._tab', ['aktif' => 'penginapan'])

    @if ($galat)
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ $galat }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('booking.simpan', $perjalanan) }}" id="form-booking"
        class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_440px]">
        @csrf
        <input type="hidden" name="penginapan_id" value="{{ $penginapan->id }}">
        <input type="hidden" name="tanggal_masuk" value="{{ $masuk->toDateString() }}">
        <input type="hidden" name="tanggal_keluar" value="{{ $keluar->toDateString() }}">
        <input type="hidden" name="jumlah_tamu" value="{{ $tamu }}">

        {{-- ===== Kiri ===== --}}
        <div class="space-y-6">
            <section class="grid overflow-hidden rounded-2xl bg-white md:grid-cols-[320px_1fr]">
                <img src="{{ asset($penginapan->foto ?? 'images/placeholder.jpg') }}" alt="{{ $penginapan->nama }}"
                    class="h-56 w-full object-cover md:h-full">
                <div class="p-6">
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ $penginapan->nama }}</h2>
                    <p class="mt-2 text-sm font-medium text-hijau">{{ $penginapan->alamat }}</p>

                    @if ($fasilitas->isNotEmpty())
                        <p class="mt-5 text-xs font-semibold text-gray-800">Fasilitas</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($fasilitas as $f)
                                <span
                                    class="inline-flex h-9 items-center rounded-full border border-gray-300 px-4 text-xs text-gray-600">{{ $f }}</span>
                            @endforeach
                        </div>
                    @endif

                    @if ($jarakRata !== null)
                        <p class="mt-5 text-xs text-gray-500">
                            ± {{ number_format($jarakRata, 1, ',', '.') }} km (rata-rata) dari tempat kunjunganmu.
                        </p>
                    @endif
                </div>
            </section>

            <section class="rounded-2xl bg-white p-6">
                <h2 class="text-xl font-bold tracking-tight text-gray-900">Pilih kamar</h2>
                <p class="mt-1 text-xs text-gray-500">Harga ditampilkan per malam</p>

                @if ($kamar->isEmpty())
                    <p class="mt-5 rounded-xl bg-gray-50 px-4 py-6 text-center text-sm text-gray-500">
                        Penginapan ini belum memiliki tipe kamar.
                    </p>
                @else
                    <div class="mt-5 space-y-3">
                        @foreach ($kamar as $k)
                            <label class="block cursor-pointer">
                                <input type="radio" name="tipe_kamar_id" value="{{ $k->id }}" class="peer sr-only"
                                    data-nama="{{ $k->nama_tipe }}" data-harga="{{ (int) $k->harga_per_malam }}"
                                    @checked((int) $pilihAwal === $k->id)>
                                <span
                                    class="flex items-center justify-between rounded-xl border border-transparent bg-krem px-4 py-4 transition
                                         peer-checked:border-hijau peer-checked:bg-hijau-muda peer-focus-visible:ring-2 peer-focus-visible:ring-terakota">
                                    <span class="text-sm font-semibold text-gray-900">{{ $k->nama_tipe }}</span>
                                    <span class="text-sm font-bold text-hijau">{{ $rupiah($k->harga_per_malam) }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- ===== Kanan: ringkasan biaya ===== --}}
        <aside class="rounded-2xl bg-white p-6 lg:sticky lg:top-24">
            <h2 class="text-xl font-bold tracking-tight text-gray-900">Perkiraan biaya penginapan</h2>
            <p class="mt-1 text-xs text-gray-500">
                {{ $rentang }}, {{ $malam }} malam, {{ $tamu }} tamu
            </p>

            <div class="mt-6 border-b border-gray-200 pb-6">
                <p id="ringkas-kamar" class="text-sm font-bold text-gray-900">—</p>
                <p id="ringkas-hitung" class="mt-2 text-xs text-gray-500">Pilih tipe kamar</p>
            </div>

            <div class="mt-6">
                <p class="text-sm text-gray-500">Perkiraan total</p>
                <p id="ringkas-total" class="mt-2 text-3xl font-extrabold tracking-tight text-hijau">Rp0</p>
            </div>

            <p class="mt-6 rounded-xl bg-hijau-muda px-4 py-4 text-xs leading-relaxed text-hijau">
                Booking hanya simulasi. Tidak tersedia pembayaran daring atau konfirmasi langsung dari hotel.
            </p>

            <button type="submit" @disabled($kamar->isEmpty())
                class="mt-6 h-12 w-full rounded-xl bg-terakota text-sm font-semibold text-white hover:bg-terakota-tua disabled:cursor-not-allowed disabled:bg-gray-300">
                Ajukan booking
            </button>

            <p class="mt-4 text-xs text-gray-500">
                Tinjau atau batalkan pengajuan booking melalui
                <a href="{{ route('booking.index') }}" class="font-semibold text-terakota hover:underline">Pengajuan
                    booking saya</a>.
            </p>
        </aside>
    </form>
@endsection

@push('scripts')
    <script>
        (function() {
            const malam = {{ $malam }};
            const radios = document.querySelectorAll('input[name="tipe_kamar_id"]');
            const elKamar = document.getElementById('ringkas-kamar');
            const elHitung = document.getElementById('ringkas-hitung');
            const elTotal = document.getElementById('ringkas-total');

            function rupiah(n) {
                return 'Rp' + n.toLocaleString('id-ID');
            }

            function perbarui() {
                const dipilih = Array.from(radios).find(function(r) {
                    return r.checked;
                });
                if (!dipilih) {
                    return;
                }
                const harga = parseInt(dipilih.dataset.harga, 10);
                elKamar.textContent = dipilih.dataset.nama;
                elHitung.textContent = rupiah(harga) + ' × ' + malam + ' malam';
                elTotal.textContent = rupiah(harga * malam); // hanya tampilan; server menghitung ulang
            }

            radios.forEach(function(r) {
                r.addEventListener('change', perbarui);
            });
            perbarui();
        })();
    </script>
@endpush
