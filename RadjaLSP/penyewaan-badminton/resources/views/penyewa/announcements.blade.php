@extends('layouts.penyewa')
@section('title', 'Pengumuman')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Pengumuman</h1>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Informasi jadwal operasional, pemeliharaan, dan kabar terbaru.</p>
</div>

<div id="pengumuman" data-ajax-pagination="pengumuman" data-pagination-results="pengumuman" aria-live="polite" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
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
                    <span>{{ $announcement->created_at->format('d M Y') }}</span>
                </div>
                <h2 class="mt-2 text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $announcement->judul }}</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $announcement->isi }}</p>
            </div>
        </article>
    @empty
        <div class="surface-panel col-span-full flex flex-wrap items-center justify-between gap-4 p-6">
            <div class="flex items-center gap-4">
                <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <x-icon name="megaphone" class="size-5" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">Belum ada pengumuman baru</h2>
                    <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">Semua informasi terbaru dari pengelola akan muncul di halaman ini.</p>
                </div>
            </div>
            <a class="btn-secondary px-4 py-2 text-xs" href="{{ route('penyewa.bookings.create') }}">Buat booking</a>
        </div>
    @endforelse
</div>

<div data-pagination-links="pengumuman" class="mt-8">{{ $announcements->links() }}</div>
@endsection
