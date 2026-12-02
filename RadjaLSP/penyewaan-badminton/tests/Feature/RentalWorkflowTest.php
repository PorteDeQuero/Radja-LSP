<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_registration_waits_for_admin_approval(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Penyewa Baru',
            'email' => 'baru@example.test',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('penyewa.status'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@example.test',
            'role' => 'penyewa',
            'account_status' => 'pending',
        ]);
        $this->get(route('penyewa.bookings.create'))->assertRedirect(route('penyewa.status'));
    }

    public function test_approved_tenant_can_book_and_total_is_calculated_from_duration(): void
    {
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Uji',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 75000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($tenant)->post(route('penyewa.bookings.store'), [
            'lapangan_id' => $court->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:30',
        ]);

        $response->assertRedirect(route('penyewa.bookings.index'));
        $this->assertDatabaseHas('bookings', [
            'user_id' => $tenant->id,
            'lapangan_id' => $court->id,
            'total_harga' => 187500,
            'status' => 'pending',
        ]);
    }

    public function test_approved_tenant_can_view_interactive_booking_page(): void
    {
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Interaktif',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 80000,
            'is_active' => true,
        ]);

        $this->actingAs($tenant)
            ->get(route('penyewa.bookings.create', ['lapangan' => $court->id]))
            ->assertOk()
            ->assertSee('Lapangan Interaktif')
            ->assertSee('Ringkasan booking');
    }

    public function test_admin_cannot_approve_overlapping_approved_bookings(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Uji',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 75000,
            'is_active' => true,
        ]);
        $attributes = [
            'user_id' => $tenant->id,
            'lapangan_id' => $court->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'total_harga' => 150000,
            'status' => 'pending',
        ];
        $approved = Booking::create($attributes);
        $pending = Booking::create([...$attributes, 'jam_mulai' => '10:00', 'jam_selesai' => '12:00']);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.update', $approved), ['status' => 'approved'])
            ->assertSessionHas('success');
        $this->actingAs($admin)
            ->patch(route('admin.bookings.update', $pending), ['status' => 'approved'])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bookings', ['id' => $pending->id, 'status' => 'pending']);
    }

    public function test_admin_can_apply_timed_discount_and_booking_automatically_uses_discounted_price(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Diskon',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 100000,
            'is_active' => true,
        ]);

        $expiresAt = now()->addHours(4)->format('Y-m-d\TH:i');

        $this->actingAs($admin)
            ->patch(route('admin.lapangans.discount', $court), [
                'diskon_persen' => 20,
                'diskon_berakhir_at' => $expiresAt,
            ])
            ->assertSessionHas('success');

        $court->refresh();
        $this->assertTrue($court->hasActiveDiscount());
        $this->assertSame(80000.0, $court->effectiveHourlyPrice());

        $this->actingAs($tenant)->post(route('penyewa.bookings.store'), [
            'lapangan_id' => $court->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
        ])->assertRedirect(route('penyewa.bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $tenant->id,
            'lapangan_id' => $court->id,
            'total_harga' => 160000,
        ]);

        $this->assertDatabaseHas('announcements', [
            'user_id' => $admin->id,
            'judul' => '🔥 PROMO DISKON 20% — Lapangan Diskon',
            'is_published' => true,
        ]);
        $this->assertStringContainsString('Harga promo: Rp80.000/jam.', Announcement::firstOrFail()->isi);
    }

    public function test_payment_page_shows_demo_qris_and_bank_transfer_instructions(): void
    {
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Pembayaran',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 80000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $tenant->id,
            'lapangan_id' => $court->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'total_harga' => 160000,
            'status' => 'approved',
        ]);

        $this->actingAs($tenant)
            ->get(route('penyewa.bookings.index'))
            ->assertOk()
            ->assertSee('images/qris-dummy.svg')
            ->assertSee('1234567890')
            ->assertSee('SPORTIFY BADMINTON (DEMO)')
            ->assertSee('hanya ilustrasi dan tidak dapat dipindai');
    }

    public function test_tenant_can_confirm_cash_payment_without_uploading_proof(): void
    {
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Tunai',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 80000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $tenant->id,
            'lapangan_id' => $court->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'total_harga' => 160000,
            'status' => 'approved',
        ]);

        $this->actingAs($tenant)
            ->post(route('penyewa.bookings.payment', $booking), [
                'metode_pembayaran' => 'QRIS',
            ])
            ->assertSessionHasErrors('bukti_transfer');

        $this->post(route('penyewa.bookings.payment', $booking), [
            'metode_pembayaran' => 'Tunai',
        ])
            ->assertSessionHas('success', 'Konfirmasi pembayaran tunai berhasil dikirim dan menunggu verifikasi.');

        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'metode_pembayaran' => 'Tunai',
            'bukti_transfer_path' => null,
            'status' => 'pending',
        ]);
    }

    public function test_expired_discount_automatically_stops_for_bookings(): void
    {
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Expired Diskon',
            'jenis_lantai' => 'Sintetis',
            'harga_per_jam' => 80000,
            'diskon_persen' => 25,
            'diskon_berakhir_at' => now()->subMinute(),
            'is_active' => true,
        ]);

        $this->assertFalse($court->hasActiveDiscount());
        $this->assertSame(80000.0, $court->effectiveHourlyPrice());

        $this->actingAs($tenant)->post(route('penyewa.bookings.store'), [
            'lapangan_id' => $court->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '13:00',
            'jam_selesai' => '15:00',
        ])->assertRedirect(route('penyewa.bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $tenant->id,
            'lapangan_id' => $court->id,
            'total_harga' => 160000,
        ]);
    }

    public function test_admin_can_stop_active_discount_manually(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Stop Diskon',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 90000,
            'diskon_persen' => 15,
            'diskon_berakhir_at' => now()->addDay(),
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.lapangans.discount', $court), [
                'diskon_persen' => 0,
            ])
            ->assertSessionHas('success');

        $court->refresh();
        $this->assertFalse($court->hasActiveDiscount());
        $this->assertSame(0, $court->diskon_persen);
        $this->assertNull($court->diskon_berakhir_at);
    }

    public function test_admin_can_search_tenant_accounts_by_name_email_or_phone(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved', 'name' => 'Admin Utama']);
        User::factory()->create([
            'role' => 'penyewa',
            'account_status' => 'pending',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '0811111111',
        ]);
        User::factory()->create([
            'role' => 'penyewa',
            'account_status' => 'approved',
            'name' => 'Siti Rahma',
            'email' => 'siti@example.test',
            'phone' => '0822222222',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', ['search' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Rahma')
            ->assertDontSee('Admin Utama');

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', ['search' => 'siti@example.test']))
            ->assertOk()
            ->assertSee('Siti Rahma')
            ->assertDontSee('Budi Santoso');

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', ['search' => '081111']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Rahma');

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', ['search' => 'tidakada']))
            ->assertOk()
            ->assertSee('Tidak ada akun penyewa yang cocok dengan "tidakada".');
    }

    public function test_public_home_paginates_lapangan_and_announcements_for_guests_and_logged_in_tenants(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);

        foreach (range(1, 3) as $number) {
            Lapangan::create([
                'nama_lapangan' => "Lapangan Publik {$number}",
                'jenis_lantai' => 'Vinyl',
                'harga_per_jam' => 80000,
                'is_active' => true,
                'created_at' => now()->subMinutes($number),
            ]);
        }

        foreach (range(1, 7) as $number) {
            Announcement::create([
                'user_id' => $admin->id,
                'judul' => "Pengumuman Publik {$number}",
                'isi' => "Isi pengumuman {$number}",
                'is_published' => true,
                'created_at' => now()->subMinutes($number),
            ]);
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Lapangan Publik 1')
            ->assertSee('Lapangan Publik 2')
            ->assertDontSee('Lapangan Publik 3')
            ->assertSee('Pengumuman Publik 1')
            ->assertSee('Pengumuman Publik 6')
            ->assertDontSee('Pengumuman Publik 7')
            ->assertSee('lapangan_page=2')
            ->assertSee('announcement_page=2')
            ->assertSee('lapangan_page=2#lapangan')
            ->assertSee('announcement_page=2#pengumuman');

        $this->actingAs($tenant)
            ->get(route('home', ['lapangan_page' => 2, 'announcement_page' => 2]))
            ->assertOk()
            ->assertSee('Lapangan Publik 3')
            ->assertDontSee('Lapangan Publik 1')
            ->assertSee('Pengumuman Publik 7')
            ->assertDontSee('Pengumuman Publik 1');
    }

    public function test_tenant_announcements_are_paginated_six_per_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved']);

        foreach (range(1, 7) as $number) {
            Announcement::create([
                'user_id' => $admin->id,
                'judul' => "Pengumuman Penyewa {$number}",
                'isi' => "Isi pengumuman {$number}",
                'is_published' => true,
                'created_at' => now()->subMinutes($number),
            ]);
        }

        $this->actingAs($tenant)
            ->get(route('penyewa.announcements'))
            ->assertOk()
            ->assertSee('Pengumuman Penyewa 1')
            ->assertSee('Pengumuman Penyewa 6')
            ->assertDontSee('Pengumuman Penyewa 7')
            ->assertSee('page=2#pengumuman');

        $this->get(route('penyewa.announcements', ['page' => 2]))
            ->assertOk()
            ->assertSee('Pengumuman Penyewa 7')
            ->assertDontSee('Pengumuman Penyewa 1');
    }

    public function test_admin_cannot_upload_announcement_video_larger_than_twenty_megabytes(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'judul' => 'Video terlalu besar',
                'isi' => 'Pengujian batas ukuran video.',
                'media' => UploadedFile::fake()->create('promo.mp4', 20_481, 'video/mp4'),
                'media_type' => 'video',
                'is_published' => '1',
            ])
            ->assertSessionHasErrors('media');

        $this->assertDatabaseMissing('announcements', ['judul' => 'Video terlalu besar']);
        Storage::disk('public')->assertDirectoryEmpty('pengumuman');
    }

    public function test_admin_can_publish_announcement_with_video(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'judul' => 'Video turnamen',
                'isi' => 'Cuplikan turnamen badminton.',
                'media' => UploadedFile::fake()->create('turnamen.mp4', 100, 'video/mp4'),
                'media_type' => 'video',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success', 'Pengumuman berhasil diterbitkan.');

        $announcement = Announcement::where('judul', 'Video turnamen')->firstOrFail();
        $this->assertSame('video', $announcement->media_type);
        Storage::disk('public')->assertExists($announcement->media_path);
    }

    public function test_admin_announcements_bookings_and_payments_render_in_tables(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'account_status' => 'approved']);
        $tenant = User::factory()->create(['role' => 'penyewa', 'account_status' => 'approved', 'name' => 'Andi Wijaya']);
        $court = Lapangan::create([
            'nama_lapangan' => 'Lapangan Tabel',
            'jenis_lantai' => 'Vinyl',
            'harga_per_jam' => 80000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $tenant->id,
            'lapangan_id' => $court->id,
            'tanggal' => now()->addDays(2)->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'total_harga' => 160000,
            'status' => 'pending',
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'metode_pembayaran' => 'Tunai',
            'jumlah_bayar' => 160000,
            'bukti_transfer_path' => null,
            'status' => 'pending',
        ]);
        Announcement::create([
            'user_id' => $admin->id,
            'judul' => 'Jadwal Turnamen Bulanan',
            'isi' => 'Pendaftaran dibuka hingga akhir pekan.',
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.announcements.index'))
            ->assertOk()
            ->assertSee('<table', false)
            ->assertSee('Jadwal Turnamen Bulanan');

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('<table', false)
            ->assertSee('Lapangan Tabel')
            ->assertSee('Andi Wijaya');

        $this->actingAs($admin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('<table', false)
            ->assertSee('Andi Wijaya')
            ->assertSee('Tunai di lokasi');
    }
}
