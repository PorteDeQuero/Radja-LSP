@extends('layouts.penyewa')
@section('title', 'Status Akun')
@section('content')
<div class="mx-auto max-w-xl py-6">
    <div class="surface-panel p-7 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Status pendaftaran</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Halo, {{ $user->name }}</h1>
            </div>
            <x-status-badge :status="$user->account_status" />
        </div>

        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950/60">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Status akun Anda saat ini</p>
            <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                @if ($user->account_status === 'pending')
                    Admin sedang memeriksa pendaftaran Anda. Silakan kembali lagi nanti.
                @elseif ($user->account_status === 'approved')
                    Akun disetujui. Anda sudah dapat memesan lapangan.
                @else
                    Pendaftaran Anda belum disetujui. Silakan hubungi admin untuk informasi lebih lanjut.
                @endif
            </p>
        </div>

        @if ($user->account_status === 'approved')
            <a class="btn-primary mt-6" href="{{ route('penyewa.bookings.create') }}">
                <x-icon name="calendar" class="size-4" />
                <span>Mulai booking</span>
            </a>
        @endif
    </div>
</div>
@endsection
