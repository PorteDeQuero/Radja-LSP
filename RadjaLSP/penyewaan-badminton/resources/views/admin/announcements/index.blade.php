@extends('layouts.admin')
@section('title', 'Kelola Pengumuman')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Pengumuman</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Kelola pengumuman publik untuk penyewa dengan gambar atau video.</p>
    </div>
    <a class="btn-primary" href="{{ route('admin.announcements.create') }}">
        <x-icon name="plus" class="size-4" />
        <span>Buat pengumuman</span>
    </a>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @forelse ($announcements as $announcement)
        <article class="surface-card flex flex-col overflow-hidden">
            @if ($announcement->media_path && $announcement->media_type === 'video')
                <video controls class="h-48 w-full bg-slate-950 object-cover">
                    <source src="{{ Storage::url($announcement->media_path) }}">
                </video>
            @elseif ($announcement->media_path)
                <img class="h-48 w-full object-cover" src="{{ Storage::url($announcement->media_path) }}" alt="{{ $announcement->judul }}">
            @endif
            <div class="flex flex-1 flex-col p-6">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $announcement->judul }}</h2>
                    <x-status-badge :status="$announcement->is_published ? 'terbit' : 'draft'" />
                </div>
                <p class="mt-2.5 line-clamp-3 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $announcement->isi }}</p>
                <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                    <a class="btn-secondary flex-1 px-3 py-2 text-xs" href="{{ route('admin.announcements.edit', $announcement) }}">
                        <x-icon name="pencil-square" class="size-4" />
                        <span>Ubah</span>
                    </a>
                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-danger px-3 py-2 text-xs">
                            <x-icon name="trash" class="size-4" />
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="surface-panel col-span-full flex items-center gap-3 p-6 text-sm text-slate-600 dark:text-slate-400">
            <x-icon name="information-circle" class="size-5 text-emerald-700 dark:text-emerald-400" />
            <span>Belum ada pengumuman.</span>
        </div>
    @endforelse
</div>

<div class="mt-8">{{ $announcements->links() }}</div>
@endsection
