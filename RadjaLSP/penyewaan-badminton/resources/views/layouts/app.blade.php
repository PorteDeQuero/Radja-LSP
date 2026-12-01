<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) · {{ config('app.name') }}</title>
    <script>
        (() => {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-x-hidden text-slate-800 antialiased dark:text-slate-200">
    <x-backdrop />

    @php
        $navLinkClass = function (string|array $patterns): string {
            $active = collect((array) $patterns)->contains(fn (string $pattern): bool => request()->routeIs($pattern));

            return $active
                ? 'inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-2 font-semibold text-emerald-900 transition dark:bg-emerald-950 dark:text-emerald-300'
                : 'inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white';
        };
    @endphp

    <header class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 backdrop-blur-xs dark:border-slate-800 dark:bg-slate-950/90">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <x-brand-mark />
                <div>
                    <span class="block text-base font-bold tracking-tight text-slate-900 dark:text-white">Sportify</span>
                    <span class="hidden text-[11px] font-medium tracking-wide text-slate-500 sm:block dark:text-slate-400">Badminton Court</span>
                </div>
            </a>

            <div class="flex items-center gap-2 md:hidden">
                <button
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="Aktifkan mode gelap"
                    class="inline-flex size-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    <x-icon name="moon" class="size-5 dark:hidden" />
                    <x-icon name="sun" class="hidden size-5 dark:block" />
                </button>
                <button
                    type="button"
                    data-nav-toggle
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="inline-flex size-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    <x-icon name="bars-3" data-icon-open class="size-5" />
                    <x-icon name="x-mark" data-icon-close class="hidden size-5" />
                </button>
            </div>

            <div class="hidden items-center justify-end gap-1 text-sm font-medium md:flex">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a class="{{ $navLinkClass('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">
                            <x-icon name="squares-2x2" class="size-4" /> Dashboard
                        </a>
                        <a class="{{ $navLinkClass('admin.accounts.*') }}" href="{{ route('admin.accounts.index') }}">
                            <x-icon name="users" class="size-4" /> Akun
                        </a>
                        <a class="{{ $navLinkClass('admin.bookings.*') }}" href="{{ route('admin.bookings.index') }}">
                            <x-icon name="calendar" class="size-4" /> Booking
                        </a>
                        <a class="{{ $navLinkClass('admin.payments.*') }}" href="{{ route('admin.payments.index') }}">
                            <x-icon name="credit-card" class="size-4" /> Pembayaran
                        </a>
                        <a class="{{ $navLinkClass('admin.lapangans.*') }}" href="{{ route('admin.lapangans.index') }}">
                            <x-icon name="court" class="size-4" /> Lapangan
                        </a>
                        <a class="{{ $navLinkClass('admin.announcements.*') }}" href="{{ route('admin.announcements.index') }}">
                            <x-icon name="megaphone" class="size-4" /> Pengumuman
                        </a>
                    @else
                        <a class="{{ $navLinkClass(['penyewa.dashboard', 'penyewa.bookings.index']) }}" href="{{ route('penyewa.dashboard') }}">
                            <x-icon name="clock" class="size-4" /> Riwayat
                        </a>
                        @if (auth()->user()->account_status === 'approved')
                            <a class="{{ $navLinkClass('penyewa.bookings.create') }}" href="{{ route('penyewa.bookings.create') }}">
                                <x-icon name="calendar" class="size-4" /> Booking Lapangan
                            </a>
                            <a class="{{ $navLinkClass('penyewa.announcements') }}" href="{{ route('penyewa.announcements') }}">
                                <x-icon name="megaphone" class="size-4" /> Pengumuman
                            </a>
                        @else
                            <a class="{{ $navLinkClass('penyewa.status') }}" href="{{ route('penyewa.status') }}">
                                <x-icon name="shield-check" class="size-4" /> Status Akun
                            </a>
                        @endif
                    @endif
                    <div class="mx-2 h-5 w-px bg-slate-200 dark:bg-slate-800"></div>
                    <button
                        type="button"
                        data-theme-toggle
                        aria-pressed="false"
                        aria-label="Aktifkan mode gelap"
                        class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                    >
                        <x-icon name="moon" class="size-4 dark:hidden" />
                        <x-icon name="sun" class="hidden size-4 dark:block" />
                    </button>
                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        <x-icon name="user-circle" class="size-4 text-emerald-700 dark:text-emerald-400" />
                        <span>{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-secondary px-3 py-1.5 text-xs">
                            <x-icon name="arrow-right-start-on-rectangle" class="size-4" />
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <a class="{{ $navLinkClass('login') }}" href="{{ route('login') }}">Masuk</a>
                    <button
                        type="button"
                        data-theme-toggle
                        aria-pressed="false"
                        aria-label="Aktifkan mode gelap"
                        class="ml-1 inline-flex size-9 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                    >
                        <x-icon name="moon" class="size-4 dark:hidden" />
                        <x-icon name="sun" class="hidden size-4 dark:block" />
                    </button>
                    <a class="btn-primary ml-1 px-4 py-2" href="{{ route('register') }}">
                        <span>Daftar Penyewa</span>
                    </a>
                @endauth
            </div>
        </nav>

        <div data-nav-drawer class="hidden border-t border-slate-200 bg-white px-5 py-4 md:hidden dark:border-slate-800 dark:bg-slate-950">
            <div class="flex flex-col gap-1.5 text-sm font-medium">
                @auth
                    <div class="mb-2 flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100">
                        <x-icon name="user-circle" class="size-5 text-emerald-700 dark:text-emerald-400" />
                        <span class="font-semibold">{{ auth()->user()->name }}</span>
                    </div>
                    @if (auth()->user()->role === 'admin')
                        <a class="{{ $navLinkClass('admin.dashboard') }}" href="{{ route('admin.dashboard') }}"><x-icon name="squares-2x2" class="size-4" /> Dashboard Admin</a>
                        <a class="{{ $navLinkClass('admin.accounts.*') }}" href="{{ route('admin.accounts.index') }}"><x-icon name="users" class="size-4" /> Akun Penyewa</a>
                        <a class="{{ $navLinkClass('admin.bookings.*') }}" href="{{ route('admin.bookings.index') }}"><x-icon name="calendar" class="size-4" /> Verifikasi Booking</a>
                        <a class="{{ $navLinkClass('admin.payments.*') }}" href="{{ route('admin.payments.index') }}"><x-icon name="credit-card" class="size-4" /> Verifikasi Pembayaran</a>
                        <a class="{{ $navLinkClass('admin.lapangans.*') }}" href="{{ route('admin.lapangans.index') }}"><x-icon name="court" class="size-4" /> Data Lapangan</a>
                        <a class="{{ $navLinkClass('admin.announcements.*') }}" href="{{ route('admin.announcements.index') }}"><x-icon name="megaphone" class="size-4" /> Pengumuman</a>
                    @else
                        <a class="{{ $navLinkClass(['penyewa.dashboard', 'penyewa.bookings.index']) }}" href="{{ route('penyewa.dashboard') }}"><x-icon name="clock" class="size-4" /> Riwayat Booking</a>
                        @if (auth()->user()->account_status === 'approved')
                            <a class="{{ $navLinkClass('penyewa.bookings.create') }}" href="{{ route('penyewa.bookings.create') }}"><x-icon name="calendar" class="size-4" /> Booking Lapangan</a>
                            <a class="{{ $navLinkClass('penyewa.announcements') }}" href="{{ route('penyewa.announcements') }}"><x-icon name="megaphone" class="size-4" /> Pengumuman</a>
                        @else
                            <a class="{{ $navLinkClass('penyewa.status') }}" href="{{ route('penyewa.status') }}"><x-icon name="shield-check" class="size-4" /> Status Akun</a>
                        @endif
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-slate-200 pt-3 dark:border-slate-800">
                        @csrf
                        <button class="btn-secondary w-full">
                            <x-icon name="arrow-right-start-on-rectangle" class="size-4" /> Keluar
                        </button>
                    </form>
                @else
                    <a class="{{ $navLinkClass('login') }}" href="{{ route('login') }}">Masuk</a>
                    <a class="btn-primary mt-1 w-full" href="{{ route('register') }}">Daftar Penyewa</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto min-h-[75vh] max-w-6xl px-5 py-8 sm:py-10">
        @if (session('success'))
            <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 dark:border-emerald-800/80 dark:bg-emerald-950/60 dark:text-emerald-200">
                <x-icon name="check-circle" class="mt-0.5 size-5 text-emerald-600 dark:text-emerald-400" />
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-900 dark:border-rose-800/80 dark:bg-rose-950/60 dark:text-rose-200">
                <x-icon name="x-circle" class="mt-0.5 size-5 text-rose-600 dark:text-rose-400" />
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950 dark:border-amber-800/80 dark:bg-amber-950/60 dark:text-amber-200">
                <x-icon name="exclamation-triangle" class="mt-0.5 size-5 text-amber-600 dark:text-amber-400" />
                <div>
                    <p class="font-semibold">Mohon periksa kembali data berikut:</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-12 border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-950">
        <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-3 px-5 py-6 text-sm text-slate-600 sm:flex-row sm:items-center dark:text-slate-400">
            <div class="flex items-center gap-2.5">
                <x-brand-mark class="size-8 rounded-lg" />
                <span>© {{ date('Y') }} <strong class="font-semibold text-slate-900 dark:text-slate-100">Sportify</strong> · Penyewaan lapangan badminton.</span>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                <x-icon name="clock" class="size-3.5 text-emerald-700 dark:text-emerald-400" />
                Buka setiap hari · 08.00–22.00
            </span>
        </div>
    </footer>
</body>
</html>
