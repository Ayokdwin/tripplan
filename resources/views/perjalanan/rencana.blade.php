@extends('layouts.app')

@section('judul', 'Rencana harian | ' . $perjalanan->judul)

@section('konten')
    @php
        $maks = config('itinerary.maks_per_hari', 4);
        $faktor = config('itinerary.faktor_jalan', 1.3);
        $kecepatan = config('itinerary.kecepatan_kmh', 30);

        $jam = fn($t) => $t ? str_replace(':', '.', substr($t, 0, 5)) : '--.--';
        $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.');

        $mulai = $perjalanan->tanggal_mulai;
        $selesai = $mulai->copy()->addDays($perjalanan->jumlah_hari - 1);
        $rentang =
            $mulai->month === $selesai->month
                ? $mulai->translatedFormat('j') . '–' . $selesai->translatedFormat('j M Y')
                : $mulai->translatedFormat('j M') . '–' . $selesai->translatedFormat('j M Y');

        $jumlahTerjadwal = $perHari->flatten(1)->count();
        $totalTiket = $perHari->flatten(1)->sum(fn($i) => $i->destinasi->harga_tiket ?? 0);

        // Booking aktif terbaru (bukan ditolak/dibatalkan)
        $booking = $perjalanan->booking
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->sortByDesc('created_at')
            ->first();
        $biayaPenginapan = $booking->estimasi_biaya ?? 0;

        $adaItinerary = $itinerary && $jumlahTerjadwal + $belumTerjadwal->count() > 0;
    @endphp

    {{-- ===== Judul + aksi ===== --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $perjalanan->judul }}</h1>
            <p class="mt-2 text-sm text-gray-500">Rencana perjalanan harian Anda</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span id="status-proses" class="hidden rounded-full bg-hijau-muda px-3 py-1 text-xs font-semibold text-hijau"
                role="status"></span>

            <a href="{{ route('perjalanan.tempat', $perjalanan) }}"
                class="flex h-11 items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah tempat
            </a>

            @if ($jumlahDestinasi > 0)
                <form method="POST" action="{{ route('perjalanan.itinerary.buat', $perjalanan) }}"
                    @if ($adaItinerary) onsubmit="return confirm('Menyusun ulang akan menggantikan jadwal saat ini. Lanjutkan?')" @endif>
                    @csrf
                    <button type="submit"
                        class="flex h-11 items-center gap-2 rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 0 1 15-6.7L21 8" />
                            <path d="M21 3v5h-5" />
                            <path d="M21 12a9 9 0 0 1-15 6.7L3 16" />
                            <path d="M3 21v-5h5" />
                        </svg>
                        {{ $adaItinerary ? 'Susun ulang' : 'Buat itinerary' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    @include('perjalanan._tab', ['aktif' => 'rencana'])

    {{-- ===== Pesan ===== --}}
    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first() }}</div>
    @endif
    @if (session('peringatan'))
        <div class="mt-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="alert">
            <p class="font-semibold">Perhatikan jadwal berikut:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ((array) session('peringatan') as $p)
                    <li>{{ $p }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!$adaItinerary)
        {{-- ===== Keadaan kosong ===== --}}
        <div class="mt-6 rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
            @if ($jumlahDestinasi === 0)
                <p class="text-lg font-bold text-gray-900">Belum ada tempat kunjungan</p>
                <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                    Pilih tempat yang ingin dikunjungi lebih dulu, lalu itinerary harian dapat disusun otomatis.
                </p>
                <a href="{{ route('perjalanan.tempat', $perjalanan) }}"
                    class="mt-6 inline-flex h-11 items-center rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                    Pilih tempat kunjungan
                </a>
            @else
                <p class="text-lg font-bold text-gray-900">Itinerary belum disusun</p>
                <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                    {{ $jumlahDestinasi }} tempat siap dijadwalkan ke {{ $perjalanan->jumlah_hari }} hari.
                    Tekan <strong>Buat itinerary</strong> untuk menyusunnya otomatis.
                </p>
            @endif
        </div>
    @else
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_380px]">

            {{-- ===== Kolom kiri: hari-hari ===== --}}
            <div class="space-y-5">
                @for ($hari = 1; $hari <= $perjalanan->jumlah_hari; $hari++)
                    @php
                        $daftar = $perHari->get($hari, collect());
                        $tgl = $mulai->copy()->addDays($hari - 1);
                        $foto = optional($daftar->first()?->destinasi)->foto;
                        $kelebihan = $daftar->count() > $maks;
                    @endphp

                    <details open class="group rounded-2xl border border-gray-200 bg-white">
                        <summary
                            class="flex cursor-pointer list-none items-center gap-3 p-4 [&::-webkit-details-marker]:hidden">
                            <img src="{{ asset($foto ?? 'images/placeholder.jpg') }}" alt=""
                                class="h-11 w-11 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-terakota">Hari
                                    {{ $hari }}</p>
                                <p class="truncate text-base font-bold text-gray-900">
                                    {{ $tgl->translatedFormat('l, j F Y') }}</p>
                            </div>
                            <span @class([
                                'rounded-full px-2.5 py-1 text-xs font-semibold',
                                'bg-gray-100 text-gray-600' => !$kelebihan,
                                'bg-red-50 text-red-800' => $kelebihan,
                            ])>
                                {{ $daftar->count() }}/{{ $maks }} tempat
                            </span>
                            <svg class="h-5 w-5 text-gray-500 transition-transform group-open:rotate-180"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>

                        <ul data-zona="{{ $hari }}" class="min-h-[56px] space-y-2 px-4 pb-4">
                            @forelse ($daftar as $item)
                                @include('perjalanan._item-rencana', [
                                    'item' => $item,
                                    'pertama' => $loop->first,
                                ])
                            @empty
                                <li data-kosong
                                    class="rounded-xl border border-dashed border-gray-300 px-4 py-4 text-center text-xs text-gray-500">
                                    Belum ada tempat di hari ini. Seret tempat ke sini.
                                </li>
                            @endforelse
                        </ul>
                    </details>
                @endfor

                {{-- Belum terjadwal (R6.4) --}}
                @if ($belumTerjadwal->isNotEmpty() || $adaItinerary)
                    <section class="rounded-2xl border border-amber-300 bg-amber-50/60">
                        <div class="flex items-center justify-between p-4">
                            <div>
                                <p class="text-base font-bold text-gray-900">Belum terjadwal</p>
                                <p class="text-xs text-gray-600">
                                    Tidak muat karena batas {{ $maks }} tempat per hari atau bertentangan dengan
                                    jam buka.
                                    Seret ke hari lain bila ingin menjadwalkannya.
                                </p>
                            </div>
                            <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-amber-800">
                                {{ $belumTerjadwal->count() }} tempat
                            </span>
                        </div>
                        <ul data-zona="0" class="min-h-[56px] space-y-2 px-4 pb-4">
                            @forelse ($belumTerjadwal as $item)
                                @include('perjalanan._item-rencana', ['item' => $item, 'pertama' => true])
                            @empty
                                <li data-kosong
                                    class="rounded-xl border border-dashed border-amber-300 px-4 py-4 text-center text-xs text-gray-500">
                                    Semua tempat sudah terjadwal.
                                </li>
                            @endforelse
                        </ul>
                    </section>
                @endif
            </div>

            {{-- ===== Kolom kanan: ringkasan ===== --}}
            <aside class="space-y-5 lg:sticky lg:top-24">
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold tracking-tight text-gray-900">Ringkasan perjalanan</h2>
                        <svg class="h-5 w-5 text-terakota" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="6" y="7" width="12" height="14" rx="2" />
                            <path d="M9 7V4h6v3" />
                        </svg>
                    </div>

                    <p class="mt-4 flex items-center gap-2 text-sm text-gray-500">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        {{ $rentang }} &bull; {{ $perjalanan->jumlah_hari }} hari
                    </p>

                    <div class="mt-4 rounded-xl bg-orange-50 p-4">
                        <p class="text-xs font-medium text-terakota">Perkiraan biaya</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight text-gray-900">
                            {{ $rupiah($totalTiket + $biayaPenginapan) }}
                        </p>
                        <dl class="mt-3 space-y-1 text-xs text-gray-600">
                            <div class="flex justify-between">
                                <dt>Tiket destinasi</dt>
                                <dd>{{ $rupiah($totalTiket) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt>Penginapan{{ $booking ? ' (' . $booking->status . ')' : '' }}</dt>
                                <dd>{{ $booking ? $rupiah($biayaPenginapan) : 'Belum ada' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-b border-gray-100 pb-5">
                        <div>
                            <p class="text-xs text-gray-500">Jumlah aktivitas</p>
                            <p class="mt-0.5 text-base font-bold text-gray-900">{{ $jumlahTerjadwal }} tempat direncanakan
                            </p>
                        </div>
                        <span class="rounded-full bg-hijau-muda px-3 py-1 text-xs font-semibold text-hijau">
                            {{ $perjalanan->jumlah_hari }} hari
                        </span>
                    </div>

                    {{-- Catatan --}}
                    <form method="POST" action="{{ route('perjalanan.itinerary.catatan', $perjalanan) }}"
                        class="mt-5">
                        @csrf
                        @method('PUT')
                        <label for="catatan" class="mb-2 flex items-center gap-2 text-sm font-bold text-gray-900">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                            Catatan perjalanan
                        </label>
                        <textarea id="catatan" name="catatan" rows="4" maxlength="2000"
                            placeholder="Tambahkan pengingat, daftar barang, atau hal penting lainnya..."
                            class="w-full resize-y rounded-xl border border-gray-200 bg-white p-3 text-sm placeholder:text-gray-400 focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">{{ old('catatan', $itinerary->catatan) }}</textarea>
                        <button type="submit"
                            class="mt-2 h-10 w-full rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Simpan catatan
                        </button>
                    </form>
                </section>

                {{-- Simpan itinerary --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-5">
                    @if ($perjalanan->status === 'tersimpan')
                        <p class="flex items-center gap-2 text-sm font-semibold text-hijau">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            Itinerary sudah disimpan
                        </p>
                        <p class="mt-1 text-xs text-gray-500">Perubahan jadwal selanjutnya tetap tersimpan otomatis.</p>
                    @else
                        <p class="text-sm font-semibold text-gray-900">Status: Draft</p>
                        <p class="mt-1 text-xs text-gray-500">Simpan itinerary agar muncul sebagai perjalanan tersimpan.
                        </p>
                        <form method="POST" action="{{ route('perjalanan.itinerary.simpan', $perjalanan) }}"
                            class="mt-3">
                            @csrf
                            <button type="submit"
                                class="h-11 w-full rounded-xl bg-terakota text-sm font-semibold text-white hover:bg-terakota-tua">
                                Simpan itinerary
                            </button>
                        </form>
                    @endif
                </section>
            </aside>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (function() {
            const zona = document.querySelectorAll('ul[data-zona]');
            if (!zona.length) return;

            const status = document.getElementById('status-proses');
            let diseret = null;
            let zonaAwal = null;
            let posisiAwal = null;

            function posisiDi(ul, li) {
                return Array.from(ul.querySelectorAll('li[data-item]')).indexOf(li) + 1;
            }

            document.addEventListener('dragstart', function(e) {
                const li = e.target.closest ? e.target.closest('li[data-item]') : null;
                if (!li) return;
                diseret = li;
                zonaAwal = li.closest('ul[data-zona]');
                posisiAwal = posisiDi(zonaAwal, li);
                li.classList.add('opacity-50');
                e.dataTransfer.effectAllowed = 'move';
            });

            zona.forEach(function(ul) {
                ul.addEventListener('dragover', function(e) {
                    if (!diseret) return;
                    e.preventDefault();
                    ul.querySelectorAll('[data-kosong]').forEach(function(k) {
                        k.classList.add('hidden');
                    });

                    const lain = Array.from(ul.querySelectorAll('li[data-item]')).filter(function(x) {
                        return x !== diseret;
                    });
                    const setelah = lain.find(function(li) {
                        const k = li.getBoundingClientRect();
                        return e.clientY < k.top + k.height / 2;
                    });
                    if (setelah) ul.insertBefore(diseret, setelah);
                    else ul.appendChild(diseret);
                });
            });

            document.addEventListener('dragend', function() {
                if (!diseret) return;
                const li = diseret;
                li.classList.remove('opacity-50');
                diseret = null;

                const tujuan = li.closest('ul[data-zona]');
                if (!tujuan) return;
                const posisi = posisiDi(tujuan, li);

                if (tujuan === zonaAwal && posisi === posisiAwal) return; // tidak berubah

                status.classList.remove('hidden');
                status.textContent = 'Menghitung ulang jadwal…';

                fetch(@json(route('perjalanan.itinerary.pindah', $perjalanan)), {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        item_id: parseInt(li.dataset.item, 10),
                        hari_ke: parseInt(tujuan.dataset.zona, 10), // 0 = belum terjadwal
                        posisi: posisi
                    })
                }).then(function(r) {
                    if (!r.ok) throw new Error();
                    window.location.reload(); // jadwal dihitung ulang di server (R6.6)
                }).catch(function() {
                    status.textContent = 'Gagal menyimpan, muat ulang halaman';
                    status.className =
                        'rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-800';
                });
            });
        })();
    </script>
@endpush
