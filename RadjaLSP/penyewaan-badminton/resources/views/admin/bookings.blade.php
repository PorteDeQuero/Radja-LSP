@extends('layouts.admin')
@section('title', 'Verifikasi Booking')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Verifikasi booking</h1>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Tinjau pengajuan jadwal penyewaan dan berikan catatan bila perlu.</p>
</div>

<div class="surface-panel overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[920px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                <tr>
                    <th class="px-5 py-3.5">Penyewa</th>
                    <th class="px-5 py-3.5">Lapangan</th>
                    <th class="px-5 py-3.5">Jadwal</th>
                    <th class="px-5 py-3.5">Total</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Catatan & Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($bookings as $booking)
                    <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                        <td class="px-5 py-4">
                            <strong class="font-semibold text-slate-900 dark:text-slate-100">{{ $booking->user->name }}</strong>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $booking->user->email }}</span>
                        </td>
                        <td class="px-5 py-4 font-medium text-slate-800 dark:text-slate-200">{{ $booking->lapangan->nama_lapangan }}</td>
                        <td class="px-5 py-4">
                            <span class="block tabular-nums text-slate-800 dark:text-slate-200">{{ $booking->tanggal->format('d M Y') }}</span>
                            <span class="block text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                {{ substr($booking->jam_mulai, 0, 5) }}–{{ substr($booking->jam_selesai, 0, 5) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <strong class="font-bold tabular-nums text-emerald-800 dark:text-emerald-400">
                                Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                            </strong>
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge :status="$booking->status" />
                        </td>
                        <td class="px-5 py-4">
                            @if ($booking->status === 'pending')
                                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="flex min-w-[240px] flex-col gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="catatan-{{ $booking->id }}" class="sr-only">Catatan admin</label>
                                    <textarea id="catatan-{{ $booking->id }}" name="catatan_admin" rows="1" class="field-input mt-0 py-1.5 text-xs" placeholder="Catatan admin (opsional)">{{ old('catatan_admin') }}</textarea>
                                    <div class="flex flex-wrap gap-2">
                                        <button name="status" value="approved" class="btn-primary px-3 py-1.5 text-xs">
                                            <x-icon name="check-circle" class="size-4" />
                                            <span>Setujui</span>
                                        </button>
                                        <button name="status" value="rejected" class="btn-danger px-3 py-1.5 text-xs">
                                            <x-icon name="x-circle" class="size-4" />
                                            <span>Tolak</span>
                                        </button>
                                    </div>
                                </form>
                            @elseif ($booking->catatan_admin)
                                <p class="max-w-xs text-xs text-slate-600 dark:text-slate-300">{{ $booking->catatan_admin }}</p>
                            @else
                                <span class="text-slate-400 dark:text-slate-600">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500 dark:text-slate-400" colspan="6">Belum ada booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $bookings->links() }}</div>
@endsection
