@extends('layouts.admin')
@section('title', 'Verifikasi Pembayaran')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Verifikasi pembayaran</h1>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Periksa bukti transfer atau pembayaran yang diunggah oleh penyewa.</p>
</div>

<div class="surface-panel overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                <tr>
                    <th class="px-5 py-3.5">Penyewa</th>
                    <th class="px-5 py-3.5">Booking</th>
                    <th class="px-5 py-3.5">Pembayaran</th>
                    <th class="px-5 py-3.5">Bukti</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($payments as $payment)
                    <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                        <td class="px-5 py-4">
                            <strong class="font-semibold text-slate-900 dark:text-slate-100">{{ $payment->booking->user->name }}</strong>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $payment->booking->user->email }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="font-medium text-slate-800 dark:text-slate-200">{{ $payment->booking->lapangan->nama_lapangan }}</span>
                            <span class="block text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                {{ $payment->booking->tanggal->format('d M Y') }} · {{ substr($payment->booking->jam_mulai, 0, 5) }}–{{ substr($payment->booking->jam_selesai, 0, 5) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <strong class="font-bold tabular-nums text-emerald-800 dark:text-emerald-400">
                                Rp{{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
                            </strong>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $payment->metode_pembayaran }}</span>
                        </td>
                        <td class="px-5 py-4">
                            @if ($payment->bukti_transfer_path)
                                <a href="{{ Storage::url($payment->bukti_transfer_path) }}" target="_blank" rel="noopener" class="group inline-flex items-center gap-2.5 rounded-lg border border-slate-200 bg-slate-50 p-1.5 pr-2.5 transition hover:border-emerald-300 dark:border-slate-700 dark:bg-slate-950 dark:hover:border-emerald-700">
                                    <img src="{{ Storage::url($payment->bukti_transfer_path) }}" alt="Bukti transfer dari {{ $payment->booking->user->name }}" class="h-10 w-14 rounded object-cover">
                                    <span class="text-xs font-medium text-slate-600 group-hover:text-emerald-700 dark:text-slate-300 dark:group-hover:text-emerald-400">Lihat bukti</span>
                                </a>
                            @else
                                <span class="inline-flex items-center rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-900 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
                                    Tunai di lokasi
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge :status="$payment->status" />
                            @if ($payment->verified_at)
                                <span class="mt-1 block text-[11px] tabular-nums text-slate-500 dark:text-slate-400">{{ $payment->verified_at->format('d M Y H:i') }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if ($payment->status === 'pending')
                                <div class="flex flex-wrap gap-2">
                                    @foreach (['approved' => 'Setujui', 'rejected' => 'Tolak'] as $status => $label)
                                        <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button class="{{ $status === 'approved' ? 'btn-primary px-3 py-1.5 text-xs' : 'btn-danger px-3 py-1.5 text-xs' }}">
                                                <x-icon :name="$status === 'approved' ? 'check-circle' : 'x-circle'" class="size-4" />
                                                <span>{{ $label }}</span>
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-slate-400 dark:text-slate-600">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500 dark:text-slate-400" colspan="6">Belum ada pembayaran masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $payments->links() }}</div>
@endsection
