# CourtEase — Sistem Booking Lapangan Futsal & Badminton

**CourtEase** adalah aplikasi web berbasis **Laravel 12 (MVC)** dengan identitas desain _Modern Sports-Tech Platform_ untuk pemesanan lapangan futsal dan badminton secara online, dilengkapi manajemen tarif dinamis, jadwal pemeliharaan lapangan, pencegahan jadwal bentrok berbasis transaksi database, verifikasi pembayaran manual, serta dashboard dan laporan analitik.

## Identitas Proyek

- **Nama:** Refa Yudistira
- **Kelas:** 07TPLP023
- **Program Studi:** S1 Teknik Informatika, Universitas Pamulang
- **Mata Kuliah:** Pemrograman Web 2 (22TIF0433)
- **Dosen Pengampu:** Jaka Sutresna, S.Kom., M.Kom.

## Teknologi yang Digunakan

- **Backend:** PHP >= 8.2, Laravel 12 (MVC)
- **Database:** MySQL / MariaDB
- **Frontend & Visualisasi:** Laravel Blade, Vite, Chart.js
- **Pengujian & Version Control:** PHPUnit, Git & GitHub

## Fitur Utama

### Pelanggan

- **Landing Page & Katalog Lapangan:** Eksplorasi lapangan futsal dan badminton lengkap dengan fasilitas dan rentang tarif.
- **Kalender Ketersediaan Real-Time:** Pengecekan slot per jam (`Tersedia`, `Terpesan`, `Pemeliharaan`, `Lewat`) beserta estimasi tarif otomatis.
- **Sistem Booking Anti-Bentrok:** Validasi backend di dalam `DB::transaction()` dengan `lockForUpdate()` agar satu lapangan tidak dapat dipesan ganda pada waktu yang bertabrakan.
- **Tarif Dinamis & Snapshot:** Perhitungan otomatis per jam berdasarkan hari biasa/akhir pekan dan jam normal/peak hour, tersimpan sebagai snapshot pada `booking_price_details`.
- **Pembayaran Manual & Riwayat:** Informasi rekening transfer, unggah bukti pembayaran (`JPG`, `PNG`, `WEBP`, `PDF`) ke penyimpanan privat, akses bukti melalui route yang memeriksa hak akses, pelacakan status verifikasi, dan pembatalan sesuai batas waktu.

### Admin

- **Dashboard Analitik:** KPI real-time (total lapangan, booking hari ini, antrian pembayaran & verifikasi, total pendapatan), grafik pendapatan 7 hari (Chart.js), lapangan terpopuler, dan aktivitas terbaru.
- **Manajemen Lapangan & Kategori:** CRUD lapangan, kategori olahraga, foto lapangan, fasilitas, dan jam operasional 7 hari.
- **Pengaturan Tarif Dinamis:** Aturan tarif fleksibel berdasarkan hari (`weekday`/`weekend`/`all`), rentang jam, dan prioritas.
- **Jadwal Pemeliharaan:** Pemblokiran slot untuk perawatan lapangan yang langsung muncul pada kalender ketersediaan pelanggan.
- **Verifikasi Pembayaran & Booking:** Pratinjau bukti transfer, persetujuan/penolakan dengan alasan, penyelesaian sesi, dan pembatalan booking.
- **Laporan & Ekspor:** Filter periode, jenis olahraga, lapangan, dan status; grafik tren pendapatan; cetak PDF/Print; serta ekspor CSV (Excel-compatible).

## Kebutuhan Sistem

- **PHP** >= 8.2
- **Composer**
- **MySQL / MariaDB**
- **Node.js dan npm** (untuk membangun aset frontend)
- **Ekstensi PHP:** `pdo_mysql`, `pdo_sqlite` (untuk pengujian), `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `dom`, `xml`, `xmlwriter`, `ctype`, `json`

## Panduan Instalasi

1. **Clone repositori**

    ```bash
    git clone https://github.com/refayudistira/07TPLP023_RefaYudistira_Sistem-Booking-Lapangan-Futsal-Badminton.git
    cd 07TPLP023_RefaYudistira_Sistem-Booking-Lapangan-Futsal-Badminton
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

    _(Jika menggunakan Windows Command Prompt/PowerShell, gunakan `copy .env.example .env`)._

4. **Konfigurasi Database MySQL/MariaDB di `.env`**

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=courtease
    DB_USERNAME=root
    DB_PASSWORD=
    ```

    Pastikan database `courtease` sudah dibuat di MySQL/MariaDB dan ekstensi PHP pada bagian Kebutuhan Sistem aktif (termasuk `dom`, `mbstring`, dan `xmlwriter` agar PHPUnit dapat berjalan).

5. **Buat symlink storage, jalankan migrasi dan seeder**

    ```bash
    php artisan storage:link
    php artisan migrate --seed
    ```

6. **Instal dan bangun aset frontend**

    ```bash
    npm install
    npm run build
    ```

7. **Jalankan server lokal**
    ```bash
    php artisan serve
    ```
    Buka `[http://127.0.0.1:8000](http://127.0.0.1:8000)` di browser. Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` pada terminal terpisah.

## Akun Demo (Pengembangan & Pengujian)

| Role          | Nama            | Email                | Password   |
| :------------ | :-------------- | :------------------- | :--------- |
| **Admin**     | Admin CourtEase | `admin@courtease.id` | `password` |
| **Pelanggan** | Rizky Pratama   | `rizky@courtease.id` | `password` |
| **Pelanggan** | Nadia Putri     | `nadia@courtease.id` | `password` |
| **Pelanggan** | Fajar Nugroho   | `fajar@courtease.id` | `password` |

## Keamanan Bukti Pembayaran

Bukti pembayaran disimpan pada disk privat Laravel (`storage/app/private/payment-proofs`) dan tidak dipublikasikan melalui `public/storage`. File hanya dapat ditampilkan melalui route admin atau route pelanggan yang memeriksa kepemilikan booking.

Untuk instalasi lama yang sebelumnya menyimpan bukti di `storage/app/public/payment-proofs`, periksa dahulu dengan `php artisan courtease:migrate-payment-proofs --dry-run`, lalu jalankan `php artisan courtease:migrate-payment-proofs` untuk memindahkan file lama ke penyimpanan privat. Perintah ini menghapus salinan publik hanya setelah salinan privat berhasil diverifikasi.

## Pengujian Otomatis

Jalankan seluruh suite pengujian fungsional dengan perintah:

```bash
php artisan test
```

## Berkas Pengumpulan

Sertakan seluruh source code Laravel, migration/seeder, `composer.json`, `composer.lock`, `package.json`, `.env.example`, dan README ini. Jangan sertakan file `.env`, folder `vendor/`, `node_modules/`, atau file cache/log hasil pengembangan. Buat file `.env` baru dari `.env.example` pada komputer penerima.
