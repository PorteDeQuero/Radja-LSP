# Sportify — Penyewaan Lapangan Badminton

Aplikasi web untuk melihat lapangan dan pengumuman klub, mengajukan booking, mengirim konfirmasi pembayaran, serta mengelola operasional penyewaan melalui panel admin.

## Fitur

### Pengunjung dan penyewa

- Melihat lapangan aktif dan pengumuman yang telah diterbitkan.
- Membuat akun penyewa; akun baru menunggu persetujuan admin.
- Melihat status akun dan riwayat booking.
- Memilih lapangan, tanggal, dan jam booking. Durasi minimum adalah satu jam.
- Mengirim konfirmasi pembayaran melalui transfer bank, QRIS, atau tunai. Bukti gambar wajib untuk transfer bank dan QRIS.
- Melihat daftar lapangan dan pengumuman dengan pagination. Beranda menampilkan maksimal 2 lapangan dan 6 pengumuman per halaman; halaman pengumuman penyewa menampilkan 6 pengumuman per halaman.

### Admin

- Menyetujui atau menolak akun penyewa, booking, dan pembayaran.
- Mengelola lapangan, harga, foto, status aktif, serta diskon dengan waktu kedaluwarsa.
- Mengelola pengumuman teks, gambar, dan video.
- Melihat ringkasan aktivitas booking dan pendapatan terverifikasi.

Booking yang waktunya bertabrakan dengan booking lain yang telah disetujui tidak dapat disetujui. Harga booking dihitung berdasarkan harga per jam dan durasi, termasuk diskon lapangan yang sedang berlaku.

## Teknologi dan dependensi

| Bagian | Teknologi |
|---|---|
| Backend | PHP `^8.3`, Laravel `^13.17` |
| Database | MySQL atau MariaDB |
| Tampilan | Blade, Tailwind CSS `^4` |
| Build frontend | Node.js/npm, Vite `^8`, Laravel Vite Plugin `^3` |
| Testing | PHPUnit `^12.5`, Faker |

Dependensi PHP utama dikelola melalui `composer.json` dan `composer.lock`. Dependensi frontend dikelola melalui `package.json` dan `package-lock.json`. Laravel Tinker tersedia untuk kebutuhan pengembangan.

### Kebutuhan sistem

- PHP 8.3 atau lebih baru dengan ekstensi `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo_mysql`, `session`, `tokenizer`, dan `xml` aktif.
- Composer 2.
- Node.js dan npm yang kompatibel dengan Vite 8.
- MySQL atau MariaDB yang dapat diakses aplikasi.
- Hak tulis PHP untuk direktori `storage` dan `bootstrap/cache`.

Pastikan ekstensi database aktif di PHP CLI:

```bash
php -m
```

Output harus memuat `PDO` dan `pdo_mysql`.

## Instalasi lokal

Langkah berikut menggunakan shell Linux/macOS. Jalankan perintah dari direktori aplikasi `RadjaLSP/penyewaan-badminton`.

1. Pasang dependensi PHP dan frontend:

   ```bash
   composer install
   npm install
   ```

2. Buat file konfigurasi lokal:

   ```bash
   cp .env.example .env
   ```

3. Buat database MySQL/MariaDB. Contoh berikut membuat database aplikasi dan database khusus test; ganti password contoh sebelum digunakan:

   ```sql
   CREATE DATABASE badminton_lsp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE badminton_lsp_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'badminton_app'@'127.0.0.1' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';
   GRANT ALL PRIVILEGES ON badminton_lsp.* TO 'badminton_app'@'127.0.0.1';
   GRANT ALL PRIVILEGES ON badminton_lsp_test.* TO 'badminton_app'@'127.0.0.1';
   ```

   Jika database atau akun database sudah tersedia, langkah SQL ini dapat dilewati.

4. Atur koneksi database di `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=badminton_lsp
   DB_USERNAME=badminton_app
   DB_PASSWORD=GANTI_DENGAN_PASSWORD_KUAT
   ```

5. Siapkan aplikasi dan data awal:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

   `migrate --seed` menjalankan migrasi tanpa menghapus tabel yang sudah ada. Untuk mereset database pengembangan secara sengaja, gunakan `php artisan migrate:fresh --seed`; perintah ini menghapus seluruh tabel sebelum membuat ulang database.

6. Jalankan server pengembangan dengan batas upload yang sesuai:

   ```bash
   (cd public && php \
     -d upload_max_filesize=25M \
     -d post_max_size=30M \
     -d memory_limit=512M \
     -S 127.0.0.1:8000 \
     ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php)
   ```

   Buka `http://127.0.0.1:8000`. Tekan `Ctrl+C` pada terminal server untuk menghentikannya.

### Konfigurasi upload

Validasi aplikasi membatasi foto lapangan dan bukti pembayaran hingga 5 MB, serta media pengumuman hingga 20 MB. Media pengumuman yang didukung adalah JPG, JPEG, PNG, WebP, MP4, WebM, dan MOV.

File `public/.user.ini` menetapkan `upload_max_filesize=25M`, `post_max_size=30M`, dan `memory_limit=512M` untuk server PHP-FPM/FastCGI. Jika menggunakan server web lain, sesuaikan juga konfigurasi PHP dan batas ukuran request pada server tersebut. Untuk server pengembangan di atas, gunakan perintah PHP langsung; opsi `-d` pada proses `php artisan serve` tidak otomatis diteruskan ke proses server turunannya.

File yang diunggah disimpan di `storage/app/public` dan disajikan melalui symbolic link `public/storage`. Pastikan direktori `storage` dapat ditulis oleh proses PHP.

## Menjalankan test

Test suite menggunakan database `badminton_lsp_test` yang dikonfigurasi di `phpunit.xml`. Buat database tersebut terlebih dahulu dan pastikan kredensial database yang digunakan oleh test memiliki akses; jika perlu, atur kredensial test di `.env.testing`. Jangan arahkan test ke database yang berisi data penting karena test dapat mengubah skemanya.

```bash
php artisan test --compact
```

Untuk mem-build ulang aset frontend setelah perubahan:

```bash
npm run build
```

## Struktur data

Data utama aplikasi terdiri dari pengguna, lapangan, booking, pembayaran, dan pengumuman. Tabel `cache` dan `jobs` juga dibuat oleh migrasi Laravel.

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    LAPANGANS ||--o{ BOOKINGS : dipesan
    BOOKINGS ||--o| PAYMENTS : dibayar
    USERS ||--o{ ANNOUNCEMENTS : menerbitkan
    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string role
        string account_status
    }
    LAPANGANS {
        bigint id PK
        string nama_lapangan
        string jenis_lantai
        decimal harga_per_jam
        string foto_path
        boolean is_active
        integer diskon_persen
        timestamp diskon_berakhir_at
    }
    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint lapangan_id FK
        date tanggal
        time jam_mulai
        time jam_selesai
        decimal total_harga
        string status
        text catatan_admin
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        string metode_pembayaran
        decimal jumlah_bayar
        string bukti_transfer_path
        string status
        timestamp verified_at
    }
    ANNOUNCEMENTS {
        bigint id PK
        bigint user_id FK
        string judul
        text isi
        string media_path
        string media_type
        boolean is_published
    }
```

## Akun demo

Seeder membuat satu akun admin dan satu akun penyewa yang sudah disetujui:

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@badminton.test` | `password` |
| Penyewa | `penyewa@badminton.test` | `password` |

Akun tersebut hanya untuk pengembangan lokal. Ganti atau nonaktifkan kredensial demo sebelum aplikasi digunakan di lingkungan yang dapat diakses publik.

Data awal juga mencakup dua lapangan dan satu pengumuman. Untuk mengisi atau memperbarui data seeder tanpa menghapus data lain, jalankan:

```bash
php artisan db:seed
```

## Diagram use case

![Diagram Use Case Sistem Penyewaan Lapangan Badminton](docs/use-case-diagram.png)

- [Versi SVG](docs/use-case-diagram.svg)
- [Sumber PlantUML](docs/use-case-diagram.puml)
