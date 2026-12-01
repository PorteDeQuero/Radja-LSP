@props(['status'])

@php
    $normalized = strtolower((string) $status);
    $styles = [
        'pending' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800/80 dark:bg-amber-950/70 dark:text-amber-300',
        'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/80 dark:bg-emerald-950/70 dark:text-emerald-300',
        'aktif' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/80 dark:bg-emerald-950/70 dark:text-emerald-300',
        'terbit' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/80 dark:bg-emerald-950/70 dark:text-emerald-300',
        'rejected' => 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800/80 dark:bg-rose-950/70 dark:text-rose-300',
        'nonaktif' => 'border-slate-200 bg-slate-100 text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300',
        'draft' => 'border-slate-200 bg-slate-100 text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300',
    ];
    $dotColors = [
        'pending' => 'bg-amber-500 dark:bg-amber-400',
        'approved' => 'bg-emerald-600 dark:bg-emerald-400',
        'aktif' => 'bg-emerald-600 dark:bg-emerald-400',
        'terbit' => 'bg-emerald-600 dark:bg-emerald-400',
        'rejected' => 'bg-rose-500 dark:bg-rose-400',
        'nonaktif' => 'bg-slate-400',
        'draft' => 'bg-slate-400',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold capitalize ' . ($styles[$normalized] ?? 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300')]) }}>
    <span class="size-1.5 rounded-full {{ $dotColors[$normalized] ?? 'bg-slate-400' }}"></span>
    {{ $slot->isNotEmpty() ? $slot : ucfirst((string) $status) }}
</span>
