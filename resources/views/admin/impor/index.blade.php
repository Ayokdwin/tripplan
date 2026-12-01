@extends('layouts.admin')

@section('judul', 'Impor CSV | TripPlan')

@section('konten')
    @php
        $keterangan = [
            'name' => ['Nama destinasi', 'Candi Ratu Boko'],
            'city' => ['Nama kota, harus sudah ada di Data kota', 'Yogyakarta'],
            'category' => ['Kategori destinasi', 'Sejarah'],
            'latitude' => ['Garis lintang, -90 sampai 90', '-7.7700'],
            'longitude' => ['Garis bujur, -180 sampai 180', '110.4890'],
            'ticket_price' => ['Harga tiket dalam rupiah, 0 bila gratis', '40000'],
            'opening_hours' => ['Jam buka-tutup, format JJ:MM-JJ:MM', '08:00-17:00'],
            'visit_duration' => ['Durasi kunjungan dalam menit, 5 sampai 720', '90'],
            'rating' => ['Rating 0 sampai 5', '4.5'],
        ];
        $tampilMaks = 200;
    @endphp

    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Impor CSV</h1>
        <p class="mt-2 text-sm text-gray-500">Tambahkan banyak destinasi sekaligus dari berkas CSV.</p>
    </div>

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[420px_1fr]">
        {{-- Unggah --}}
        <section class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-bold tracking-tight text-gray-900">Unggah berkas</h2>
            <p class="mt-1 text-xs text-gray-500">Format .csv, UTF-8, maksimal 2 MB dan
                {{ number_format($maks, 0, ',', '.') }} baris data.</p>

            @if ($errors->has('berkas'))
                <div class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                    {{ $errors->first('berkas') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.impor.store') }}" enctype="multipart/form-data" class="mt-5"
                id="form-impor">
                @csrf
                <label for="berkas" class="mb-1.5 block text-xs font-semibold text-gray-800">Berkas CSV</label>
                <input type="file" id="berkas" name="berkas" accept=".csv,text/csv,text/plain" required
                    class="block w-full text-sm text-gray-600 file:mr-4 file:h-11 file:rounded-xl file:border-0 file:bg-hijau-muda file:px-5 file:text-sm file:font-semibold file:text-hijau">

                <button type="submit" id="tombol-impor"
                    class="mt-5 h-12 w-full rounded-xl bg-terakota text-sm font-semibold text-white hover:bg-terakota-tua disabled:cursor-wait disabled:opacity-70">
                    Impor destinasi
                </button>
            </form>

            <a href="{{ route('admin.impor.contoh') }}"
                class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-hijau hover:underline">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v12m0 0-4-4m4 4 4-4M4 17v3h16v-3" />
                </svg>
                Unduh berkas contoh
            </a>
        </section>

        {{-- Format --}}
        <section class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-bold tracking-tight text-gray-900">Format kolom</h2>
            <p class="mt-1 text-xs text-gray-500">Baris pertama harus berisi nama kolom berikut. Semua kolom wajib diisi.
            </p>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[480px] text-left text-xs">
                    <thead>
                        <tr class="bg-krem text-gray-500">
                            <th class="rounded-l-lg px-3 py-2.5 font-semibold">Kolom</th>
                            <th class="px-3 py-2.5 font-semibold">Keterangan</th>
                            <th class="rounded-r-lg px-3 py-2.5 font-semibold">Contoh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($kolom as $k)
                            <tr>
                                <td class="px-3 py-2.5 font-mono font-semibold text-gray-900">{{ $k }}</td>
                                <td class="px-3 py-2.5 text-gray-600">{{ $keterangan[$k][0] }}</td>
                                <td class="px-3 py-2.5 font-mono text-gray-500">{{ $keterangan[$k][1] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-4 rounded-xl bg-hijau-muda px-4 py-3 text-xs leading-relaxed text-hijau">
                Pemisah kolom koma (,) atau titik koma (;) dikenali otomatis. Destinasi yang sudah ada
                (nama dan kota sama) dilewati dan dilaporkan sebagai gagal.
            </p>
        </section>
    </div>

    {{-- Hasil --}}
    @if ($hasil)
        @php $gagal = count($hasil['gagal']); @endphp

        <section class="mt-6 rounded-2xl bg-white p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold tracking-tight text-gray-900">Hasil impor</h2>
                @if ($berkas)
                    <p class="text-xs text-gray-500">{{ $berkas }}</p>
                @endif
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl bg-krem p-5">
                    <p class="text-xs text-gray-500">Total baris</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900">{{ $hasil['total'] }}</p>
                </div>
                <div class="rounded-xl bg-hijau-muda p-5">
                    <p class="text-xs text-hijau">Berhasil</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-hijau">{{ $hasil['berhasil'] }}</p>
                </div>
                <div class="rounded-xl {{ $gagal ? 'bg-red-50' : 'bg-krem' }} p-5">
                    <p class="text-xs {{ $gagal ? 'text-red-700' : 'text-gray-500' }}">Gagal</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight {{ $gagal ? 'text-red-700' : 'text-gray-900' }}">
                        {{ $gagal }}</p>
                </div>
            </div>

            @if ($hasil['total'] === 0)
                <p class="mt-5 rounded-xl bg-krem px-4 py-4 text-sm text-gray-600">Berkas tidak memiliki baris data.</p>
            @elseif ($gagal === 0)
                <p class="mt-5 rounded-xl bg-hijau-muda px-4 py-4 text-sm font-medium text-hijau">
                    Semua baris berhasil diimpor.
                    <a href="{{ route('destinasi.index') }}" class="font-semibold underline">Lihat daftar
                        destinasi</a>
                </p>
            @else
                <h3 class="mt-6 text-sm font-bold text-gray-900">Baris yang gagal</h3>
                <p class="mt-1 text-xs text-gray-500">
                    Perbaiki baris berikut pada berkas, lalu impor ulang. Baris yang sudah berhasil akan dilewati sebagai
                    duplikat.
                </p>

                <div class="mt-3 overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-xs">
                        <thead>
                            <tr class="bg-krem text-gray-500">
                                <th class="w-20 rounded-l-lg px-3 py-2.5 font-semibold">Baris</th>
                                <th class="w-56 px-3 py-2.5 font-semibold">Destinasi</th>
                                <th class="rounded-r-lg px-3 py-2.5 font-semibold">Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach (array_slice($hasil['gagal'], 0, $tampilMaks) as $g)
                                <tr class="align-top">
                                    <td class="px-3 py-3 font-semibold text-gray-900">{{ $g['baris'] }}</td>
                                    <td class="px-3 py-3 text-gray-800">{{ $g['nama'] }}</td>
                                    <td class="px-3 py-3 text-red-700">{{ $g['alasan'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($gagal > $tampilMaks)
                    <p class="mt-3 text-xs text-gray-500">Menampilkan {{ $tampilMaks }} dari {{ $gagal }} baris
                        gagal.</p>
                @endif
            @endif
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        document.getElementById('form-impor').addEventListener('submit', function() {
            const tombol = document.getElementById('tombol-impor');
            tombol.disabled = true;
            tombol.textContent = 'Memproses...';
        });
    </script>
@endpush
