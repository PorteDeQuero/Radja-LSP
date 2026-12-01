@extends('layouts.admin')
@section('title', 'Kelola Lapangan')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Data lapangan</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Tambah, perbarui informasi, atur diskon berbatas waktu, atau ubah ketersediaan lapangan.</p>
    </div>
    <a class="btn-primary" href="{{ route('admin.lapangans.create') }}">
        <x-icon name="plus" class="size-4" />
        <span>Tambah lapangan</span>
    </a>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @forelse ($lapangans as $lapangan)
        @php
            $hasDiscount = $lapangan->hasActiveDiscount();
            $effectivePrice = $lapangan->effectiveHourlyPrice();
        @endphp
        <article class="surface-card flex flex-col overflow-hidden">
            <div class="relative">
                @if ($lapangan->foto_path)
                    <img class="h-48 w-full object-cover" src="{{ Storage::url($lapangan->foto_path) }}" alt="{{ $lapangan->nama_lapangan }}">
                @else
                    <x-court-art variant="court-placeholder" class="h-48" />
                @endif
                @if ($hasDiscount)
                    <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-lg bg-amber-500 px-2.5 py-1 text-xs font-bold tabular-nums text-slate-950 shadow-xs">
                        <x-icon name="tag" class="size-3.5" />
                        Diskon {{ $lapangan->diskon_persen }}%
                    </span>
                @endif
            </div>

            <div class="flex flex-1 flex-col p-6">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">{{ $lapangan->nama_lapangan }}</h2>
                    <x-status-badge :status="$lapangan->is_active ? 'aktif' : 'nonaktif'" />
                </div>

                <div class="mt-2 flex-1">
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        {{ $lapangan->jenis_lantai }} ·
                        @if ($hasDiscount)
                            <span class="tabular-nums text-slate-400 line-through dark:text-slate-500">Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</span>
                            <strong class="ml-1 font-semibold tabular-nums text-emerald-700 dark:text-emerald-400">Rp{{ number_format($effectivePrice, 0, ',', '.') }}/jam</strong>
                        @else
                            <strong class="font-semibold tabular-nums text-emerald-800 dark:text-emerald-400">Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam</strong>
                        @endif
                    </p>

                    @if ($hasDiscount && $lapangan->diskon_berakhir_at)
                        <div class="mt-3 flex items-center justify-between gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900 dark:border-amber-800/80 dark:bg-amber-950/60 dark:text-amber-200">
                            <div class="min-w-0">
                                <p class="font-semibold">Berhenti otomatis</p>
                                <p
                                    data-discount-countdown
                                    data-expires-at="{{ $lapangan->diskon_berakhir_at->toIso8601String() }}"
                                    class="truncate tabular-nums text-amber-800 dark:text-amber-300"
                                >
                                    s.d. {{ $lapangan->diskon_berakhir_at->format('d M Y H:i') }}
                                </p>
                            </div>
                            <form method="POST" action="{{ route('admin.lapangans.discount', $lapangan) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="diskon_persen" value="0">
                                <button type="submit" class="cursor-pointer rounded-lg border border-amber-300 bg-white px-2.5 py-1 text-[11px] font-semibold text-amber-900 transition hover:bg-amber-100 dark:border-amber-700 dark:bg-slate-900 dark:text-amber-200 dark:hover:bg-slate-800">
                                    Hentikan
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="mt-5 space-y-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                    <button
                        type="button"
                        data-discount-open
                        data-action="{{ route('admin.lapangans.discount', $lapangan) }}"
                        data-name="{{ $lapangan->nama_lapangan }}"
                        data-price="{{ (int) $lapangan->harga_per_jam }}"
                        data-percent="{{ $hasDiscount ? $lapangan->diskon_persen : '' }}"
                        data-expires="{{ $hasDiscount && $lapangan->diskon_berakhir_at ? $lapangan->diskon_berakhir_at->toIso8601String() : '' }}"
                        class="btn-secondary w-full px-3 py-2 text-xs"
                    >
                        <x-icon name="tag" class="size-4 text-amber-600 dark:text-amber-400" />
                        <span>{{ $hasDiscount ? 'Ubah diskon' : 'Berikan diskon' }}</span>
                    </button>

                    <div class="flex gap-2">
                        <a class="btn-secondary flex-1 px-3 py-2 text-xs" href="{{ route('admin.lapangans.edit', $lapangan) }}">
                            <x-icon name="pencil-square" class="size-4" />
                            <span>Ubah</span>
                        </a>
                        <form method="POST" action="{{ route('admin.lapangans.destroy', $lapangan) }}" onsubmit="return confirm('Hapus lapangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger px-3 py-2 text-xs">
                                <x-icon name="trash" class="size-4" />
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="surface-panel col-span-full flex items-center gap-3 p-6 text-sm text-slate-600 dark:text-slate-400">
            <x-icon name="information-circle" class="size-5 text-emerald-700 dark:text-emerald-400" />
            <span>Belum ada data lapangan.</span>
        </div>
    @endforelse
</div>

<div class="mt-8">{{ $lapangans->links() }}</div>

<div
    data-discount-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="discount-modal-title"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs"
>
    <div class="surface-panel w-full max-w-md p-6 sm:p-7">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 id="discount-modal-title" class="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100">Berikan diskon</h2>
                <p data-discount-court-name class="mt-0.5 text-sm text-slate-600 dark:text-slate-400"></p>
            </div>
            <button
                type="button"
                data-discount-close
                aria-label="Tutup modal diskon"
                class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
            >
                <x-icon name="x-mark" class="size-5" />
            </button>
        </div>

        <form method="POST" action="" data-discount-form class="mt-5 space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="diskon_berakhir_at_iso" data-discount-iso>

            <div>
                <label for="discount-percent" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Persentase diskon (%)</label>
                <input
                    id="discount-percent"
                    name="diskon_persen"
                    type="number"
                    min="1"
                    max="99"
                    step="1"
                    placeholder="Contoh: 20"
                    data-discount-percent-input
                    class="field-input tabular-nums"
                    required
                >
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950/60">
                <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <span>Harga normal</span>
                    <span data-discount-base-price class="tabular-nums font-medium text-slate-700 dark:text-slate-300">—</span>
                </div>
                <div class="mt-1.5 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <span>Potongan harga</span>
                    <span data-discount-cut-amount class="tabular-nums font-medium text-amber-700 dark:text-amber-400">—</span>
                </div>
                <div class="mt-2.5 flex items-center justify-between border-t border-slate-200 pt-2.5 dark:border-slate-800">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Harga setelah diskon</span>
                    <span data-discount-final-price class="text-base font-bold tabular-nums text-emerald-700 dark:text-emerald-400">—</span>
                </div>
            </div>

            <div>
                <label for="discount-expires" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Berhenti otomatis pada</label>
                <input
                    id="discount-expires"
                    name="diskon_berakhir_at"
                    type="datetime-local"
                    data-discount-expires-input
                    class="field-input tabular-nums"
                    required
                >
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach ([['+1 Jam', 60], ['+6 Jam', 360], ['+1 Hari', 1440], ['+3 Hari', 4320], ['+7 Hari', 10080]] as [$label, $minutes])
                        <button
                            type="button"
                            data-discount-preset="{{ $minutes }}"
                            class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-emerald-700 dark:hover:bg-emerald-950 dark:hover:text-emerald-300"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-2.5 pt-2">
                <button type="button" data-discount-close class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">
                    <x-icon name="check-circle" class="size-4" />
                    <span>Terapkan diskon</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.querySelector('[data-discount-modal]');
        if (!modal || modal.dataset.discountBound === '1') {
            return;
        }
        modal.dataset.discountBound = '1';

        const form = modal.querySelector('[data-discount-form]');
        const courtNameEl = modal.querySelector('[data-discount-court-name]');
        const percentInput = modal.querySelector('[data-discount-percent-input]');
        const expiresInput = modal.querySelector('[data-discount-expires-input]');
        const isoInput = modal.querySelector('[data-discount-iso]');
        const basePriceEl = modal.querySelector('[data-discount-base-price]');
        const cutAmountEl = modal.querySelector('[data-discount-cut-amount]');
        const finalPriceEl = modal.querySelector('[data-discount-final-price]');
        let currentBasePrice = 0;

        const formatRupiah = (amount) =>
            new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(amount);

        const toLocalDateTimeValue = (date) => {
            const pad = (n) => String(n).padStart(2, '0');
            return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
        };

        const syncIsoField = () => {
            if (!expiresInput || !isoInput) {
                return;
            }
            if (!expiresInput.value) {
                isoInput.value = '';
                return;
            }
            const parsed = new Date(expiresInput.value);
            isoInput.value = Number.isNaN(parsed.getTime()) ? '' : parsed.toISOString();
        };

        const updatePreview = () => {
            if (!basePriceEl || !cutAmountEl || !finalPriceEl || !percentInput) {
                return;
            }
            basePriceEl.textContent = `${formatRupiah(currentBasePrice)}/jam`;
            const pct = Number(percentInput.value);
            if (!Number.isFinite(pct) || pct <= 0 || pct >= 100) {
                cutAmountEl.textContent = '—';
                finalPriceEl.textContent = '—';
                return;
            }
            const cut = Math.round((currentBasePrice * pct) / 100);
            const finalPrice = Math.max(0, currentBasePrice - cut);
            cutAmountEl.textContent = `-${formatRupiah(cut)} (${pct}%)`;
            finalPriceEl.textContent = `${formatRupiah(finalPrice)}/jam`;
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.querySelectorAll('[data-discount-open]').forEach((btn) => {
            btn.addEventListener('click', () => {
                currentBasePrice = Number(btn.dataset.price || 0);
                if (form) {
                    form.action = btn.dataset.action || '';
                }
                if (courtNameEl) {
                    courtNameEl.textContent = btn.dataset.name || '';
                }
                if (percentInput) {
                    percentInput.value = btn.dataset.percent || '';
                }
                if (expiresInput) {
                    const now = new Date();
                    expiresInput.min = toLocalDateTimeValue(now);
                    if (btn.dataset.expires) {
                        const existingDate = new Date(btn.dataset.expires);
                        expiresInput.value = Number.isNaN(existingDate.getTime())
                            ? toLocalDateTimeValue(new Date(now.getTime() + 24 * 60 * 60 * 1000))
                            : toLocalDateTimeValue(existingDate);
                    } else {
                        expiresInput.value = toLocalDateTimeValue(new Date(now.getTime() + 24 * 60 * 60 * 1000));
                    }
                }
                syncIsoField();
                updatePreview();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                percentInput?.focus();
            });
        });

        modal.querySelectorAll('[data-discount-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const minutes = Number(btn.dataset.discountPreset || 0);
                if (!expiresInput || !minutes) {
                    return;
                }
                expiresInput.value = toLocalDateTimeValue(new Date(Date.now() + minutes * 60 * 1000));
                syncIsoField();
            });
        });

        percentInput?.addEventListener('input', updatePreview);
        expiresInput?.addEventListener('change', syncIsoField);
        form?.addEventListener('submit', syncIsoField);

        modal.querySelectorAll('[data-discount-close]').forEach((btn) => btn.addEventListener('click', closeModal));
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    });
</script>
@endsection
