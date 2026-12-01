@extends('layouts.penyewa')
@section('title', 'Riwayat Booking')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Riwayat booking</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Pantau status persetujuan booking dan konfirmasi pembayaran Anda.</p>
    </div>
    <a href="{{ route('penyewa.bookings.create') }}" class="btn-primary">
        <x-icon name="plus" class="size-4" />
        <span>Booking lapangan</span>
    </a>
</div>

<div class="mt-6 space-y-4">
    @forelse ($bookings as $booking)
        <article class="surface-card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $booking->lapangan->nama_lapangan }}</h2>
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
                </div>
                <x-status-badge :status="$booking->status" />
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-sm font-bold tabular-nums text-emerald-900 dark:border-emerald-800/80 dark:bg-emerald-950/70 dark:text-emerald-200">
                    <x-icon name="banknotes" class="size-4 text-emerald-700 dark:text-emerald-400" />
                    Total Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                </span>
            </div>

            @if ($booking->catatan_admin)
                <p class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-300">
                    <strong class="font-semibold text-slate-900 dark:text-slate-100">Catatan admin:</strong> {{ $booking->catatan_admin }}
                </p>
            @endif

            @if ($booking->payment && $booking->payment->status !== 'rejected')
                <div class="mt-5 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 dark:text-slate-200">
                            <x-icon name="credit-card" class="size-4 text-emerald-700 dark:text-emerald-400" />
                            Pembayaran · {{ $booking->payment->metode_pembayaran }}
                        </p>
                        <x-status-badge :status="$booking->payment->status" />
                    </div>
                    @if ($booking->payment->bukti_transfer_path)
                        <img src="{{ Storage::url($booking->payment->bukti_transfer_path) }}" alt="Bukti pembayaran booking {{ $booking->id }}" class="mt-3 max-h-64 rounded-xl border border-slate-200 bg-slate-50 object-contain p-1 dark:border-slate-800 dark:bg-slate-950">
                    @else
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">Pembayaran tunai. Tidak ada bukti gambar yang dikirim.</p>
                    @endif
                </div>
            @elseif ($booking->status === 'approved')
                @if ($booking->payment)
                    <p class="mt-4 flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-sm font-medium text-rose-800 dark:border-rose-800/80 dark:bg-rose-950/60 dark:text-rose-200">
                        <x-icon name="x-circle" class="size-4 text-rose-600 dark:text-rose-400" />
                        Pembayaran ditolak. Silakan kirim ulang bukti pembayaran yang benar.
                    </p>
                @endif
                <form method="POST" enctype="multipart/form-data" action="{{ route('penyewa.bookings.payment', $booking) }}" data-payment-form class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-3 dark:border-slate-800">
                    @csrf
                    <div>
                        <label for="metode-{{ $booking->id }}" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Metode pembayaran</label>
                        <select id="metode-{{ $booking->id }}" name="metode_pembayaran" class="field-input" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                    </div>
                    <div data-payment-method="Transfer Bank" class="rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-950 sm:col-span-3 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-100">
                        <h3 class="font-bold">Rekening tujuan (demo)</h3>
                        <dl class="mt-2 grid gap-1 sm:grid-cols-2">
                            <div><dt class="inline font-medium">Bank:</dt> <dd class="inline">BCA</dd></div>
                            <div><dt class="inline font-medium">Nomor rekening:</dt> <dd class="inline font-mono font-bold">1234567890</dd></div>
                            <div><dt class="inline font-medium">Atas nama:</dt> <dd class="inline">SPORTIFY BADMINTON (DEMO)</dd></div>
                            <div><dt class="inline font-medium">Jumlah:</dt> <dd class="inline font-bold">Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</dd></div>
                        </dl>
                        <p class="mt-2 text-xs">Rekening ini hanya contoh dan tidak menerima pembayaran sungguhan.</p>
                    </div>
                    <div data-payment-method="QRIS" class="hidden rounded-xl border border-violet-200 bg-violet-50 p-4 text-sm text-violet-950 sm:col-span-3 dark:border-violet-900 dark:bg-violet-950/40 dark:text-violet-100">
                        <h3 class="font-bold">QRIS (demo)</h3>
                        <div class="mt-3 flex flex-col items-start gap-3 sm:flex-row sm:items-center">
                            <img src="{{ asset('images/qris-dummy.svg') }}" alt="Ilustrasi QRIS demo yang tidak dapat digunakan untuk pembayaran" class="size-44 rounded-xl border border-violet-200 bg-white p-2 dark:border-violet-800">
                            <div>
                                <p class="font-semibold">Jumlah: Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs">Gambar QRIS ini hanya ilustrasi dan tidak dapat dipindai untuk pembayaran.</p>
                            </div>
                        </div>
                    </div>
                    <div data-payment-method="Tunai" class="hidden rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950 sm:col-span-3 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-100">
                        Pembayaran tunai dilakukan langsung di lokasi. Data rekening dan QRIS demo tidak berlaku untuk metode ini.
                    </div>
                    <div data-payment-proof class="sm:col-span-2">
                        <label for="bukti-{{ $booking->id }}" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Bukti pembayaran (gambar)</label>
                        <input id="bukti-{{ $booking->id }}" name="bukti_transfer" type="file" accept="image/*" class="field-file" required>
                    </div>
                    <button class="btn-primary sm:col-span-3">
                        <x-icon name="credit-card" class="size-4" />
                        <span>Kirim konfirmasi pembayaran</span>
                    </button>
                </form>
            @endif
        </article>
    @empty
        <div class="surface-panel flex flex-wrap items-center justify-between gap-4 p-6">
            <div class="flex items-center gap-4">
                <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <x-icon name="calendar" class="size-5" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">Belum ada jadwal bermain</h2>
                    <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">Pilih lapangan dan waktu yang cocok untuk mulai bermain.</p>
                </div>
            </div>
            <a class="btn-primary px-4 py-2 text-xs" href="{{ route('penyewa.bookings.create') }}">
                <x-icon name="calendar" class="size-4" /> Booking lapangan
            </a>
        </div>
    @endforelse
</div>

<div class="mt-8">{{ $bookings->links() }}</div>
@endsection
