@extends('layouts.app')

@section('judul', 'Preferensi perjalanan | TripPlan')

@section('konten')
    @php
        $semuaMinat = array_keys(config('minat'));
        $minatDipilih = (array) old('minat', []);
        $kotaDipilih = old('kota_id', $awal['kota_id']);
        $tanggal = old('tanggal_mulai', $awal['tanggal_mulai']);
        $hari = (int) old('jumlah_hari', $awal['jumlah_hari']);
        $harga = old('batas_harga_tiket');
    @endphp

    <div>
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">Rencanakan perjalanan Anda</h1>
        <p class="mt-2 text-sm text-gray-500">
            Ceritakan minat Anda. Kami akan menemukan destinasi sesuai gaya perjalanan Anda.
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            Periksa kembali isian yang ditandai merah.
        </div>
    @endif

    <form method="POST" action="{{ route('perjalanan.simpan') }}" id="form-preferensi" novalidate
        class="mt-8 grid items-start gap-6 lg:grid-cols-[1fr_484px]">
        @csrf

        {{-- ===== Kartu kiri: formulir ===== --}}
        <section class="rounded-2xl bg-white p-8">
            <h2 class="text-xl font-bold tracking-tight text-gray-900">Preferensi perjalanan Anda</h2>
            <p class="mt-1 text-xs text-gray-500">Lengkapi isian untuk rekomendasi yang sesuai</p>

            <div class="mt-7 grid gap-5 sm:grid-cols-2">

                {{-- Kota tujuan --}}
                <div>
                    <label for="kota_id" class="mb-1.5 block text-xs font-semibold text-gray-800">Kota tujuan</label>
                    <div class="relative">
                        <select id="kota_id" name="kota_id" required @class([
                            'h-12 w-full appearance-none rounded-xl border bg-white pl-3 pr-9 text-sm focus:outline-none focus:ring-2',
                            'border-red-600 focus:ring-red-600/20' => $errors->has('kota_id'),
                            'border-gray-200 focus:border-terakota focus:ring-terakota/20' => !$errors->has(
                                'kota_id'),
                        ])>
                            @foreach ($kota as $k)
                                <option value="{{ $k->id }}" data-nama="{{ $k->nama_kota }}"
                                    @selected((int) $kotaDipilih === $k->id) @disabled($k->jumlah_destinasi === 0)>
                                    {{ $k->nama_kota }}{{ $k->jumlah_destinasi === 0 ? ' (belum tersedia)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                    @error('kota_id')
                        <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal mulai --}}
                <div>
                    <label for="tanggal_mulai" class="mb-1.5 block text-xs font-semibold text-gray-800">Tanggal
                        mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" required min="{{ now()->toDateString() }}"
                        value="{{ $tanggal }}" @class([
                            'h-12 w-full rounded-xl border bg-white px-3 text-sm focus:outline-none focus:ring-2',
                            'border-red-600 focus:ring-red-600/20' => $errors->has('tanggal_mulai'),
                            'border-gray-200 focus:border-terakota focus:ring-terakota/20' => !$errors->has(
                                'tanggal_mulai'),
                        ])>
                    @error('tanggal_mulai')
                        <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Durasi --}}
                <div>
                    <label for="jumlah_hari" class="mb-1.5 block text-xs font-semibold text-gray-800">Durasi
                        perjalanan</label>
                    <div class="relative">
                        <select id="jumlah_hari" name="jumlah_hari" required @class([
                            'h-12 w-full appearance-none rounded-xl border bg-white pl-3 pr-9 text-sm focus:outline-none focus:ring-2',
                            'border-red-600 focus:ring-red-600/20' => $errors->has('jumlah_hari'),
                            'border-gray-200 focus:border-terakota focus:ring-terakota/20' => !$errors->has(
                                'jumlah_hari'),
                        ])>
                            @for ($i = 1; $i <= 7; $i++)
                                <option value="{{ $i }}" @selected($hari === $i)>{{ $i }} hari
                                </option>
                            @endfor
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                    @error('jumlah_hari')
                        <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
                    @else
                        <p class="mt-1.5 text-xs text-gray-500">Pilih durasi 1–7 hari.</p>
                    @enderror
                </div>

                {{-- Harga tiket maksimal --}}
                <div>
                    <label for="batas_harga_tiket" class="mb-1.5 block text-xs font-semibold text-gray-800">Harga tiket
                        maksimal</label>
                    <div class="relative">
                        <span
                            class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">Rp</span>
                        <input type="number" id="batas_harga_tiket" name="batas_harga_tiket" min="0" step="1000"
                            inputmode="numeric" placeholder="100000" value="{{ $harga }}"
                            @class([
                                'h-12 w-full rounded-xl border bg-white pl-10 pr-3 text-sm focus:outline-none focus:ring-2',
                                'border-red-600 focus:ring-red-600/20' => $errors->has('batas_harga_tiket'),
                                'border-gray-200 focus:border-terakota focus:ring-terakota/20' => !$errors->has(
                                    'batas_harga_tiket'),
                            ])>
                    </div>
                    @error('batas_harga_tiket')
                        <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
                    @else
                        <p class="mt-1.5 text-xs text-gray-500">Kosongkan bila tidak ada batas.</p>
                    @enderror
                </div>
            </div>

            {{-- Minat --}}
            <fieldset class="mt-6">
                <legend class="mb-3 text-xs font-semibold text-gray-800">Pengalaman apa yang Anda sukai?</legend>
                <div class="flex flex-wrap gap-3">
                    @foreach ($semuaMinat as $m)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="minat[]" value="{{ $m }}" class="peer sr-only"
                                @checked(in_array($m, $minatDipilih, true))>
                            <span
                                class="inline-flex h-10 items-center rounded-full border border-gray-300 bg-white px-5 text-sm text-gray-600 transition
                                     peer-checked:border-hijau peer-checked:bg-hijau-muda peer-checked:font-semibold peer-checked:text-hijau
                                     peer-focus-visible:ring-2 peer-focus-visible:ring-terakota">
                                {{ $m }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('minat')
                    <p class="mt-2 text-xs text-red-700">{{ $message }}</p>
                @enderror
                @error('minat.*')
                    <p class="mt-2 text-xs text-red-700">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-gray-500">Tidak memilih apa pun berarti semua jenis destinasi ditampilkan.</p>
            </fieldset>

            <div class="mt-8 border-t border-gray-200 pt-5">
                <p class="text-xs text-gray-500">Preferensi dapat diubah kapan saja melalui perencana perjalanan.</p>
                <button type="submit"
                    class="mt-4 h-12 rounded-xl bg-terakota px-10 text-sm font-semibold text-white hover:bg-terakota-tua">
                    Cari destinasi
                </button>
            </div>
        </section>

        {{-- ===== Kartu kanan: ringkasan langsung ===== --}}
        <aside class="rounded-2xl bg-white p-8 lg:sticky lg:top-24">
            <h2 class="text-xl font-bold tracking-tight text-gray-900">Ringkasan perjalanan Anda</h2>
            <p class="mt-1 text-xs text-gray-500">Ringkasan sebelum mulai menjelajah</p>

            <div class="mt-6 rounded-2xl bg-hijau-muda p-6">
                <p id="ringkas-kota" class="text-2xl font-extrabold tracking-tight text-hijau">—</p>
                <p id="ringkas-tanggal" class="mt-3 text-sm font-medium text-gray-800">Pilih tanggal mulai</p>
                <p id="ringkas-hari" class="mt-3 text-sm text-gray-500">—</p>
            </div>

            <div class="mt-6">
                <p class="text-xs font-semibold text-gray-800">Minat Anda</p>
                <div id="ringkas-minat" class="mt-3 flex flex-wrap gap-2"></div>
            </div>

            <div class="mt-6">
                <p class="text-xs font-semibold text-gray-800">Anggaran tiket</p>
                <p id="ringkas-harga" class="mt-2 text-2xl font-extrabold tracking-tight text-hijau">Tanpa batas</p>
            </div>

            <p class="mt-6 text-xs text-gray-500">Rekomendasi menggunakan data destinasi yang tersedia di TripPlan.</p>
        </aside>
    </form>
@endsection

@push('scripts')
    <script>
        (function() {
            const kota = document.getElementById('kota_id');
            const tanggal = document.getElementById('tanggal_mulai');
            const hari = document.getElementById('jumlah_hari');
            const harga = document.getElementById('batas_harga_tiket');
            const minat = document.querySelectorAll('input[name="minat[]"]');

            const elKota = document.getElementById('ringkas-kota');
            const elTanggal = document.getElementById('ringkas-tanggal');
            const elHari = document.getElementById('ringkas-hari');
            const elMinat = document.getElementById('ringkas-minat');
            const elHarga = document.getElementById('ringkas-harga');

            function bulan(d) {
                return d.toLocaleDateString('id-ID', {
                    month: 'short'
                });
            }

            function penuh(d) {
                return d.getDate() + ' ' + bulan(d) + ' ' + d.getFullYear();
            }

            function rentang(mulai, jumlah) {
                const akhir = new Date(mulai.getTime());
                akhir.setDate(akhir.getDate() + jumlah - 1);

                if (jumlah === 1) return penuh(mulai);
                if (mulai.getMonth() === akhir.getMonth() && mulai.getFullYear() === akhir.getFullYear()) {
                    return mulai.getDate() + '–' + akhir.getDate() + ' ' + bulan(akhir) + ' ' + akhir.getFullYear();
                }
                return mulai.getDate() + ' ' + bulan(mulai) + '–' + penuh(akhir);
            }

            function perbarui() {
                const opsi = kota.options[kota.selectedIndex];
                elKota.textContent = opsi ? opsi.dataset.nama : '—';

                const jumlah = parseInt(hari.value, 10) || 1;
                elHari.textContent = jumlah + ' hari';

                if (tanggal.value) {
                    const [y, m, d] = tanggal.value.split('-').map(Number);
                    elTanggal.textContent = rentang(new Date(y, m - 1, d), jumlah);
                } else {
                    elTanggal.textContent = 'Pilih tanggal mulai';
                }

                elMinat.innerHTML = '';
                const dipilih = Array.from(minat).filter(function(c) {
                    return c.checked;
                });
                if (dipilih.length === 0) {
                    const p = document.createElement('p');
                    p.className = 'text-sm text-gray-500';
                    p.textContent = 'Semua jenis destinasi';
                    elMinat.appendChild(p);
                } else {
                    dipilih.forEach(function(c) {
                        const s = document.createElement('span');
                        s.className =
                            'inline-flex h-9 items-center rounded-full border border-hijau bg-hijau-muda px-4 text-xs font-semibold text-hijau';
                        s.textContent = c.value;
                        elMinat.appendChild(s);
                    });
                }

                const nilai = parseInt(harga.value, 10);
                elHarga.textContent = isNaN(nilai) ?
                    'Tanpa batas' :
                    'Maksimal Rp' + nilai.toLocaleString('id-ID');
            }

            [kota, tanggal, hari, harga].forEach(function(el) {
                el.addEventListener('input', perbarui);
                el.addEventListener('change', perbarui);
            });
            minat.forEach(function(c) {
                c.addEventListener('change', perbarui);
            });

            perbarui();
        })();
    </script>
@endpush
