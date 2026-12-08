# CourtEase — Sistem Booking Lapangan Futsal & Badminton

**CourtEase** adalah aplikasi web berbasis **Laravel 12 (MVC)** dengan identitas desain *Modern Sports-Tech Platform* untuk pemesanan lapangan futsal dan badminton secara online, dilengkapi manajemen tarif dinamis, jadwal pemeliharaan lapangan, pencegahan jadwal bentrok berbasis transaksi database, verifikasi pembayaran manual, serta dashboard & laporan analitik.

---

## Fitur Utama

### Pelanggan
- **Landing Page & Katalog Lapangan**: Eksplorasi lapangan futsal & badminton lengkap dengan fasilitas dan rentang tarif.
- **Kalender Ketersediaan Real-Time**: Pengecekan slot per jam (`Tersedia`, `Terpesan`, `Pemeliharaan`, `Lewat`) beserta estimasi tarif otomatis.
- **Sistem Booking Anti-Bentrok**: Validasi backend di dalam `DB::transaction()` dengan `lockForUpdate()` agar satu lapangan tidak dapat dipesan ganda pada waktu yang bertabrakan.
- **Tarif Dinamis & Snapshot**: Perhitungan otomatis per jam berdasarkan hari biasa/akhir pekan dan jam normal/peak hour, tersimpan sebagai snapshot pada `booking_price_details`.
- **Pembayaran Manual & Riwayat**: Informasi rekening transfer, unggah bukti pembayaran (JPG/PNG/WEBP/PDF), pelacakan status verifikasi, dan pembatalan sesuai batas waktu.

### Admin
- **Dashboard Analitik**: KPI real-time (total lapangan, booking hari ini, antrian pembayaran & verifikasi, total pendapatan), grafik pendapatan 7 hari (Chart.js), lapangan terpopuler, dan aktivitas terbaru.
- **Manajemen Lapangan & Kategori**: CRUD lapangan, kategori olahraga, foto lapangan, fasilitas, dan jam operasional 7 hari.
- **Pengaturan Tarif Dinamis**: Aturan tarif fleksibel berdasarkan hari (`weekday`/`weekend`/`all`), rentang jam, dan prioritas.
- **Jadwal Pemeliharaan**: Pemblokiran slot untuk perawatan lapangan yang langsung muncul pada kalender ketersediaan pelanggan.
- **Verifikasi Pembayaran & Booking**: Pratinjau bukti transfer, persetujuan/penolakan dengan alasan, penyelesaian sesi, dan pembatalan booking.
- **Laporan & Ekspor**: Filter periode, jenis olahraga, lapangan, dan status; grafik tren pendapatan; cetak PDF/Print; serta ekspor CSV (Excel-compatible).

---

## Kebutuhan Sistem

- **PHP** >= 8.2
- **Composer**
- **MySQL / MariaDB**
- **Ekstensi PHP**: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`

---

## Panduan Instalasi

1. **Clone repositori**
   ```bash
   git clone <url-repositori-github> courtease
   cd courtease
   ```

2. **Instal dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database MySQL/MariaDB di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=courtease
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Pastikan database `courtease` sudah dibuat di MySQL/MariaDB.

5. **Buat symlink storage, jalankan migrasi dan seeder**
   ```bash
   php artisan storage:link
   php artisan migrate --seed
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

---

## Akun Demo (Pengembangan & Pengujian)

| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Admin CourtEase | `admin@courtease.id` | `password` |
| **Pelanggan** | Rizky Pratama | `rizky@courtease.id` | `password` |
| **Pelanggan** | Nadia Putri | `nadia@courtease.id` | `password` |
| **Pelanggan** | Fajar Nugroho | `fajar@courtease.id` | `password` |

---

## Pengujian Otomatis

Jalankan seluruh suite pengujian fungsional dengan perintah:

```bash
php artisan test
```
