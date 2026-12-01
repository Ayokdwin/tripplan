# TripPlan

Aplikasi web perencana perjalanan wisata. Pengguna memilih kota tujuan, jumlah hari, dan minat, lalu sistem menyusun rencana harian otomatis berdasarkan jarak dan jam buka destinasi. Pengguna juga dapat mencari penginapan dan mengajukan booking simulasi.

Proyek Capstone mata kuliah Perancangan Sistem Informasi (PSI), UTDI 2026.

## Fitur

**Pengguna**
- Daftar, masuk, keluar, dan kelola profil (nama, email, kata sandi)
- Jelajahi destinasi dengan pencarian, filter kategori, dan pengurutan
- Buat perjalanan: pilih kota, tanggal mulai, durasi 1–7 hari, minat, dan batas harga tiket
- Rekomendasi destinasi berdasarkan minat, lalu pilih tempat kunjungan
- Susun itinerary otomatis (maksimal 4 destinasi per hari), dengan peta Leaflet dan OpenStreetMap
- Atur ulang manual: pindah destinasi antarhari, hapus, dan beri catatan
- Cari penginapan di kota tujuan, urut dari yang terdekat ke tempat kunjungan
- Ajukan booking penginapan (simulasi) dan pantau statusnya
- Hari menginap yang sudah dikonfirmasi ditandai pada rencana harian

**Admin**
- Ringkasan: statistik, aktivitas terbaru, dan peringatan kelengkapan data
- Kelola data kota, destinasi, penginapan, dan tipe kamar
- Impor destinasi dari CSV dengan laporan baris berhasil dan gagal
- Tinjau pengajuan booking dan ubah statusnya

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa dan kerangka kerja | PHP 8.4, Laravel 13 |
| Basis data | MySQL |
| Tampilan | Blade, Tailwind CSS 4, JavaScript |
| Peta | Leaflet dan OpenStreetMap |
| Pembangun aset | Vite |

## Prasyarat

- PHP 8.4 atau lebih baru, dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`
- Composer 2
- Node.js 20 atau lebih baru, dan npm
- MySQL 8 (atau MariaDB setara)
- [Opsional] Laragon (Windows) yang sudah menyediakan semuanya

## Instalasi

```bash
# 1. Ambil kode
git clone [URL-REPOSITORI] tripplan
cd tripplan

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan lingkungan
cp .env.example .env
php artisan key:generate
```

Buat basis data kosong bernama `tripplan` di MySQL, lalu sunting `.env`:

```env
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tripplan
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
# 4. Buat tabel dan isi data contoh
php artisan migrate:fresh --seed

# 5. Tautkan folder unggahan
php artisan storage:link

# 6. Bangun aset dan jalankan
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Saat pengembangan, jalankan `npm run dev` pada terminal terpisah agar perubahan tampilan langsung terlihat.

Bila memakai Laragon, letakkan proyek di `C:\laragon\www\tripplan` lalu buka `http://tripplan.test`.

## Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@tripplan.test` | `password` |
| Pengguna | `nadia@contoh.id` | `password` |

Data contoh mencakup 4 kota (Yogyakarta, Denpasar, Bandung, Lombok), 28 destinasi, 10 penginapan beserta tipe kamar, dan satu perjalanan demo "Akhir pekan di Yogyakarta". Lombok sengaja dibiarkan tanpa destinasi untuk menguji peringatan kelengkapan data.

## Cara mencoba

1. Masuk sebagai Nadia, lalu buka **Perjalanan saya** untuk melihat perjalanan demo.
2. Buat perjalanan baru dari Beranda: pilih kota, tanggal, durasi, dan minat.
3. Pilih tempat kunjungan, lalu klik **Buat itinerary**.
4. Buka tab **Penginapan & booking**, pilih penginapan dan kamar, lalu ajukan booking.
5. Masuk sebagai admin, buka **Pengajuan booking**, dan ubah status menjadi Dikonfirmasi.
6. Kembali sebagai Nadia: rencana harian menandai hari menginap.

### Contoh berkas impor CSV

Unduh dari halaman admin **Impor CSV**, atau gunakan format berikut (baris pertama wajib):

```csv
name,city,category,latitude,longitude,ticket_price,opening_hours,visit_duration,rating
Candi Ratu Boko,Yogyakarta,Sejarah,-7.7700,110.4890,40000,08:00-17:00,90,4.5
```

## Algoritma penyusunan itinerary

- Jarak antartempat dihitung dengan rumus Haversine, dikalikan 1,3 sebagai pendekatan jarak jalan.
- Waktu tempuh dihitung pada kecepatan rata-rata 30 km/jam.
- Rute dibentuk dengan pendekatan tetangga terdekat, lalu dibagi merata ke tiap hari.
- Setiap hari berisi maksimal 4 destinasi, dimulai pukul 08.00 dan selesai paling lambat pukul 18.00, diurutkan menurut jam buka.
- Destinasi yang tidak muat dicoba ditempatkan di hari lain, bila gagal ditandai **belum terjadwal**.
- Parameter dapat diubah di `config/itinerary.php`. Pemetaan minat ke kategori ada di `config/minat.php`.

## Aturan bisnis utama

- Hanya pengguna yang sudah masuk dapat membuat perjalanan.
- Satu perjalanan hanya untuk satu kota, dengan durasi 1–7 hari.
- Pengguna hanya dapat melihat dan mengubah data miliknya sendiri.
- Status booking: menunggu, dikonfirmasi, ditolak, dibatalkan. Admin mengubah status. Pengguna hanya dapat membatalkan pengajuan yang masih menunggu.
- Booking hanya simulasi, tanpa pembayaran.
- Kota yang masih memiliki destinasi atau penginapan tidak dapat dihapus.
- Halaman admin hanya dapat dibuka oleh admin. Pengguna biasa mendapat halaman "Akses ditolak".

## Struktur penting

```
app/
├── Http/Controllers/        controller pengguna
│   └── Admin/               controller admin
├── Http/Middleware/EnsureAdmin.php
├── Models/
└── Services/
    ├── DistanceService.php          jarak dan waktu tempuh
    ├── ItineraryService.php         penyusunan itinerary
    └── DestinasiImportService.php   impor CSV
config/
├── itinerary.php            parameter algoritma
└── minat.php                pemetaan minat ke kategori
database/
├── migrations/
└── seeders/
public/images/               gambar statis
resources/views/
├── admin/                   halaman admin
├── layouts/                 app, auth, admin
└── ...                      halaman pengguna
routes/web.php
```

## Pengujian

Pengujian dilakukan manual berdasarkan skenario pada dokumen pengujian [lokasi dokumen, mis. `docs/pengujian.md`]. Kebutuhan fungsional F1–F8 diuji satu per satu, dengan bukti berupa tangkapan layar di [lokasi, mis. `docs/screenshot/`].

Pemeriksaan cepat dari terminal:

```bash
php artisan route:list          # daftar rute
php artisan migrate:fresh --seed # reset data contoh
```

## Pemecahan masalah

| Masalah | Penyelesaian |
|---|---|
| Tampilan tanpa gaya | Jalankan `npm run build` atau `npm run dev` |
| Gambar unggahan tidak tampil | Jalankan `php artisan storage:link` |
| Perubahan tampilan atau rute tidak terbaca | `php artisan view:clear` dan `php artisan route:clear` |
| Tidak dapat masuk dengan akun demo | Jalankan ulang `php artisan migrate:fresh --seed` |
| Galat koneksi basis data | Periksa `DB_*` pada `.env` dan pastikan MySQL berjalan |

## Konvensi Git

Pesan commit memakai awalan:

- `feat:` fitur baru
- `fix:` perbaikan galat
- `docs:` dokumentasi
- `refactor:` perapian kode tanpa mengubah perilaku

Contoh: `feat: tambah impor destinasi dari CSV`.

## Tim

| Nama | NIM | Peran |
|---|---|---|
| Ahdan Abde Rifai | 245610028 | [...] |
| Ayok Dwi Nugroho | 245610040 | [...] |

Dosen pengampu: Robby Cokro Buwono.

## Catatan

- Seluruh fitur booking adalah simulasi dan tidak terhubung ke penyedia penginapan mana pun.
- Data destinasi dan penginapan pada seeder adalah data contoh untuk keperluan tugas.
- Peta memakai tile OpenStreetMap, sehingga membutuhkan koneksi internet.
