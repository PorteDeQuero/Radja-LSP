<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Lapangan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@badminton.test'],
            ['name' => 'Administrator', 'phone' => '081234567890', 'password' => 'password', 'role' => 'admin', 'account_status' => 'approved'],
        );
        User::updateOrCreate(
            ['email' => 'penyewa@badminton.test'],
            ['name' => 'Penyewa Demo', 'phone' => '081234567891', 'password' => 'password', 'role' => 'penyewa', 'account_status' => 'approved'],
        );

        Lapangan::updateOrCreate(
            ['nama_lapangan' => 'Lapangan Garuda'],
            ['jenis_lantai' => 'Karpet Vinyl', 'harga_per_jam' => 75000, 'deskripsi' => 'Lapangan indoor nyaman dengan pencahayaan LED.', 'is_active' => true],
        );
        Lapangan::updateOrCreate(
            ['nama_lapangan' => 'Lapangan Rajawali'],
            ['jenis_lantai' => 'Karpet Sintetis', 'harga_per_jam' => 85000, 'deskripsi' => 'Area bermain luas dan fasilitas ruang tunggu.', 'is_active' => true],
        );
        $announcement = Announcement::query()
            ->whereIn('judul', ['Selamat datang di Raket Badminton', 'Selamat datang di Sportify'])
            ->first() ?? new Announcement;

        $announcement->fill([
            'user_id' => $admin->id,
            'judul' => 'Selamat datang di Sportify',
            'isi' => 'Pesan lapangan favorit Anda secara online. Pastikan akun sudah disetujui sebelum melakukan booking.',
            'media_type' => null,
            'is_published' => true,
        ])->save();
    }
}
