@extends('layouts.app')

@section('judul', $perjalanan->judul . ' - TripPlan')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('konten')
    @php
        $mulai = $perjalanan->tanggal_mulai;
        $selesai = $mulai->copy()->addDays($perjalanan->jumlah_hari - 1);
        $rentang =
            $mulai->month === $selesai->month
                ? $mulai->translatedFormat('j') . '–' . $selesai->translatedFormat('j M Y')
                : $mulai->translatedFormat('j M') . '–' . $selesai->translatedFormat('j M Y');

        $titik = $tempat
            ->map(
                fn($d) => [
                    'id' => $d->id,
                    'nama' => $d->nama,
                    'lat' => (float) $d->latitude,
                    'lng' => (float) $d->longitude,
                ],
            )
            ->values();
    @endphp

    {{-- ===== Judul + status simpan ===== --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $perjalanan->judul }}</h1>
            <p class="mt-2 text-sm text-gray-500">{{ $rentang }}, {{ $perjalanan->jumlah_hari }} hari</p>
        </div>

        <span id="status-simpan" class="rounded-full bg-hijau-muda px-3 py-1 text-xs font-semibold text-hijau" role="status">
            Semua perubahan tersimpan
        </span>
    </div>

    @include('perjalanan._tab', ['aktif' => 'tempat'])

    @if (session('status'))
        <div class="mt-5 rounded-xl bg-hijau-muda px-4 py-3 text-sm font-medium text-hijau" role="status">
            {{ session('status') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[570px_1fr]">

        {{-- ===== Panel kiri: daftar tempat ===== --}}
        <section class="rounded-2xl border border-gray-200 bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold tracking-tight text-gray-900">Tempat kunjungan</h2>
                <span id="jumlah-tempat" class="rounded-full bg-hijau-muda px-3 py-1 text-xs font-semibold text-hijau">
                    {{ $tempat->count() }} tempat
                </span>
            </div>

            {{-- Tambah tempat --}}
            <form id="form-tambah" method="POST" action="{{ route('perjalanan.tempat.tambah', $perjalanan) }}"
                class="mt-5">
                @csrf
                <input type="hidden" name="destinasi_id" id="destinasi-id">

                <label for="cari-tempat" class="mb-1.5 block text-xs font-semibold text-gray-800">Tambah tempat</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="text" id="cari-tempat" autocomplete="off"
                        placeholder="Cari tempat di {{ $perjalanan->kota->nama_kota }}"
                        class="h-12 w-full rounded-xl border border-gray-200 bg-white pl-11 pr-4 text-sm focus:border-terakota focus:outline-none focus:ring-2 focus:ring-terakota/20">

                    <ul id="hasil-cari"
                        class="absolute z-20 mt-1 hidden max-h-60 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-lg">
                        @forelse ($kandidat as $k)
                            <li>
                                <button type="button" data-id="{{ $k->id }}" data-nama="{{ $k->nama }}"
                                    class="flex w-full items-center gap-3 px-3 py-2 text-left hover:bg-gray-50">
                                    <img src="{{ asset($k->foto ?? 'images/placeholder.jpg') }}" alt=""
                                        class="h-9 w-9 rounded-lg object-cover">
                                    <span>
                                        <span class="block text-sm font-medium text-gray-900">{{ $k->nama }}</span>
                                        <span class="block text-xs text-gray-500">{{ $k->kategori }}</span>
                                    </span>
                                </button>
                            </li>
                        @empty
                            <li class="px-4 py-3 text-sm text-gray-500">Semua destinasi sudah ditambahkan.</li>
                        @endforelse
                        <li id="tidak-ada" class="hidden px-4 py-3 text-sm text-gray-500">Tempat tidak ditemukan.</li>
                    </ul>
                </div>
            </form>

            {{-- Daftar tempat --}}
            @if ($tempat->isEmpty())
                <div class="mt-5 rounded-xl border border-dashed border-gray-300 px-4 py-10 text-center">
                    <p class="text-sm font-semibold text-gray-800">Belum ada tempat kunjungan</p>
                    <p class="mt-1 text-xs text-gray-500">Cari tempat di atas, atau pilih dari
                        <a href="{{ Route::has('destinasi.index') ? route('destinasi.index') : '#' }}"
                            class="font-semibold text-terakota hover:underline">rekomendasi destinasi</a>.
                    </p>
                </div>
            @endif

            <ul id="daftar-tempat" class="mt-5 space-y-3">
                @foreach ($tempat as $d)
                    <li data-id="{{ $d->id }}" draggable="true"
                        class="flex cursor-grab items-center gap-3 rounded-xl border border-gray-200 bg-white p-2 pr-3 active:cursor-grabbing">

                        <span class="px-1 text-gray-400" aria-hidden="true" title="Geser untuk mengatur">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                <circle cx="9" cy="6" r="1.5" />
                                <circle cx="15" cy="6" r="1.5" />
                                <circle cx="9" cy="12" r="1.5" />
                                <circle cx="15" cy="12" r="1.5" />
                                <circle cx="9" cy="18" r="1.5" />
                                <circle cx="15" cy="18" r="1.5" />
                            </svg>
                        </span>

                        <div class="relative h-[60px] w-[60px] shrink-0 overflow-hidden rounded-lg">
                            <img src="{{ asset($d->foto ?? 'images/placeholder.jpg') }}" alt="{{ $d->nama }}"
                                class="h-full w-full object-cover" draggable="false">
                            <span data-nomor
                                class="absolute left-0 top-0 flex h-5 w-5 items-center justify-center rounded-br-lg bg-terakota text-[11px] font-bold text-white">
                                {{ $loop->iteration }}
                            </span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-gray-900">{{ $d->nama }}</p>
                            <p class="truncate text-xs text-gray-500">{{ $d->kategori }}, geser untuk mengatur</p>
                        </div>

                        @php
                            $tujuanMaps =
                                $d->latitude !== null && $d->longitude !== null
                                    ? $d->latitude . ',' . $d->longitude
                                    : $d->nama;
                        @endphp
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($tujuanMaps) }}"
                            target="_blank" rel="noopener noreferrer" draggable="false"
                            class="rounded-lg p-2 text-hijau hover:bg-hijau-muda"
                            title="Buka rute ke {{ $d->nama }} di Google Maps"
                            aria-label="Buka rute ke {{ $d->nama }} di Google Maps">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21" />
                                <line x1="9" x2="9" y1="3" y2="18" />
                                <line x1="15" x2="15" y1="6" y2="21" />
                            </svg>
                        </a>

                        <a href="{{ Route::has('perjalanan.rencana') ? route('perjalanan.rencana', $perjalanan) : '#' }}"
                            class="rounded-lg p-2 text-terakota hover:bg-orange-50" title="Susun di rencana harian"
                            aria-label="Susun {{ $d->nama }} di rencana harian">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M8 2v4M16 2v4" />
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M3 10h18M12 13v6M9 16h6" />
                            </svg>
                        </a>

                        <form method="POST" action="{{ route('perjalanan.tempat.hapus', [$perjalanan, $d]) }}"
                            onsubmit="return confirm('Hapus {{ addslashes($d->nama) }} dari perjalanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-700"
                                title="Hapus dari perjalanan" aria-label="Hapus {{ $d->nama }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6" />
                                </svg>
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <p class="mt-5 flex items-start gap-2 text-xs text-gray-500">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 16v-4M12 8h.01" />
                </svg>
                Tambahkan ke rencana harian untuk menentukan hari dan waktu kunjungan.
            </p>
        </section>

        {{-- ===== Panel kanan: peta ===== --}}
        <section class="relative z-0 overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div id="peta" class="h-[420px] w-full lg:h-[610px]" role="img"
                aria-label="Peta tempat kunjungan {{ $perjalanan->kota->nama_kota }}"> </div>

            @if ($tempat->isEmpty())
                <div class="pointer-events-none absolute inset-0 z-[500] flex items-center justify-center bg-white/70">
                    <p class="rounded-xl bg-white px-4 py-3 text-sm font-medium text-gray-600 shadow">
                        Tambahkan tempat untuk melihatnya di peta.
                    </p>
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        (function() {
            // ---------- Data ----------
            const titik = @json($titik);
            const peta = L.map('peta', {
                zoomControl: false
            }).setView(
                [{{ $perjalanan->kota->latitude ?? -7.79 }}, {{ $perjalanan->kota->longitude ?? 110.37 }}], 12
            );
            L.control.zoom({
                position: 'bottomright'
            }).addTo(peta);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(peta);

            const lapisan = L.layerGroup().addTo(peta);
            const lapisanRute = L.layerGroup().addTo(peta);
            const daftar = document.getElementById('daftar-tempat');
            let pengontrolRute = null;

            function gambarRute(koordinat) {
                if (pengontrolRute) {
                    pengontrolRute.abort();
                }
                lapisanRute.clearLayers();

                if (koordinat.length < 2) return;

                pengontrolRute = new AbortController();
                const titikRute = koordinat.map(function(k) {
                    return k[1] + ',' + k[0];
                }).join(';');

                fetch('https://router.project-osrm.org/route/v1/driving/' + titikRute + '?overview=full&geometries=geojson', {
                    signal: pengontrolRute.signal
                })
                    .then(function(res) {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(function(data) {
                        if (!data.routes || !data.routes[0] || !data.routes[0].geometry) {
                            throw new Error('Rute tidak ditemukan');
                        }
                        L.geoJSON(data.routes[0].geometry, {
                            style: {
                                color: '#C95240',
                                weight: 4,
                                opacity: 0.85
                            }
                        }).addTo(lapisanRute);
                    })
                    .catch(function(err) {
                        if (err.name === 'AbortError') return;
                        // Fallback ke garis lurus jika layanan routing gagal atau offline.
                        L.polyline(koordinat, {
                            color: '#C95240',
                            weight: 2,
                            dashArray: '6 6'
                        }).addTo(lapisanRute);
                    });
            }

            // ---------- Gambar penanda + garis ----------
            function gambarPeta(urutanId) {
                lapisan.clearLayers();
                const koordinat = [];

                urutanId.forEach(function(id, i) {
                    const t = titik.find(function(x) {
                        return x.id === id;
                    });
                    if (!t || isNaN(t.lat) || isNaN(t.lng)) return;

                    const ikon = L.divIcon({
                        className: '',
                        iconAnchor: [14, 14],
                        html: '<div class="flex items-center gap-1.5 whitespace-nowrap">' +
                            '<span class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-white bg-terakota text-xs font-bold text-white shadow">' +
                            (i + 1) + '</span>' +
                            '<span class="rounded-md bg-white px-2 py-0.5 text-xs font-semibold text-gray-800 shadow">' +
                            t.nama.replace(/</g, '&lt;') + '</span>' +
                            '</div>'
                    });
                    L.marker([t.lat, t.lng], {
                        icon: ikon
                    }).addTo(lapisan);
                    koordinat.push([t.lat, t.lng]);
                });

                gambarRute(koordinat);
                if (koordinat.length) {
                    peta.fitBounds(L.latLngBounds(koordinat), {
                        padding: [60, 60],
                        maxZoom: 15
                    });
                }
            }

            function urutanSekarang() {
                return Array.from(daftar.querySelectorAll('li[data-id]')).map(function(li) {
                    return parseInt(li.dataset.id, 10);
                });
            }
            gambarPeta(urutanSekarang());

            // ---------- Indikator simpan ----------
            const status = document.getElementById('status-simpan');

            function setStatus(teks, galat) {
                status.textContent = teks;
                status.className = 'rounded-full px-3 py-1 text-xs font-semibold ' +
                    (galat ? 'bg-red-50 text-red-800' : 'bg-hijau-muda text-hijau');
            }

            // ---------- Geser untuk mengatur urutan ----------
            let sedangDiseret = null;

            daftar.addEventListener('dragstart', function(e) {
                sedangDiseret = e.target.closest('li[data-id]');
                if (!sedangDiseret) return;
                sedangDiseret.classList.add('opacity-50');
                e.dataTransfer.effectAllowed = 'move';
            });

            daftar.addEventListener('dragover', function(e) {
                e.preventDefault();
                if (!sedangDiseret) return;
                const lainnya = Array.from(daftar.querySelectorAll('li[data-id]:not(.opacity-50)'));
                const setelah = lainnya.find(function(li) {
                    const kotak = li.getBoundingClientRect();
                    return e.clientY < kotak.top + kotak.height / 2;
                });
                if (setelah) daftar.insertBefore(sedangDiseret, setelah);
                else daftar.appendChild(sedangDiseret);
            });

            daftar.addEventListener('dragend', function() {
                if (!sedangDiseret) return;
                sedangDiseret.classList.remove('opacity-50');
                sedangDiseret = null;

                daftar.querySelectorAll('[data-nomor]').forEach(function(el, i) {
                    el.textContent = i + 1;
                });

                const urutan = urutanSekarang();
                gambarPeta(urutan);
                setStatus('Menyimpan…', false);

                fetch(@json(route('perjalanan.tempat.urutan', $perjalanan)), {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        urutan: urutan
                    })
                }).then(function(r) {
                    if (!r.ok) throw new Error();
                    setStatus('Semua perubahan tersimpan', false);
                }).catch(function() {
                    setStatus('Gagal menyimpan, coba lagi', true);
                });
            });

            // ---------- Cari dan tambah tempat ----------
            const input = document.getElementById('cari-tempat');
            const hasil = document.getElementById('hasil-cari');
            const tidakAda = document.getElementById('tidak-ada');
            const idTersembunyi = document.getElementById('destinasi-id');

            input.addEventListener('focus', function() {
                hasil.classList.remove('hidden');
            });
            input.addEventListener('input', function() {
                const kata = input.value.trim().toLowerCase();
                let cocok = 0;
                hasil.querySelectorAll('button[data-nama]').forEach(function(b) {
                    const tampil = b.dataset.nama.toLowerCase().includes(kata);
                    b.parentElement.classList.toggle('hidden', !tampil);
                    if (tampil) cocok++;
                });
                tidakAda.classList.toggle('hidden', cocok > 0);
            });
            hasil.addEventListener('click', function(e) {
                const b = e.target.closest('button[data-id]');
                if (!b) return;
                idTersembunyi.value = b.dataset.id;
                document.getElementById('form-tambah').submit();
            });
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#form-tambah')) hasil.classList.add('hidden');
            });
        })();
    </script>
@endpush
