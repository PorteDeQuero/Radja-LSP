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

<div class="surface-panel mt-6 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[780px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                <tr>
                    <th class="px-5 py-3.5">Media</th>
                    <th class="px-5 py-3.5">Pengumuman</th>
                    <th class="px-5 py-3.5">Dibuat</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($announcements as $announcement)
                    <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                        <td class="px-5 py-4">
                            @if ($announcement->media_path && $announcement->media_type === 'video')
                                <a href="{{ Storage::url($announcement->media_path) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:border-emerald-300 hover:text-emerald-700 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:border-emerald-700 dark:hover:text-emerald-400">
                                    <x-icon name="video-camera" class="size-4" />
                                    <span>Lihat video</span>
                                </a>
                            @elseif ($announcement->media_path)
                                <a href="{{ Storage::url($announcement->media_path) }}" target="_blank" rel="noopener" class="block w-20 overflow-hidden rounded-lg border border-slate-200 bg-slate-50 transition hover:border-emerald-300 dark:border-slate-700 dark:bg-slate-950 dark:hover:border-emerald-700">
                                    <img class="h-12 w-20 object-cover" src="{{ Storage::url($announcement->media_path) }}" alt="{{ $announcement->judul }}">
                                </a>
                            @else
                                <span class="text-slate-400 dark:text-slate-600">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <strong class="font-semibold text-slate-900 dark:text-slate-100">{{ $announcement->judul }}</strong>
                            <p class="mt-1 line-clamp-2 max-w-md text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $announcement->isi }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="block text-slate-700 dark:text-slate-300">{{ $announcement->user?->name ?? 'Admin' }}</span>
                            <span class="block text-xs tabular-nums text-slate-500 dark:text-slate-400">{{ $announcement->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge :status="$announcement->is_published ? 'terbit' : 'draft'" />
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <a class="btn-secondary px-3 py-1.5 text-xs" href="{{ route('admin.announcements.edit', $announcement) }}">
                                    <x-icon name="pencil-square" class="size-4" />
                                    <span>Ubah</span>
                                </a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-danger px-3 py-1.5 text-xs">
                                        <x-icon name="trash" class="size-4" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500 dark:text-slate-400" colspan="5">Belum ada pengumuman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $announcements->links() }}</div>
@endsection
