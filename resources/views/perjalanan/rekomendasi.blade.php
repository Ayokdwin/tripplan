@extends('layouts.app')

@section('judul', 'Rekomendasi perjalanan | TripPlan')

@section('konten')
    @php
        $rupiah = fn($n) => $n > 0 ? 'Rp' . number_format($n, 0, ',', '.') : 'Gratis';

        // Bangun URL halaman ini dengan mengubah sebagian parameter query.
        $url = function (array $ubah) use ($perjalanan) {
            $q = array_filter(array_merge(request()->query(), $ubah), fn($v) => $v !== null && $v !== '');

            return route('perjalanan.rekomendasi', $perjalanan) . ($q ? '?' . http_build_query($q) : '');
        };

        $chipAktif = 'border-hijau bg-hijau-muda font-semibold text-hijau';
        $chipBiasa = 'border-gray-300 bg-white text-gray-600 hover:border-gray-400';
    @endphp

    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Rekomendasi perjalanan Anda</h1>
        <p class="mt-2 text-sm text-gray-500">
            Destinasi di {{ $perjalanan->kota->nama_kota }} sesuai minat dan anggaran tiket Anda.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first() }}</div>
    @endif

    {{-- ===== Filter dan urutan ===== --}}
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ $url(['minat' => null]) }}"
                class="inline-flex h-10 items-center rounded-full border px-5 text-sm transition {{ $minatAktif === null ? $chipAktif : $chipBiasa }}">
                Semua pilihan
            </a>

            @foreach ($minatPerjalanan as $m)
                <a href="{{ $url(['minat' => $m]) }}"
                    class="inline-flex h-10 items-center rounded-full border px-5 text-sm transition {{ $minatAktif === $m ? $chipAktif : $chipBiasa }}">
                    {{ $m }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('perjalanan.rekomendasi', $perjalanan) }}"
            class="flex items-center gap-2 text-sm text-gray-500">
            @if ($minatAktif)
                <input type="hidden" name="minat" value="{{ $minatAktif }}">
            @endif
            @if ($abaikanHarga)
                <input type="hidden" name="tanpa_harga" value="1">
            @endif

            <label for="urut">Urutkan:</label>
            <select id="urut" name="urut" onchange="this.form.submit()"
                class="rounded-lg border border-gray-200 bg-white py-2 pl-3 pr-8 text-sm text-gray-800 focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">
                <option value="rating" @selected($urut === 'rating')>Rating tertinggi</option>
                <option value="harga" @selected($urut === 'harga')>Harga tiket terendah</option>
                <option value="nama" @selected($urut === 'nama')>Nama A–Z</option>
            </select>
        </form>
    </div>

    @if ($abaikanHarga && $perjalanan->batas_harga_tiket !== null)
        <p class="mt-4 text-xs text-gray-500">
            Batas harga tiket ({{ $rupiah($perjalanan->batas_harga_tiket) }}) sedang diabaikan.
            <a href="{{ $url(['tanpa_harga' => null]) }}" class="font-semibold text-terakota hover:underline">Terapkan
                kembali</a>
        </p>
    @endif

    {{-- ===== Hasil ===== --}}
    @if ($rekomendasi->isEmpty())
        {{-- R3.3: tidak ada hasil, beri saran melonggarkan filter --}}
        <div class="mt-6 rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
            <p class="text-lg font-bold text-gray-900">Belum ada destinasi yang cocok</p>
            <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                Coba longgarkan filter agar lebih banyak pilihan muncul.
            </p>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                @if ($minatAktif)
                    <a href="{{ $url(['minat' => null]) }}"
                        class="inline-flex h-11 items-center rounded-xl border border-gray-200 bg-white px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Tampilkan semua minat
                    </a>
                @endif

                @if (!$abaikanHarga && $perjalanan->batas_harga_tiket !== null)
                    <a href="{{ $url(['tanpa_harga' => 1]) }}"
                        class="inline-flex h-11 items-center rounded-xl bg-terakota px-5 text-sm font-semibold text-white hover:bg-terakota-tua">
                        Abaikan batas harga tiket
                    </a>
                @endif

                <a href="{{ route('perjalanan.tempat', $perjalanan) }}"
                    class="inline-flex h-11 items-center rounded-xl border border-gray-200 bg-white px-5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cari tempat sendiri
                </a>
            </div>
        </div>
    @else
        <p class="mt-5 text-xs text-gray-500">{{ $rekomendasi->count() }} destinasi ditemukan</p>

        <div class="mt-3 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($rekomendasi as $d)
                @php $sudah = in_array($d->id, $terpilih, true); @endphp

                <article class="flex flex-col overflow-hidden rounded-2xl bg-white">
                    <img src="{{ asset($d->foto ?? 'images/placeholder.jpg') }}" alt="{{ $d->nama }}"
                        class="h-[190px] w-full object-cover">

                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-lg font-bold tracking-tight text-gray-900">{{ $d->nama }}</h2>
                        <p class="mt-1 text-xs text-gray-500">{{ $d->kategori }}</p>

                        <dl class="mt-4 grid grid-cols-2 gap-4">
                            <div>
                                <dt class="text-[11px] text-gray-500">Harga tiket</dt>
                                <dd class="mt-1 text-sm font-bold text-hijau">{{ $rupiah($d->harga_tiket) }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-gray-500">Penilaian</dt>
                                <dd class="mt-1 text-sm font-bold text-gray-900">&#9733; {{ number_format($d->rating, 1) }}
                                    / 5</dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex flex-col gap-2">
                            <a href="{{ Route::has('destinasi.show') ? route('destinasi.show', $d) : '#' }}"
                                class="flex h-11 items-center rounded-xl border border-gray-200 px-4 text-sm font-semibold text-gray-800 hover:bg-gray-50">
                                Lihat detail destinasi
                            </a>

                            @if ($sudah)
                                <span
                                    class="flex h-11 items-center justify-center gap-2 rounded-xl bg-hijau-muda text-sm font-semibold text-hijau">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                    Sudah ditambahkan
                                </span>
                            @else
                                <form method="POST" action="{{ route('perjalanan.tempat.tambah', $perjalanan) }}">
                                    @csrf
                                    <input type="hidden" name="destinasi_id" value="{{ $d->id }}">
                                    <button type="submit"
                                        class="flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-terakota text-sm font-semibold text-white hover:bg-terakota-tua">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                            <path d="M12 5v14M5 12h14" />
                                        </svg>
                                        Tambah ke perjalanan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- ===== Penutup ===== --}}
    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
        <p class="text-xs text-gray-500">
            Rekomendasi berdasarkan kota, tanggal, minat, dan anggaran tiket pilihan Anda.
        </p>

        @if (count($terpilih) > 0)
            <a href="{{ route('perjalanan.tempat', $perjalanan) }}"
                class="inline-flex h-11 items-center gap-2 rounded-xl bg-hijau px-5 text-sm font-semibold text-white hover:opacity-90">
                Lanjut ke tempat kunjungan ({{ count($terpilih) }})
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        @endif
    </div>
@endsection
