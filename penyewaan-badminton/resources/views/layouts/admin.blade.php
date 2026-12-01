<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') · {{ config('app.name') }}</title>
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
<body class="min-h-screen bg-[#f4f6f9] text-slate-800 antialiased dark:bg-[#0b110f] dark:text-slate-200">
    @php
        $counts = $adminNavCounts ?? ['accounts' => 0, 'bookings' => 0, 'payments' => 0];
        $sidebarLinks = [
            [
                'group' => 'Ringkasan',
                'items' => [
                    ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'squares-2x2', 'tone' => 'text-sky-600 dark:text-sky-400', 'badge' => 0],
                ],
            ],
            [
                'group' => 'Verifikasi',
                'items' => [
                    ['route' => 'admin.accounts.index', 'pattern' => 'admin.accounts.*', 'label' => 'Akun Penyewa', 'icon' => 'users', 'tone' => 'text-emerald-600 dark:text-emerald-400', 'badge' => $counts['accounts']],
                    ['route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*', 'label' => 'Booking', 'icon' => 'calendar', 'tone' => 'text-amber-600 dark:text-amber-400', 'badge' => $counts['bookings']],
                    ['route' => 'admin.payments.index', 'pattern' => 'admin.payments.*', 'label' => 'Pembayaran', 'icon' => 'credit-card', 'tone' => 'text-violet-600 dark:text-violet-400', 'badge' => $counts['payments']],
                ],
            ],
            [
                'group' => 'Manajemen',
                'items' => [
                    ['route' => 'admin.lapangans.index', 'pattern' => 'admin.lapangans.*', 'label' => 'Data Lapangan', 'icon' => 'court', 'tone' => 'text-teal-600 dark:text-teal-400', 'badge' => 0],
                    ['route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'label' => 'Pengumuman', 'icon' => 'megaphone', 'tone' => 'text-rose-600 dark:text-rose-400', 'badge' => 0],
                ],
            ],
        ];
    @endphp

    <div data-admin-shell class="flex min-h-screen">
        <div data-admin-backdrop class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden" aria-hidden="true"></div>

        <aside
            data-admin-sidebar
            class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-all duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900"
            aria-label="Navigasi Admin"
        >
            <div class="flex h-16 items-center justify-between border-b border-slate-200 px-4 dark:border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                    <x-brand-mark class="size-9 shrink-0" />
                    <div data-sidebar-text class="min-w-0">
                        <span class="block truncate text-base font-bold tracking-tight text-slate-900 dark:text-white">Sportify</span>
                        <span class="block truncate text-[11px] font-medium text-slate-500 dark:text-slate-400">Admin Panel</span>
                    </div>
                </a>
                <button
                    type="button"
                    data-admin-sidebar-close
                    aria-label="Tutup menu sidebar"
                    class="inline-flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900 lg:hidden dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
                >
                    <x-icon name="x-mark" class="size-5" />
                </button>
            </div>

            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5">
                @foreach ($sidebarLinks as $section)
                    <div>
                        <p data-sidebar-text class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                            {{ $section['group'] }}
                        </p>
                        <div class="space-y-1">
                            @foreach ($section['items'] as $item)
                                @php $active = request()->routeIs($item['pattern']); @endphp
                                <a
                                    href="{{ route($item['route']) }}"
                                    title="{{ $item['label'] }}"
                                    class="group relative flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-emerald-50 font-semibold text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800/80 dark:hover:text-white' }}"
                                >
                                    @if ($active)
                                        <span class="absolute inset-y-1.5 left-0 w-1 rounded-r-full bg-emerald-600 dark:bg-emerald-400" aria-hidden="true"></span>
                                    @endif
                                    <span class="flex min-w-0 items-center gap-3">
                                        <x-icon :name="$item['icon']" class="size-5 shrink-0 {{ $active ? 'text-emerald-700 dark:text-emerald-400' : $item['tone'] }}" />
                                        <span data-sidebar-text class="truncate">{{ $item['label'] }}</span>
                                    </span>
                                    @if ($item['badge'] > 0)
                                        <span data-sidebar-text class="inline-flex min-w-5 items-center justify-center rounded-full bg-amber-100 px-1.5 py-0.5 text-[11px] font-semibold tabular-nums text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-slate-200 p-3 dark:border-slate-800">
                <a
                    href="{{ route('home') }}"
                    title="Lihat Situs Publik"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                >
                    <x-icon name="globe-alt" class="size-5 shrink-0 text-slate-500 dark:text-slate-400" />
                    <span data-sidebar-text class="truncate">Lihat Situs Publik</span>
                </a>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/95 px-4 backdrop-blur-xs sm:px-6 dark:border-slate-800 dark:bg-slate-900/95">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        data-admin-sidebar-toggle
                        aria-label="Alihkan navigasi samping"
                        class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                    >
                        <x-icon name="bars-3" class="size-5" />
                    </button>
                    <span class="truncate text-sm font-semibold text-slate-700 dark:text-slate-200">@yield('title', 'Dashboard Admin')</span>
                </div>

                <div class="flex items-center gap-2">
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

                    <div class="hidden items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs sm:inline-flex dark:border-slate-700 dark:bg-slate-800">
                        <x-icon name="user-circle" class="size-4 text-emerald-700 dark:text-emerald-400" />
                        <span class="font-semibold text-slate-800 dark:text-slate-200">{{ auth()->user()->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-secondary px-3 py-1.5 text-xs">
                            <x-icon name="arrow-right-start-on-rectangle" class="size-4" />
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-7">
                <div class="mx-auto max-w-7xl">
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
                </div>
            </main>

            <footer class="border-t border-slate-200 bg-white px-6 py-4 text-xs text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2">
                    <span>© {{ date('Y') }} Sportify Admin · Sistem Penyewaan Badminton</span>
                    <span>Panel Pengelolaan</span>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
