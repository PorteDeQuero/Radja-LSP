<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with(['lapangan', 'payment'])->latest()->paginate(10);

        return view('penyewa.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $lapangans = Lapangan::where('is_active', true)->orderBy('nama_lapangan')->get();
        $approvedBookings = Booking::query()
            ->where('status', 'approved')
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->get(['lapangan_id', 'tanggal', 'jam_mulai', 'jam_selesai'])
            ->map(fn (Booking $booking): array => [
                'lapangan_id' => $booking->lapangan_id,
                'tanggal' => $booking->tanggal->toDateString(),
                'jam_mulai' => substr($booking->jam_mulai, 0, 5),
                'jam_selesai' => substr($booking->jam_selesai, 0, 5),
            ])
            ->values();

        return view('penyewa.bookings.create', compact('lapangans', 'approvedBookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lapangan_id' => ['required', 'exists:lapangans,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        $lapangan = Lapangan::where('is_active', true)->findOrFail($validated['lapangan_id']);
        $mulai = CarbonImmutable::parse($validated['tanggal'].' '.$validated['jam_mulai']);
        $selesai = CarbonImmutable::parse($validated['tanggal'].' '.$validated['jam_selesai']);
        $durasiMenit = $mulai->diffInMinutes($selesai);

        if ($durasiMenit < 60) {
            return back()->withInput()->withErrors(['jam_selesai' => 'Durasi sewa minimal 1 jam.']);
        }

        $bentrok = Booking::query()
            ->where('lapangan_id', $lapangan->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('status', 'approved')
            ->where('jam_mulai', '<', $validated['jam_selesai'])
            ->where('jam_selesai', '>', $validated['jam_mulai'])
            ->exists();

        if ($bentrok) {
            return back()->withInput()->with('error', 'Jadwal tersebut berbenturan dengan booking yang telah disetujui.');
        }

        Booking::create([
            'user_id' => $request->user()->id,
            'lapangan_id' => $lapangan->id,
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'total_harga' => round($lapangan->effectiveHourlyPrice() * $durasiMenit / 60, 2),
            'status' => 'pending',
        ]);

        return redirect()->route('penyewa.bookings.index')->with('success', 'Booking berhasil diajukan dan menunggu verifikasi admin.');
    }

    public function payment(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 404);
        abort_unless($booking->status === 'approved', 403, 'Pembayaran hanya tersedia untuk booking yang disetujui.');
        $payment = $booking->payment;
        abort_if($payment && $payment->status !== 'rejected', 403, 'Konfirmasi pembayaran sudah dikirim.');

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:Transfer Bank,QRIS,Tunai'],
            'bukti_transfer' => [
                Rule::requiredIf(in_array($request->input('metode_pembayaran'), ['Transfer Bank', 'QRIS'], true)),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $oldPath = $payment?->bukti_transfer_path;
        DB::transaction(function () use ($request, $booking, $validated, $payment) {
            $path = $request->hasFile('bukti_transfer')
                ? $request->file('bukti_transfer')->store('bukti-transfer', 'public')
                : null;
            $attributes = [
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => $booking->total_harga,
                'bukti_transfer_path' => $path,
                'status' => 'pending',
                'verified_at' => null,
            ];

            if ($payment) {
                $payment->update($attributes);
            } else {
                Payment::create(['booking_id' => $booking->id, ...$attributes]);
            }
        });
        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $message = $validated['metode_pembayaran'] === 'Tunai'
            ? 'Konfirmasi pembayaran tunai berhasil dikirim dan menunggu verifikasi.'
            : 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.';

        return back()->with('success', $message);
    }
}
