@extends('layouts.admin')
@section('title', $lapangan->exists ? 'Ubah Lapangan' : 'Tambah Lapangan')
@section('content')
<div class="mx-auto max-w-2xl py-2">
    <div class="surface-panel p-7 sm:p-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">{{ $lapangan->exists ? 'Ubah lapangan' : 'Tambah lapangan' }}</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Lengkapi spesifikasi lapangan dan tarif sewa per jam.</p>
        </div>

        <form class="mt-6 space-y-5" method="POST" enctype="multipart/form-data" action="{{ $lapangan->exists ? route('admin.lapangans.update', $lapangan) : route('admin.lapangans.store') }}">
            @csrf
            @if ($lapangan->exists)
                @method('PUT')
            @endif

            <div>
                <label for="lapangan-nama" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama lapangan</label>
                <input id="lapangan-nama" class="field-input" name="nama_lapangan" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="lapangan-lantai" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Jenis lantai</label>
                    <input id="lapangan-lantai" class="field-input" name="jenis_lantai" value="{{ old('jenis_lantai', $lapangan->jenis_lantai) }}" required>
                </div>
                <div>
                    <label for="lapangan-harga" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Harga per jam (Rp)</label>
                    <input id="lapangan-harga" class="field-input" name="harga_per_jam" type="number" min="0" step="1000" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" required>
                </div>
            </div>

            <div>
                <label for="lapangan-foto" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Foto lapangan</label>
                <input id="lapangan-foto" class="field-file" name="foto" type="file" accept="image/*">
                @if ($lapangan->foto_path)
                    <img src="{{ Storage::url($lapangan->foto_path) }}" class="mt-3 h-36 rounded-xl border border-slate-200 object-cover dark:border-slate-800" alt="Foto lapangan">
                @endif
            </div>

            <div>
                <label for="lapangan-deskripsi" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Deskripsi</label>
                <textarea id="lapangan-deskripsi" class="field-input" rows="4" name="deskripsi">{{ old('deskripsi', $lapangan->deskripsi) }}</textarea>
            </div>

            <input type="hidden" name="is_active" value="0">
            <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-300">
                <input class="size-4 rounded border-slate-300 accent-emerald-700 dark:border-slate-700 dark:accent-emerald-500" type="checkbox" name="is_active" value="1" @checked(old('is_active', $lapangan->exists ? $lapangan->is_active : true))>
                <span>Aktif dan dapat dipesan</span>
            </label>

            <div class="flex flex-wrap gap-3 pt-2">
                <button class="btn-primary">
                    <x-icon name="check-circle" class="size-4" />
                    <span>Simpan</span>
                </button>
                <a class="btn-secondary" href="{{ route('admin.lapangans.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
