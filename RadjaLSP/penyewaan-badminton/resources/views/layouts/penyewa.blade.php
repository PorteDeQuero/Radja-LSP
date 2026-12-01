<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Area Penyewa') · {{ config('app.name') }}</title>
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
        $isApproved = auth()->user()->account_status === 'approved';
        $sidebarLinks = $isApproved
            ? [
                [
                    'group' => 'Aktivitas',
                    'items' => [
                        ['route' => 'penyewa.bookings.create', 'patterns' => ['penyewa.bookings.create'], 'label' => 'Booking Lapangan', 'icon' => 'calendar', 'tone' => 'text-emerald-600 dark:text-emerald-400'],
                        ['route' => 'penyewa.dashboard', 'patterns' => ['penyewa.dashboard', 'penyewa.bookings.index'], 'label' => 'Riwayat Booking', 'icon' => 'clock', 'tone' => 'text-sky-600 dark:text-sky-400'],
                    ],
                ],
                [
                    'group' => 'Informasi',
                    'items' => [
                        ['route' => 'penyewa.announcements', 'patterns' => ['penyewa.announcements'], 'label' => 'Pengumuman', 'icon' => 'megaphone', 'tone' => 'text-amber-600 dark:text-amber-400'],
                        ['route' => 'penyewa.status', 'patterns' => ['penyewa.status'], 'label' => 'Status Akun', 'icon' => 'shield-check', 'tone' => 'text-teal-600 dark:text-teal-400'],
                    ],
                ],
            ]
            : [
                [
                    'group' => 'Akun',
                    'items' => [
                        ['route' => 'penyewa.status', 'patterns' => ['penyewa.status'], 'label' => 'Status Akun', 'icon' => 'shield-check', 'tone' => 'text-amber-600 dark:text-amber-400'],
                        ['route' => 'penyewa.dashboard', 'patterns' => ['penyewa.dashboard', 'penyewa.bookings.index'], 'label' => 'Riwayat Booking', 'icon' => 'clock', 'tone' => 'text-sky-600 dark:text-sky-400'],
                    ],
                ],
            ];
    @endphp

    <div class="flex min-h-screen">
        <div data-admin-backdrop class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden" aria-hidden="true"></div>

        <aside
            data-admin-sidebar
            class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-all duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900"
            aria-label="Navigasi Penyewa"
        >
            <div class="flex h-16 items-center justify-between border-b border-slate-200 px-4 dark:border-slate-800">
                <a href="{{ $isApproved ? route('penyewa.dashboard') : route('penyewa.status') }}" class="flex min-w-0 items-center gap-3">
                    <x-brand-mark class="size-9 shrink-0" />
                    <div data-sidebar-text class="min-w-0">
                        <span class="block truncate text-base font-bold tracking-tight text-slate-900 dark:text-white">Sportify</span>
                        <span class="block truncate text-[11px] font-medium text-slate-500 dark:text-slate-400">Area Penyewa</span>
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
                                @php
                                    $active = collect($item['patterns'])->contains(fn (string $pattern): bool => request()->routeIs($pattern));
                                @endphp
                                <a
                                    href="{{ route($item['route']) }}"
                                    title="{{ $item['label'] }}"
                                    class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-emerald-50 font-semibold text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800/80 dark:hover:text-white' }}"
                                >
                                    @if ($active)
                                        <span class="absolute inset-y-1.5 left-0 w-1 rounded-r-full bg-emerald-600 dark:bg-emerald-400" aria-hidden="true"></span>
                                    @endif
                                    <x-icon :name="$item['icon']" class="size-5 shrink-0 {{ $active ? 'text-emerald-700 dark:text-emerald-400' : $item['tone'] }}" />
                                    <span data-sidebar-text class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-slate-200 p-3 dark:border-slate-800">
                <a
                    href="{{ route('home') }}"
                    title="Lihat Beranda"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                >
                    <x-icon name="globe-alt" class="size-5 shrink-0 text-slate-500 dark:text-slate-400" />
                    <span data-sidebar-text class="truncate">Lihat Beranda</span>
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
                    <span class="truncate text-sm font-semibold text-slate-700 dark:text-slate-200">@yield('title', 'Area Penyewa')</span>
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
                <div class="mx-auto max-w-6xl">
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
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2">
                    <span>© {{ date('Y') }} Sportify · Penyewaan lapangan badminton</span>
                    <span>Buka setiap hari · 08.00–22.00</span>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
