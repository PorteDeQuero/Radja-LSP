@extends('layouts.app')
@section('title', 'Sewa Lapangan Badminton')
@section('content')
<section class="surface-hero px-7 py-10 md:px-12 md:py-12">
    <div class="grid items-center gap-10 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="text-xs font-semibold uppercase tracking-widest text-lime-300">Reservasi Lapangan Indoor</p>
            <h1 class="mt-3 text-3xl font-bold leading-tight tracking-tight text-white md:text-5xl">
                Booking lapangan badminton, kapan saja.
            </h1>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-emerald-100/90">
                Pilih lapangan, tentukan jam bermain, lalu kirim bukti pembayaran setelah pengajuan Anda disetujui admin.
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-3">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-300 px-5 py-3 text-sm font-semibold text-emerald-950 transition hover:bg-lime-200">
                            <x-icon name="squares-2x2" class="size-4" /> Buka Dashboard
                        </a>
                    @elseif (auth()->user()->account_status === 'approved')
                        <a href="{{ route('penyewa.bookings.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-300 px-5 py-3 text-sm font-semibold text-emerald-950 transition hover:bg-lime-200">
                            <x-icon name="calendar" class="size-4" /> Pesan Lapangan
                        </a>
                    @else
                        <a href="{{ route('penyewa.status') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-300 px-5 py-3 text-sm font-semibold text-emerald-950 transition hover:bg-lime-200">
                            <x-icon name="shield-check" class="size-4" /> Lihat Status Akun
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-300 px-5 py-3 text-sm font-semibold text-emerald-950 transition hover:bg-lime-200">
                        <span>Daftar Sekarang</span>
                        <x-icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-emerald-700 bg-emerald-900/60 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>

        <div class="lg:col-span-5">
            <x-court-art />
        </div>
    </div>
</section>

<section id="lapangan" data-ajax-pagination="lapangan" class="mt-12">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Daftar lapangan</h2>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $lapangans->total() }} lapangan aktif siap dipesan.</p>
        </div>
        @auth
            @if (auth()->user()->role === 'penyewa' && auth()->user()->account_status === 'approved')
                <a class="btn-secondary" href="{{ route('penyewa.bookings.create') }}">
                    <span>Buat booking</span>
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            @endif
        @endauth
    </div>

    <div data-pagination-results="lapangan" aria-live="polite" class="grid gap-6 md:grid-cols-2">
        @forelse ($lapangans as $lapangan)
            @php
                $hasDiscount = $lapangan->hasActiveDiscount();
                $effectivePrice = $lapangan->effectiveHourlyPrice();
            @endphp
            <article class="surface-card flex flex-col overflow-hidden">
                <div class="relative">
                    @if ($lapangan->foto_path)
                        <img class="h-56 w-full object-cover" src="{{ Storage::url($lapangan->foto_path) }}" alt="Foto {{ $lapangan->nama_lapangan }}">
                    @else
                        <x-court-art variant="court-placeholder" class="h-56" />
                    @endif
                    @if ($hasDiscount)
                        <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1 rounded-lg bg-amber-500 px-2.5 py-1 text-xs font-bold tabular-nums text-slate-950 shadow-2xs">
                            <x-icon name="tag" class="size-3.5" />
                            -{{ $lapangan->diskon_persen }}%
                        </span>
                    @endif
                    <span class="absolute top-3.5 right-3.5 rounded-lg border border-slate-200/80 bg-white/95 px-2.5 py-1 text-xs font-semibold text-slate-800 shadow-2xs dark:border-slate-700 dark:bg-slate-900/95 dark:text-slate-100">
                        {{ $lapangan->jenis_lantai }}
                    </span>
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $lapangan->nama_lapangan }}</h3>
                        <x-status-badge status="aktif" />
                    </div>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        {{ $lapangan->deskripsi ?: 'Lapangan indoor yang terawat dan siap menemani permainan Anda.' }}
                    </p>
                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 dark:border-slate-800">
                        <div>
                            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Tarif sewa</span>
                            @if ($hasDiscount)
                                <p class="text-xs tabular-nums text-slate-400 line-through dark:text-slate-500">
                                    Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }} / jam
                                </p>
                            @endif
                            <p class="text-lg font-bold tabular-nums text-emerald-800 dark:text-emerald-400">
                                Rp{{ number_format($effectivePrice, 0, ',', '.') }}
                                <span class="text-sm font-normal text-slate-500 dark:text-slate-400">/ jam</span>
                            </p>
                        </div>
                        @auth
                            @if (auth()->user()->role === 'penyewa' && auth()->user()->account_status === 'approved')
                                <a href="{{ route('penyewa.bookings.create', ['lapangan' => $lapangan->id]) }}" class="btn-primary px-4 py-2 text-xs">
                                    <x-icon name="calendar" class="size-4" /> Pesan
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="btn-secondary px-4 py-2 text-xs">
                                Pesan <x-icon name="arrow-right" class="size-3.5" />
                            </a>
                        @endauth
                    </div>
                </div>
            </article>
        @empty
            <div class="surface-panel col-span-full flex items-center gap-4 p-6">
                <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <x-icon name="court" class="size-5" />
                </span>
                <div>
                    <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100">Lapangan segera hadir</h3>
                    <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">Saat ini belum ada lapangan aktif. Silakan cek kembali nanti.</p>
                </div>
            </div>
        @endforelse
    </div>
    <div data-pagination-links="lapangan" class="mt-8">{{ $lapangans->links() }}</div>
</section>

<section id="pengumuman" data-ajax-pagination="pengumuman" class="mt-12">
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Pengumuman</h2>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Informasi jadwal, promo, dan pembaruan fasilitas dari pengelola.</p>
    </div>

    <div data-pagination-results="pengumuman" aria-live="polite" class="grid gap-6 md:grid-cols-3">
        @forelse ($announcements as $announcement)
            <article class="surface-card flex flex-col overflow-hidden">
                @if ($announcement->media_path && $announcement->media_type === 'video')
                    <video controls class="h-48 w-full bg-slate-950 object-cover">
                        <source src="{{ Storage::url($announcement->media_path) }}">
                    </video>
                @elseif ($announcement->media_path)
                    <img class="h-48 w-full object-cover" src="{{ Storage::url($announcement->media_path) }}" alt="Media {{ $announcement->judul }}">
                @endif
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-center gap-1.5 text-xs font-medium tabular-nums text-emerald-700 dark:text-emerald-400">
                        <x-icon name="calendar" class="size-3.5" />
                        <span>{{ $announcement->created_at?->format('d M Y') }}</span>
                    </div>
                    <h3 class="mt-2 text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $announcement->judul }}</h3>
                    <p class="mt-2 line-clamp-4 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $announcement->isi }}</p>
                </div>
            </article>
        @empty
            <div class="surface-panel col-span-full flex items-center gap-4 p-6">
                <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <x-icon name="megaphone" class="size-5" />
                </span>
                <div>
                    <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100">Belum ada pengumuman baru</h3>
                    <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">Cek kembali nanti untuk melihat informasi terbaru dari admin.</p>
                </div>
            </div>
        @endforelse
    </div>
    <div data-pagination-links="pengumuman" class="mt-8">{{ $announcements->links() }}</div>
</section>
@endsection
