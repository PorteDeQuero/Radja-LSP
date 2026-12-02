<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Payment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $startDate = CarbonImmutable::today()->subDays(6);
        $weeklyRecords = Booking::where('created_at', '>=', $startDate->startOfDay())
            ->get(['id', 'created_at']);

        $countsByDate = $weeklyRecords
            ->groupBy(fn (Booking $booking): string => $booking->created_at->toDateString())
            ->map->count();

        $dailyBookings = collect(range(0, 6))->map(function (int $offset) use ($startDate, $countsByDate): array {
            $date = $startDate->addDays($offset);
            $key = $date->toDateString();

            return [
                'date' => $key,
                'label' => $date->translatedFormat('d M'),
                'day' => $date->translatedFormat('D'),
                'count' => (int) ($countsByDate[$key] ?? 0),
            ];
        });

        return view('admin.dashboard', [
            'pendingAccounts' => User::where('role', 'penyewa')->where('account_status', 'pending')->count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'pendingPayments' => Payment::where('status', 'pending')->count(),
            'bookingCount' => Booking::count(),
            'approvedBookings' => Booking::where('status', 'approved')->count(),
            'verifiedRevenue' => (float) Payment::where('status', 'approved')->sum('jumlah_bayar'),
            'activeCourts' => Lapangan::where('is_active', true)->count(),
            'totalCourts' => Lapangan::count(),
            'dailyBookings' => $dailyBookings,
            'courtStats' => Lapangan::withCount('bookings')->orderByDesc('bookings_count')->take(5)->get(),
            'recentBookings' => Booking::with(['user', 'lapangan', 'payment'])->latest()->take(6)->get(),
        ]);
    }

    public function accounts(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $users = User::where('role', 'penyewa')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.accounts', compact('users', 'search'));
    }

    public function updateAccount(Request $request, User $user)
    {
        abort_unless($user->role === 'penyewa', 404);
        $data = $request->validate(['account_status' => ['required', Rule::in(['approved', 'rejected'])]]);
        $user->update($data);

        return back()->with('success', 'Status akun penyewa berhasil diperbarui.');
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'lapangan', 'payment'])->latest()->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        $conflict = DB::transaction(function () use ($booking, $data) {
            $booking->lapangan()->lockForUpdate()->firstOrFail();

            if ($data['status'] === 'approved') {
                $exists = Booking::query()
                    ->where('id', '<>', $booking->id)
                    ->where('lapangan_id', $booking->lapangan_id)
                    ->whereDate('tanggal', $booking->tanggal)
                    ->where('status', 'approved')
                    ->where('jam_mulai', '<', $booking->jam_selesai)
                    ->where('jam_selesai', '>', $booking->jam_mulai)
                    ->exists();

                if ($exists) {
                    return true;
                }
            }

            $booking->update($data);

            return false;
        });

        if ($conflict) {
            return back()->with('error', 'Booking tidak dapat disetujui karena jadwal berbenturan dengan booking yang sudah disetujui.');
        }

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    public function payments()
    {
        $payments = Payment::with(['booking.user', 'booking.lapangan'])->latest()->paginate(15);

        return view('admin.payments', compact('payments'));
    }

    public function updatePayment(Request $request, Payment $payment)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'rejected'])]]);
        $payment->update([
            'status' => $data['status'],
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
