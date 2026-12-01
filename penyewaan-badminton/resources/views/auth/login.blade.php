@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="mx-auto max-w-4xl py-4 sm:py-8">
    <div class="surface-panel grid overflow-hidden lg:grid-cols-12">
        <div class="flex flex-col justify-between bg-emerald-950 p-7 text-white lg:col-span-5 sm:p-8">
            <div class="flex items-center gap-2.5">
                <x-brand-mark class="size-8 rounded-lg border-emerald-700 bg-white" />
                <span class="text-sm font-bold tracking-tight text-white">Sportify Badminton</span>
            </div>

            <div class="my-6 overflow-hidden rounded-2xl border border-emerald-800/80 bg-emerald-900/40 p-2">
                <x-rally-gif
                    alt="Animasi rally badminton Sportify"
                    class="aspect-4/3 w-full rounded-xl border-0 shadow-none"
                />
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-lime-300">Selamat datang kembali</p>
                <h2 class="mt-1.5 text-xl font-bold tracking-tight text-white">Siap turun ke lapangan?</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-emerald-100/80">
                    Masuk untuk memantau riwayat booking, jadwal bermain, dan status pembayaran Anda.
                </p>
            </div>
        </div>

        <div class="p-7 lg:col-span-7 sm:p-9">
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1 text-xs font-semibold dark:border-slate-800 dark:bg-slate-950">
                <a href="{{ route('login') }}" class="rounded-lg bg-white px-4 py-2 text-slate-900 shadow-2xs dark:bg-slate-800 dark:text-white">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="rounded-lg px-4 py-2 text-slate-600 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    Daftar Akun
                </a>
            </div>

            <div class="mt-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Masuk ke akun</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Masukkan email dan kata sandi yang terdaftar.</p>
            </div>

            <form class="mt-6 space-y-4" method="POST" action="{{ route('login.post') }}">
                @csrf
                <div>
                    <label for="login-email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                    <input id="login-email" class="field-input" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>

                <div>
                    <label for="login-password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kata sandi</label>
                    <div class="relative mt-1.5">
                        <input id="login-password" class="field-input mt-0 pr-11" name="password" type="password" placeholder="••••••••" required>
                        <button
                            type="button"
                            data-password-toggle="login-password"
                            aria-label="Tampilkan kata sandi"
                            class="absolute inset-y-0 right-0 inline-flex w-10 cursor-pointer items-center justify-center text-slate-400 transition hover:text-slate-700 dark:text-slate-500 dark:hover:text-slate-200"
                        >
                            <x-icon name="eye" data-eye-open class="size-4" />
                            <x-icon name="eye-slash" data-eye-closed class="hidden size-4" />
                        </button>
                    </div>
                </div>

                <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600 dark:text-slate-400">
                    <input class="size-4 rounded border-slate-300 accent-emerald-700 dark:border-slate-700 dark:accent-emerald-500" name="remember" type="checkbox" value="1">
                    <span>Ingat saya</span>
                </label>

                <button class="btn-primary w-full py-2.5">
                    <span>Masuk</span>
                    <x-icon name="arrow-right" class="size-4" />
                </button>
            </form>

            <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600 dark:border-slate-800 dark:text-slate-400">
                Belum punya akun?
                <a class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400" href="{{ route('register') }}">Daftar penyewa</a>
            </p>
        </div>
    </div>
</div>
@endsection
