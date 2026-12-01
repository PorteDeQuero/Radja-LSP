<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses ditolak · {{ config('app.name') }}</title>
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
    @vite(['resources/css/app.css'])
</head>
<body class="relative grid min-h-screen place-items-center p-6 text-slate-800 antialiased dark:text-slate-200">
    <x-backdrop />
    <main class="surface-panel w-full max-w-md p-8 text-center">
        <div class="mx-auto flex justify-center">
            <x-brand-mark class="size-11" />
        </div>
        <p class="mt-5 text-5xl font-bold tabular-nums tracking-tight text-emerald-800 dark:text-emerald-400">403</p>
        <h1 class="mt-2 text-xl font-bold text-slate-900 dark:text-slate-100">Akses ditolak</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
        <a class="btn-primary mt-6" href="{{ route('home') }}">
            <x-icon name="home" class="size-4" />
            <span>Kembali ke beranda</span>
        </a>
    </main>
</body>
</html>
