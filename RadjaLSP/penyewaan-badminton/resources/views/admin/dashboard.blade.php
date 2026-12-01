@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Ringkasan operasional</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Pantau antrean verifikasi, aktivitas booking 7 hari, dan performa lapangan.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.lapangans.create') }}" class="btn-secondary px-3.5 py-2 text-xs">
            <x-icon name="plus" class="size-4" />
            <span>Tambah lapangan</span>
        </a>
        <a href="{{ route('admin.announcements.create') }}" class="btn-primary px-3.5 py-2 text-xs">
            <x-icon name="megaphone" class="size-4" />
            <span>Buat pengumuman</span>
        </a>
    </div>
</div>

@php
    $stats = [
        ['Akun menunggu', $pendingAccounts, 'Perlu verifikasi admin', route('admin.accounts.index'), 'users', 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:border-emerald-800/80 dark:bg-emerald-950/70 dark:text-emerald-300'],
        ['Booking menunggu', $pendingBookings, 'Menunggu persetujuan jadwal', route('admin.bookings.index'), 'calendar', 'bg-amber-50 text-amber-700 border-amber-200 dark:border-amber-800/80 dark:bg-amber-950/70 dark:text-amber-300'],
        ['Pembayaran menunggu', $pendingPayments, 'Bukti transfer masuk', route('admin.payments.index'), 'credit-card', 'bg-sky-50 text-sky-700 border-sky-200 dark:border-sky-800/80 dark:bg-sky-950/70 dark:text-sky-300'],
        ['Total booking', $bookingCount, $approvedBookings . ' disetujui', route('admin.bookings.index'), 'clipboard-document-check', 'bg-slate-100 text-slate-700 border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'],
    ];

    $rawMax = max(1, (int) $dailyBookings->max('count'));
    $yStep = $rawMax <= 4 ? 1 : (int) ceil($rawMax / 4);
    $yMax = $yStep * 4;
    $yTicks = [0, $yStep, $yStep * 2, $yStep * 3, $yMax];

    $maxCourtBookings = max(1, (int) $courtStats->max('bookings_count'));
@endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as [$label, $count, $subtext, $url, $icon, $iconTone])
        <a href="{{ $url }}" class="surface-card group p-5 transition hover:border-emerald-300 hover:shadow-sm dark:hover:border-emerald-700">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">{{ $label }}</p>
                <span class="inline-flex size-10 items-center justify-center rounded-xl border {{ $iconTone }}">
                    <x-icon :name="$icon" class="size-5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ number_format($count, 0, ',', '.') }}</p>
            <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                <span class="text-slate-500 dark:text-slate-400">{{ $subtext }}</span>
                <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 transition group-hover:translate-x-0.5 dark:text-emerald-400">
                    Kelola <x-icon name="arrow-right" class="size-3.5" />
                </span>
            </div>
        </a>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-12">
    <section data-chart-root class="surface-card relative p-6 lg:col-span-8">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">Aktivitas booking 7 hari terakhir</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Jumlah pengajuan booking harian berdasarkan tanggal dibuat.</p>
            </div>
            <button
                type="button"
                data-chart-table-toggle
                aria-pressed="false"
                class="btn-secondary px-3 py-1.5 text-xs"
            >
                <x-icon name="table-cells" class="size-3.5" />
                <span data-toggle-label>Lihat tabel</span>
            </button>
        </div>

        <div data-chart-tooltip role="status" class="pointer-events-none absolute z-20 hidden -translate-x-1/2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs shadow-md dark:border-slate-700 dark:bg-slate-800">
            <p data-tooltip-value class="font-bold tabular-nums text-slate-900 dark:text-white"></p>
            <p data-tooltip-date class="text-[11px] text-slate-500 dark:text-slate-400"></p>
        </div>

        <div data-chart-view class="mt-6">
            <div class="flex gap-3">
                <div class="flex h-48 flex-col justify-between pb-6 text-right text-[11px] font-medium tabular-nums text-slate-500 dark:text-slate-400" aria-hidden="true">
                    @foreach (array_reverse($yTicks) as $tick)
                        <span>{{ $tick }}</span>
                    @endforeach
                </div>

                <div class="relative flex-1">
                    <div class="pointer-events-none absolute inset-x-0 top-0 bottom-6 flex flex-col justify-between" aria-hidden="true">
                        @foreach ($yTicks as $idx => $tick)
                            <div class="{{ $loop->last ? 'border-b border-slate-300 dark:border-slate-700' : 'border-t border-slate-200/80 dark:border-slate-800' }}"></div>
                        @endforeach
                    </div>

                    <div class="relative grid h-48 grid-cols-7 gap-2 pb-6">
                        @foreach ($dailyBookings as $point)
                            @php
                                $heightPercent = $yMax > 0 ? round(($point['count'] / $yMax) * 100, 1) : 0;
                            @endphp
                            <div class="flex h-full flex-col items-center justify-end">
                                <button
                                    type="button"
                                    data-chart-bar
                                    data-label="{{ $point['day'] }}, {{ $point['label'] }}"
                                    data-count="{{ $point['count'] }}"
                                    aria-label="{{ $point['day'] }} {{ $point['label'] }}: {{ $point['count'] }} booking"
                                    class="group relative flex h-full w-full max-w-10 cursor-pointer items-end justify-center focus:outline-none"
                                >
                                    @if ($point['count'] > 0)
                                        <span
                                            style="height: {{ max(4, $heightPercent) }}%"
                                            class="w-5 rounded-t-[4px] bg-emerald-700 transition group-hover:bg-emerald-600 group-focus-visible:ring-2 group-focus-visible:ring-emerald-500 group-focus-visible:ring-offset-2 dark:bg-emerald-500 dark:group-hover:bg-emerald-400 dark:group-focus-visible:ring-offset-slate-900"
                                        ></span>
                                    @else
                                        <span class="h-[2px] w-5 bg-slate-300 transition group-hover:bg-slate-400 dark:bg-slate-700 dark:group-hover:bg-slate-600"></span>
                                    @endif
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-7 gap-2 pt-2 text-center text-[11px] font-medium text-slate-500 dark:text-slate-400">
                        @foreach ($dailyBookings as $point)
                            <span class="truncate">{{ $point['label'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div data-chart-table class="mt-5 hidden overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:text-slate-400">
                    <tr>
                        <th class="py-2 pr-4">Hari & Tanggal</th>
                        <th class="py-2 text-right">Jumlah Booking</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($dailyBookings as $point)
                        <tr>
                            <td class="py-2.5 pr-4 text-slate-700 dark:text-slate-300">{{ $point['day'] }}, {{ $point['label'] }}</td>
                            <td class="py-2.5 text-right font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $point['count'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="surface-card flex flex-col justify-between p-6 lg:col-span-4">
        <div>
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">Booking per lapangan</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $activeCourts }} dari {{ $totalCourts }} lapangan aktif</p>
                </div>
                <a href="{{ route('admin.lapangans.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Kelola</a>
            </div>

            <div class="mt-5 space-y-4">
                @forelse ($courtStats as $court)
                    @php
                        $barWidth = $maxCourtBookings > 0 ? round(($court->bookings_count / $maxCourtBookings) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <span class="truncate font-medium text-slate-700 dark:text-slate-300">{{ $court->nama_lapangan }}</span>
                            <span class="shrink-0 font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $court->bookings_count }}</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-emerald-100 dark:bg-emerald-950">
                            @if ($court->bookings_count > 0)
                                <div class="h-full rounded-full bg-emerald-700 dark:bg-emerald-500" style="width: {{ max(6, $barWidth) }}%"></div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada lapangan terdaftar.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-6 border-t border-slate-100 pt-4 dark:border-slate-800">
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Pendapatan terverifikasi</p>
            <p class="mt-1 text-2xl font-bold tracking-tight text-emerald-800 dark:text-emerald-400">
                Rp{{ number_format($verifiedRevenue, 0, ',', '.') }}
            </p>
        </div>
    </section>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-12">
    <section class="surface-card overflow-hidden lg:col-span-8">
        <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-6 py-4 dark:border-slate-800">
            <div>
                <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">Booking terbaru</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">6 pengajuan penyewaan terakhir.</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Lihat semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3">Penyewa</th>
                        <th class="px-4 py-3">Lapangan</th>
                        <th class="px-4 py-3">Jadwal</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-6 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($recentBookings as $booking)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="px-6 py-3.5 font-medium text-slate-900 dark:text-slate-100">{{ $booking->user->name }}</td>
                            <td class="px-4 py-3.5 text-slate-600 dark:text-slate-300">{{ $booking->lapangan->nama_lapangan }}</td>
                            <td class="px-4 py-3.5 tabular-nums text-slate-600 dark:text-slate-400">
                                {{ $booking->tanggal->format('d M') }} · {{ substr($booking->jam_mulai, 0, 5) }}–{{ substr($booking->jam_selesai, 0, 5) }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <x-status-badge :status="$booking->status" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">Belum ada data booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="surface-card p-6 lg:col-span-4">
        <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">Akses cepat</h2>
        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Pintasan pengelolaan harian admin.</p>

        <div class="mt-4 space-y-2.5">
            <a href="{{ route('admin.accounts.index') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-emerald-300 hover:bg-slate-50 dark:border-slate-800 dark:hover:border-emerald-700 dark:hover:bg-slate-800/60">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                        <x-icon name="users" class="size-4" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Verifikasi Akun</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $pendingAccounts }} akun menunggu</p>
                    </div>
                </div>
                <x-icon name="arrow-right" class="size-4 text-slate-400" />
            </a>

            <a href="{{ route('admin.payments.index') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-emerald-300 hover:bg-slate-50 dark:border-slate-800 dark:hover:border-emerald-700 dark:hover:bg-slate-800/60">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700 dark:bg-sky-950 dark:text-sky-300">
                        <x-icon name="credit-card" class="size-4" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Verifikasi Pembayaran</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $pendingPayments }} bukti menunggu</p>
                    </div>
                </div>
                <x-icon name="arrow-right" class="size-4 text-slate-400" />
            </a>

            <a href="{{ route('admin.lapangans.index') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-emerald-300 hover:bg-slate-50 dark:border-slate-800 dark:hover:border-emerald-700 dark:hover:bg-slate-800/60">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-9 items-center justify-center rounded-lg bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                        <x-icon name="court" class="size-4" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Data Lapangan</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Kelola tarif & foto</p>
                    </div>
                </div>
                <x-icon name="arrow-right" class="size-4 text-slate-400" />
            </a>

            <a href="{{ route('admin.announcements.index') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-emerald-300 hover:bg-slate-50 dark:border-slate-800 dark:hover:border-emerald-700 dark:hover:bg-slate-800/60">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-9 items-center justify-center rounded-lg bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-300">
                        <x-icon name="megaphone" class="size-4" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Pengumuman</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Publikasikan info klub</p>
                    </div>
                </div>
                <x-icon name="arrow-right" class="size-4 text-slate-400" />
            </a>
        </div>
    </section>
</div>
@endsection
