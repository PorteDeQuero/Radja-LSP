@extends('layouts.admin')
@section('title', $announcement->exists ? 'Ubah Pengumuman' : 'Buat Pengumuman')
@section('content')
<div class="mx-auto max-w-2xl py-2">
    <div class="surface-panel p-7 sm:p-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">{{ $announcement->exists ? 'Ubah pengumuman' : 'Buat pengumuman' }}</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Bagikan info jadwal, promo, atau pengumuman penting lainnya.</p>
        </div>

        <form class="mt-6 space-y-5" method="POST" enctype="multipart/form-data" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
            @csrf
            @if ($announcement->exists)
                @method('PUT')
            @endif

            <div>
                <label for="announcement-judul" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Judul</label>
                <input id="announcement-judul" class="field-input" name="judul" value="{{ old('judul', $announcement->judul) }}" required>
            </div>

            <div>
                <label for="announcement-isi" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Isi</label>
                <textarea id="announcement-isi" class="field-input" name="isi" rows="6" required>{{ old('isi', $announcement->isi) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="announcement-media" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Media gambar/video</label>
                    <input id="announcement-media" class="field-file" name="media" type="file" accept="image/*,video/mp4,video/webm,video/quicktime">
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Ukuran maksimal 20 MB.</p>
                </div>

                <div>
                    <label for="announcement-media-type" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Jenis media</label>
                    <select id="announcement-media-type" class="field-input" name="media_type">
                        <option value="">Tanpa media</option>
                        <option value="image" @selected(old('media_type', $announcement->media_type) === 'image')>Gambar</option>
                        <option value="video" @selected(old('media_type', $announcement->media_type) === 'video')>Video</option>
                    </select>
                </div>
            </div>

            @if ($announcement->media_path)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-950/60">
                    @if ($announcement->media_type === 'video')
                        <video controls class="max-h-64 rounded-lg">
                            <source src="{{ Storage::url($announcement->media_path) }}">
                        </video>
                    @else
                        <img src="{{ Storage::url($announcement->media_path) }}" alt="Media saat ini" class="max-h-64 rounded-lg object-cover">
                    @endif
                </div>
            @endif

            <input type="hidden" name="is_published" value="0">
            <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-300">
                <input class="size-4 rounded border-slate-300 accent-emerald-700 dark:border-slate-700 dark:accent-emerald-500" type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->exists ? $announcement->is_published : true))>
                <span>Terbitkan ke penyewa</span>
            </label>

            <div class="flex flex-wrap gap-3 pt-2">
                <button class="btn-primary">
                    <x-icon name="check-circle" class="size-4" />
                    <span>Simpan</span>
                </button>
                <a class="btn-secondary" href="{{ route('admin.announcements.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
