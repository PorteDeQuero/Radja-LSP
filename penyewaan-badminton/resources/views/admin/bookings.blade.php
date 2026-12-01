@extends('layouts.admin')
@section('title', 'Verifikasi Booking')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Verifikasi booking</h1>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Tinjau pengajuan jadwal penyewaan dan berikan catatan bila perlu.</p>
</div>

<div class="space-y-4">
    @forelse ($bookings as $booking)
        <article class="surface-card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">
                        {{ $booking->lapangan->nama_lapangan }} · {{ $booking->user->name }}
                    </h2>
                    <div class="mt-1.5 flex flex-wrap items-center gap-4 text-sm text-slate-600 dark:text-slate-400">
                        <span class="inline-flex items-center gap-1.5 tabular-nums">
                            <x-icon name="calendar" class="size-4 text-emerald-700 dark:text-emerald-400" />
                            {{ $booking->tanggal->format('d M Y') }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 tabular-nums">
                            <x-icon name="clock" class="size-4 text-emerald-700 dark:text-emerald-400" />
                            {{ substr($booking->jam_mulai, 0, 5) }}–{{ substr($booking->jam_selesai, 0, 5) }}
                        </span>
                    </div>
                    <p class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm font-bold tabular-nums text-emerald-900 dark:border-emerald-800/80 dark:bg-emerald-950/70 dark:text-emerald-200">
                        <x-icon name="banknotes" class="size-4 text-emerald-700 dark:text-emerald-400" />
                        Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                    </p>
                </div>
                <x-status-badge :status="$booking->status" />
            </div>

            @if ($booking->status === 'pending')
                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="mt-5 grid gap-3 border-t border-slate-100 pt-5 sm:grid-cols-[1fr_auto_auto] dark:border-slate-800">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="catatan-{{ $booking->id }}" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Catatan admin</label>
                        <textarea id="catatan-{{ $booking->id }}" name="catatan_admin" rows="2" class="field-input" placeholder="Opsional: catatan untuk penyewa">{{ old('catatan_admin') }}</textarea>
                    </div>
                    <button name="status" value="approved" class="btn-primary self-end">
                        <x-icon name="check-circle" class="size-4" />
                        <span>Setujui</span>
                    </button>
                    <button name="status" value="rejected" class="btn-danger self-end">
                        <x-icon name="x-circle" class="size-4" />
                        <span>Tolak</span>
                    </button>
                </form>
            @elseif ($booking->catatan_admin)
                <p class="mt-4 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-300">
                    <strong class="font-semibold text-slate-900 dark:text-slate-100">Catatan:</strong> {{ $booking->catatan_admin }}
                </p>
            @endif
        </article>
    @empty
        <div class="surface-panel flex items-center gap-3 p-6 text-sm text-slate-600 dark:text-slate-400">
            <x-icon name="information-circle" class="size-5 text-emerald-700 dark:text-emerald-400" />
            <span>Belum ada booking.</span>
        </div>
    @endforelse
</div>

<div class="mt-8">{{ $bookings->links() }}</div>
@endsection
