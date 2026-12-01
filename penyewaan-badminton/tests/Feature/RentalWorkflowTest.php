<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
