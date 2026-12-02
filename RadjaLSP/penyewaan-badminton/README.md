# Sportify — Penyewaan Lapangan Badminton

Aplikasi web untuk pendaftaran penyewa, booking lapangan, verifikasi jadwal dan pembayaran, serta publikasi informasi klub.

## Diagram use case

![Diagram Use Case Sistem Penyewaan Lapangan Badminton](docs/use-case-diagram.png)

Versi SVG dapat dilihat pada [docs/use-case-diagram.svg](docs/use-case-diagram.svg), sedangkan versi PlantUML tersedia pada [docs/use-case-diagram.puml](docs/use-case-diagram.puml).

```mermaid
flowchart LR
  Guest((Pengunjung))
  Renter((Penyewa))
  Admin((Admin))

  subgraph System[Sistem Penyewaan Lapangan Badminton]
    direction TB
    A1[Melihat halaman utama]
    A2[Melihat daftar lapangan]
    A3[Melihat pengumuman]
    A4[Registrasi]
    A5[Login]
    A6[Logout]

    R1[Melihat status akun]
    R2[Melihat dashboard penyewa]
    R3[Melihat riwayat booking]
    R4[Memilih lapangan dan jadwal]
    R5[Mengajukan booking]
    R6[Konfirmasi pembayaran]

    D1[Melihat dashboard admin]
    D2[Memverifikasi akun penyewa]
    D3[Memverifikasi booking]
    D4[Memverifikasi pembayaran]
    D5[Mengelola lapangan dan diskon]
    D6[Mengelola pengumuman]
  end

  Guest --> A1
  Guest --> A4
  Guest --> A5
  A1 --> A2
  A1 --> A3

  Renter --> A5
  Renter --> A6
  Renter --> R1
  Renter --> R2
  Renter --> R3
  Renter --> R4
  Renter --> R5
  Renter --> R6

  Admin --> A5
  Admin --> A6
  Admin --> D1
  Admin --> D2
  Admin --> D3
  Admin --> D4
  Admin --> D5
  Admin --> D6
```

## Teknologi

- PHP 8.3+ dan Laravel 13
- MySQL/MariaDB
- Blade, Tailwind CSS 4, Vite 8
- Eloquent ORM dan Laravel public storage

## Skema database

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

## Instalasi dan konfigurasi (Linux)

Pastikan PHP 8.3+ dengan ekstensi `pdo_mysql` aktif, Composer, Node.js/npm, dan MySQL/MariaDB tersedia. Dari direktori proyek:

1. `composer install`
2. `npm install`
3. Aktifkan ekstensi PDO MySQL untuk PHP CLI (misalnya `extension=pdo_mysql` pada `php.ini` atau file konfigurasi tambahan PHP), lalu pastikan `php -m` menampilkan `PDO` dan `pdo_mysql`.
4. Buat database MySQL `badminton_lsp` dan database test terpisah `badminton_lsp_test`. Jika akun aplikasi belum tersedia, jalankan perintah berikut sebagai administrator MySQL; ganti password contoh sebelum digunakan:

   ```sql
   CREATE DATABASE badminton_lsp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE badminton_lsp_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'badminton_app'@'127.0.0.1' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';
   GRANT ALL PRIVILEGES ON badminton_lsp.* TO 'badminton_app'@'127.0.0.1';
   GRANT ALL PRIVILEGES ON badminton_lsp_test.* TO 'badminton_app'@'127.0.0.1';
   ```

5. Salin `.env.example` menjadi `.env` bila belum ada, lalu atur:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=badminton_lsp`
   - `DB_USERNAME=badminton_app` dan `DB_PASSWORD` sesuai user MySQL yang dibuat.
6. Jalankan `php artisan key:generate`.
7. Jalankan `php artisan migrate:fresh --seed`.
8. Jalankan `php artisan storage:link`.
9. Bangun aset dengan `npm run build`.
10. Jalankan server pengembangan PHP langsung dari direktori proyek menggunakan `(cd public && php -d upload_max_filesize=25M -d post_max_size=30M -d memory_limit=512M -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php)`, lalu buka `http://127.0.0.1:8000`.

Test suite menggunakan MySQL `badminton_lsp_test` (bukan database aplikasi) karena test melakukan refresh skema.

Folder `storage/app/public` berisi foto lapangan, media pengumuman, dan bukti pembayaran yang diunggah. Jalankan server dengan akses tulis ke `storage` dan `bootstrap/cache`.

Batas upload PHP disetel ke 25 MB per file, 30 MB per request, dan memori 512 MB di `public/.user.ini` untuk server PHP-FPM/FastCGI. Untuk server pengembangan, gunakan perintah langsung di langkah 10 agar opsi PHP berlaku pada proses yang menangani request; `php artisan serve` menjalankan proses server terpisah yang tidak mewarisi opsi `-d`. Konfigurasi ini mencakup batas media pengumuman aplikasi sebesar 20 MB dan mencegah renderer error kehabisan memori saat menangani request upload yang terlalu besar.

## Alur aplikasi

- Penyewa mendaftar; akun baru berstatus `pending` dan harus disetujui admin sebelum booking.
- Booking menghitung tarif dari durasi. Booking hanya dapat disetujui jika tidak bertabrakan dengan booking lain yang sudah `approved` pada lapangan dan tanggal yang sama.
- Pembayaran dapat dikonfirmasi untuk booking yang disetujui; penyewa mengunggah bukti berupa gambar.
- Admin mengelola akun penyewa, persetujuan booking/pembayaran, lapangan, dan pengumuman gambar/video.
- Beranda menampilkan lapangan aktif dua per halaman dan pengumuman enam per halaman. Halaman pengumuman penyewa juga menampilkan enam pengumuman per halaman. Pagination diperbarui tanpa memuat ulang seluruh halaman dan mempertahankan posisi scroll.

## Antarmuka dan animasi

Antarmuka menggunakan Tailwind CSS dengan kartu translucent/glass, latar gradien, navigasi responsif, serta fokus keyboard yang jelas. GIF rally badminton lokal di `public/images/badminton-rally.gif` dipakai pada hero dan keadaan akun/daftar kosong, sehingga tidak memerlukan layanan gambar eksternal.

## Akun uji coba

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@badminton.test` | `password` |
| Penyewa | `penyewa@badminton.test` | `password` |

Seed database dengan `php artisan db:seed` untuk membuat kedua akun, dua lapangan awal, dan satu pengumuman.
