@extends('layouts.admin')
@section('title', 'Verifikasi Pembayaran')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Verifikasi pembayaran</h1>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Periksa bukti transfer atau pembayaran yang diunggah oleh penyewa.</p>
</div>

<div class="grid gap-6 md:grid-cols-2">
    @forelse ($payments as $payment)
        <article class="surface-card flex flex-col p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">
                        {{ $payment->booking->user->name }} · {{ $payment->booking->lapangan->nama_lapangan }}
                    </h2>
                    <p class="mt-1 text-sm tabular-nums text-slate-600 dark:text-slate-400">
                        Booking {{ $payment->booking->tanggal->format('d M Y') }} · {{ $payment->metode_pembayaran }}
                    </p>
                </div>
                <x-status-badge :status="$payment->status" />
            </div>

            <p class="mt-3 inline-flex w-fit items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm font-bold tabular-nums text-emerald-900 dark:border-emerald-800/80 dark:bg-emerald-950/70 dark:text-emerald-200">
                <x-icon name="banknotes" class="size-4 text-emerald-700 dark:text-emerald-400" />
                Rp{{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
            </p>

            @if ($payment->bukti_transfer_path)
                <a href="{{ Storage::url($payment->bukti_transfer_path) }}" target="_blank" rel="noopener" class="group mt-4 block overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 transition hover:border-emerald-300 dark:border-slate-800 dark:bg-slate-950 dark:hover:border-emerald-700">
                    <img src="{{ Storage::url($payment->bukti_transfer_path) }}" alt="Bukti transfer dari {{ $payment->booking->user->name }}" class="max-h-72 w-full rounded-lg object-contain">
                    <span class="mt-2 block text-center text-xs font-medium text-slate-500 group-hover:text-emerald-700 dark:text-slate-400 dark:group-hover:text-emerald-400">Klik gambar untuk membuka ukuran penuh</span>
                </a>
            @else
                <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-100">
                    Pembayaran tunai. Verifikasi setelah pembayaran diterima di lokasi.
                </p>
            @endif

            @if ($payment->status === 'pending')
                <div class="mt-5 flex flex-wrap gap-2.5 border-t border-slate-100 pt-4 dark:border-slate-800">
                    @foreach (['approved' => 'Setujui', 'rejected' => 'Tolak'] as $status => $label)
                        <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $status }}">
                            <button class="{{ $status === 'approved' ? 'btn-primary px-4 py-2 text-xs' : 'btn-danger px-4 py-2 text-xs' }}">
                                <x-icon :name="$status === 'approved' ? 'check-circle' : 'x-circle'" class="size-4" />
                                <span>{{ $label }}</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif
        </article>
    @empty
        <div class="surface-panel col-span-full flex items-center gap-3 p-6 text-sm text-slate-600 dark:text-slate-400">
            <x-icon name="information-circle" class="size-5 text-emerald-700 dark:text-emerald-400" />
            <span>Belum ada pembayaran masuk.</span>
        </div>
    @endforelse
</div>

<div class="mt-8">{{ $payments->links() }}</div>
@endsection
