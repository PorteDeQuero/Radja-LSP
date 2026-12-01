@extends('layouts.penyewa')
@section('title', 'Booking Lapangan')
@section('content')
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Booking lapangan</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Pilih lapangan, tanggal, dan jam bermain minimal 1 jam.</p>
    </div>
    <a href="{{ route('penyewa.bookings.index') }}" class="btn-secondary px-4 py-2 text-xs">
        <x-icon name="clock" class="size-4" />
        <span>Riwayat booking</span>
    </a>
</div>

@if ($lapangans->isEmpty())
    <div class="surface-panel flex flex-wrap items-center justify-between gap-4 p-6">
        <div class="flex items-center gap-4">
            <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                <x-icon name="court" class="size-5" />
            </span>
            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">Belum ada lapangan aktif</h2>
                <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">Saat ini belum ada lapangan yang tersedia untuk dipesan.</p>
            </div>
        </div>
        <a href="{{ route('home') }}" class="btn-secondary px-4 py-2 text-xs">Kembali ke beranda</a>
    </div>
@else
    @php
        $selectedLapangan = old('lapangan_id', request('lapangan') ?? $lapangans->first()->id);
        $defaultDate = old('tanggal', now()->toDateString());
        $defaultStart = old('jam_mulai', '09:00');
        $defaultEnd = old('jam_selesai', '10:00');
    @endphp

    <form
        method="POST"
        action="{{ route('penyewa.bookings.store') }}"
        data-booking-form
        data-booked-slots='@json($approvedBookings)'
        class="grid items-start gap-6 lg:grid-cols-12"
    >
        @csrf

        <div class="space-y-5 lg:col-span-7">
            <section class="surface-panel p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">1. Pilih lapangan</h2>
                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $lapangans->count() }} tersedia</span>
                </div>

                <div class="mt-3.5 grid gap-3 sm:grid-cols-2">
                    @foreach ($lapangans as $lapangan)
                        @php
                            $hasDiscount = $lapangan->hasActiveDiscount();
                            $effectivePrice = $lapangan->effectiveHourlyPrice();
                            $isChecked = (string) $selectedLapangan === (string) $lapangan->id;
                        @endphp
                        <label class="group relative block cursor-pointer">
                            <input
                                type="radio"
                                name="lapangan_id"
                                value="{{ $lapangan->id }}"
                                data-court-name="{{ $lapangan->nama_lapangan }}"
                                data-court-floor="{{ $lapangan->jenis_lantai }}"
                                data-price="{{ (int) round($effectivePrice) }}"
                                data-discount="{{ $hasDiscount ? $lapangan->diskon_persen : 0 }}"
                                class="peer"
                                style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);"
                                @checked($isChecked)
                                required
                            >
                            <div
                                data-court-card
                                class="flex items-center gap-3.5 rounded-xl border p-3.5 transition {{ $isChecked ? 'border-emerald-600 bg-emerald-50/40 dark:border-emerald-500 dark:bg-emerald-950/30' : 'border-slate-200 bg-white hover:border-emerald-300 dark:border-slate-800 dark:bg-slate-950/60 dark:hover:border-emerald-700' }}"
                            >
                                @if ($lapangan->foto_path)
                                    <img src="{{ Storage::url($lapangan->foto_path) }}" alt="{{ $lapangan->nama_lapangan }}" class="size-12 shrink-0 rounded-lg object-cover">
                                @else
                                    <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-lg bg-emerald-950 text-lime-300">
                                        <x-icon name="court" class="size-5" />
                                    </span>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $lapangan->nama_lapangan }}</p>
                                        @if ($hasDiscount)
                                            <span class="shrink-0 rounded-md bg-amber-500 px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-slate-950">
                                                -{{ $lapangan->diskon_persen }}%
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $lapangan->jenis_lantai }}</p>
                                    <div class="mt-1 flex items-baseline gap-1.5">
                                        <span class="text-xs font-bold tabular-nums text-emerald-700 dark:text-emerald-400">
                                            Rp{{ number_format($effectivePrice, 0, ',', '.') }}/jam
                                        </span>
                                        @if ($hasDiscount)
                                            <span class="text-[11px] tabular-nums text-slate-400 line-through dark:text-slate-500">
                                                Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </section>

            <section class="surface-panel p-5 sm:p-6">
                <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">2. Tanggal & jam bermain</h2>

                <div class="mt-4 flex flex-wrap items-end gap-3">
                    <div class="min-w-[180px] flex-1">
                        <label for="booking-tanggal" class="block text-xs font-medium text-slate-600 dark:text-slate-400">Tanggal bermain</label>
                        <input
                            id="booking-tanggal"
                            name="tanggal"
                            type="date"
                            min="{{ now()->toDateString() }}"
                            value="{{ $defaultDate }}"
                            class="field-input tabular-nums"
                            required
                        >
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ([['Hari ini', 0], ['Besok', 1], ['Lusa', 2]] as [$label, $days])
                            <button
                                type="button"
                                data-date-preset="{{ now()->addDays($days)->toDateString() }}"
                                class="btn-secondary px-3 py-2.5 text-xs"
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-medium text-slate-600 dark:text-slate-400">Pilih jam mulai (08.00–21.00)</p>
                        <div class="flex items-center gap-3 text-[11px] text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-1"><span class="size-2 rounded-full bg-slate-300 dark:bg-slate-600"></span> Tersedia</span>
                            <span class="inline-flex items-center gap-1"><span class="size-2 rounded-full bg-emerald-600"></span> Dipilih</span>
                            <span class="inline-flex items-center gap-1"><span class="size-2 rounded-full bg-rose-400"></span> Terisi</span>
                        </div>
                    </div>

                    <div class="mt-2.5 flex flex-wrap gap-2">
                        @for ($hour = 8; $hour <= 21; $hour++)
                            @php $slotTime = sprintf('%02d:00', $hour); @endphp
                            <button
                                type="button"
                                data-time-slot="{{ $slotTime }}"
                                class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold tabular-nums text-slate-700 transition hover:border-emerald-400 hover:bg-emerald-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200 dark:hover:border-emerald-600 dark:hover:bg-emerald-950/60"
                            >
                                {{ $slotTime }}
                            </button>
                        @endfor
                    </div>
                </div>

                <div class="mt-5 grid gap-4 border-t border-slate-100 pt-4 sm:grid-cols-2 dark:border-slate-800">
                    <div>
                        <label for="booking-mulai" class="block text-xs font-medium text-slate-600 dark:text-slate-400">Jam mulai</label>
                        <input id="booking-mulai" name="jam_mulai" type="time" value="{{ $defaultStart }}" class="field-input tabular-nums" required>
                    </div>
                    <div>
                        <label for="booking-selesai" class="block text-xs font-medium text-slate-600 dark:text-slate-400">Jam selesai</label>
                        <input id="booking-selesai" name="jam_selesai" type="time" value="{{ $defaultEnd }}" class="field-input tabular-nums" required>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Durasi cepat:</span>
                    @foreach ([['1 Jam', 60], ['2 Jam', 120], ['3 Jam', 180]] as [$label, $mins])
                        <button
                            type="button"
                            data-duration-preset="{{ $mins }}"
                            class="cursor-pointer rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:border-emerald-700 dark:hover:bg-emerald-950 dark:hover:text-emerald-300"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="lg:col-span-5">
            <div class="surface-panel p-5 sm:p-6">
                <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">Ringkasan booking</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Harga dihitung otomatis sesuai durasi sewa.</p>

                <dl class="mt-4 space-y-2.5 border-t border-slate-100 pt-4 text-sm dark:border-slate-800">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500 dark:text-slate-400">Lapangan</dt>
                        <dd data-summary-court class="text-right font-semibold text-slate-900 dark:text-slate-100">—</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500 dark:text-slate-400">Tanggal</dt>
                        <dd data-summary-date class="text-right font-medium tabular-nums text-slate-800 dark:text-slate-200">—</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500 dark:text-slate-400">Jam main</dt>
                        <dd data-summary-time class="text-right font-medium tabular-nums text-slate-800 dark:text-slate-200">—</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500 dark:text-slate-400">Durasi</dt>
                        <dd data-estimate-duration class="text-right font-semibold tabular-nums text-slate-900 dark:text-slate-100">—</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500 dark:text-slate-400">Tarif per jam</dt>
                        <dd data-summary-rate class="text-right font-medium tabular-nums text-slate-800 dark:text-slate-200">—</dd>
                    </div>
                </dl>

                <div data-booking-estimate class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-800/80 dark:bg-emerald-950/50">
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-800 dark:text-emerald-300">Estimasi total</span>
                        <span data-estimate-total class="text-xl font-bold tabular-nums text-emerald-900 dark:text-emerald-300">—</span>
                    </div>
                    <p data-estimate-note class="mt-1 text-xs text-slate-600 dark:text-slate-400"></p>
                </div>

                <div data-conflict-warning class="mt-3 hidden rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-800 dark:border-rose-800/80 dark:bg-rose-950/60 dark:text-rose-200">
                    Rentang jam yang dipilih berbenturan dengan jadwal yang sudah disetujui. Silakan pilih jam lain.
                </div>

                <button type="submit" class="btn-primary mt-5 w-full py-2.5">
                    <x-icon name="check-circle" class="size-4" />
                    <span>Kirim booking</span>
                </button>

                <p class="mt-3 text-center text-xs text-slate-500 dark:text-slate-400">
                    Setelah disetujui admin, unggah bukti bayar di menu <strong class="font-medium text-slate-700 dark:text-slate-300">Riwayat</strong>.
                </p>
            </div>
        </aside>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const bookingForm = document.querySelector('[data-booking-form]');
            if (!bookingForm || bookingForm.dataset.bookingBound === '1') {
                return;
            }
            bookingForm.dataset.bookingBound = '1';

            const courtRadios = bookingForm.querySelectorAll('input[name="lapangan_id"]');
            const dateInput = bookingForm.querySelector('[name="tanggal"]');
            const startInput = bookingForm.querySelector('[name="jam_mulai"]');
            const endInput = bookingForm.querySelector('[name="jam_selesai"]');
            const durationEl = bookingForm.querySelector('[data-estimate-duration]');
            const totalEl = bookingForm.querySelector('[data-estimate-total]');
            const noteEl = bookingForm.querySelector('[data-estimate-note]');
            const summaryCourtEl = bookingForm.querySelector('[data-summary-court]');
            const summaryDateEl = bookingForm.querySelector('[data-summary-date]');
            const summaryTimeEl = bookingForm.querySelector('[data-summary-time]');
            const summaryRateEl = bookingForm.querySelector('[data-summary-rate]');
            const conflictWarning = bookingForm.querySelector('[data-conflict-warning]');
            const slotButtons = bookingForm.querySelectorAll('[data-time-slot]');
            let bookedSlots = [];

            try {
                bookedSlots = JSON.parse(bookingForm.dataset.bookedSlots || '[]');
            } catch {
                bookedSlots = [];
            }

            const parseMinutes = (value) => {
                if (!value || !value.includes(':')) {
                    return null;
                }
                const [hours, minutes] = value.split(':').map(Number);
                return Number.isNaN(hours) || Number.isNaN(minutes) ? null : hours * 60 + minutes;
            };

            const formatTime = (totalMinutes) => {
                const clamped = Math.min(23 * 60 + 59, Math.max(0, totalMinutes));
                const h = String(Math.floor(clamped / 60)).padStart(2, '0');
                const m = String(clamped % 60).padStart(2, '0');
                return `${h}:${m}`;
            };

            const formatRupiah = (amount) =>
                new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0,
                }).format(amount);

            const overlapsRange = (startA, endA, startB, endB) => startA < endB && endA > startB;

            const updateBookingUI = () => {
                const selectedCourt = bookingForm.querySelector('input[name="lapangan_id"]:checked');
                const dateStr = dateInput?.value || '';
                const startMin = parseMinutes(startInput?.value || '');
                const endMin = parseMinutes(endInput?.value || '');
                const courtId = selectedCourt?.value || '';
                const hourlyRate = Number(selectedCourt?.dataset.price || 0);
                const discountPct = Number(selectedCourt?.dataset.discount || 0);
                const conflicts = courtId && dateStr
                    ? bookedSlots.filter((item) => String(item.lapangan_id) === String(courtId) && item.tanggal === dateStr)
                    : [];

                courtRadios.forEach((radio) => {
                    const card = radio.closest('label')?.querySelector('[data-court-card]');
                    if (!card) {
                        return;
                    }
                    card.classList.toggle('border-emerald-600', radio.checked);
                    card.classList.toggle('bg-emerald-50/40', radio.checked);
                    card.classList.toggle('dark:border-emerald-500', radio.checked);
                    card.classList.toggle('dark:bg-emerald-950/30', radio.checked);
                    card.classList.toggle('border-slate-200', !radio.checked);
                    card.classList.toggle('bg-white', !radio.checked);
                    card.classList.toggle('dark:border-slate-800', !radio.checked);
                    card.classList.toggle('dark:bg-slate-950/60', !radio.checked);
                });

                if (summaryCourtEl) {
                    summaryCourtEl.textContent = selectedCourt
                        ? `${selectedCourt.dataset.courtName} (${selectedCourt.dataset.courtFloor})`
                        : '—';
                }

                if (summaryDateEl) {
                    if (dateStr) {
                        const parsedDate = new Date(`${dateStr}T00:00:00`);
                        summaryDateEl.textContent = Number.isNaN(parsedDate.getTime())
                            ? dateStr
                            : new Intl.DateTimeFormat('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' }).format(parsedDate);
                    } else {
                        summaryDateEl.textContent = '—';
                    }
                }

                if (summaryTimeEl) {
                    summaryTimeEl.textContent =
                        startInput?.value && endInput?.value ? `${startInput.value} – ${endInput.value}` : '—';
                }

                if (summaryRateEl) {
                    summaryRateEl.textContent = hourlyRate
                        ? `${formatRupiah(hourlyRate)}/jam${discountPct > 0 ? ` (-${discountPct}%)` : ''}`
                        : '—';
                }

                slotButtons.forEach((btn) => {
                    const slotStart = parseMinutes(btn.dataset.timeSlot || '');
                    if (slotStart === null) {
                        return;
                    }
                    const slotEnd = slotStart + 60;
                    const isOccupied = conflicts.some((c) => {
                        const cStart = parseMinutes(c.jam_mulai);
                        const cEnd = parseMinutes(c.jam_selesai);
                        return cStart !== null && cEnd !== null && overlapsRange(slotStart, slotEnd, cStart, cEnd);
                    });
                    const isSelected =
                        startMin !== null &&
                        endMin !== null &&
                        endMin > startMin &&
                        overlapsRange(slotStart, slotEnd, startMin, endMin);

                    btn.disabled = isOccupied;
                    btn.style.backgroundColor = isOccupied ? '#fff1f2' : isSelected ? '#047857' : '';
                    btn.style.borderColor = isOccupied ? '#fecdd3' : isSelected ? '#047857' : '';
                    btn.style.color = isOccupied ? '#fb7185' : isSelected ? '#ffffff' : '';
                    btn.style.textDecoration = isOccupied ? 'line-through' : '';
                });

                if (conflictWarning) {
                    const hasConflict =
                        startMin !== null &&
                        endMin !== null &&
                        endMin > startMin &&
                        conflicts.some((c) => {
                            const cStart = parseMinutes(c.jam_mulai);
                            const cEnd = parseMinutes(c.jam_selesai);
                            return cStart !== null && cEnd !== null && overlapsRange(startMin, endMin, cStart, cEnd);
                        });
                    conflictWarning.classList.toggle('hidden', !hasConflict);
                }

                if (!hourlyRate || startMin === null || endMin === null || !durationEl || !totalEl || !noteEl) {
                    return;
                }

                const diff = endMin - startMin;
                if (diff <= 0) {
                    durationEl.textContent = '—';
                    totalEl.textContent = '—';
                    noteEl.textContent = 'Jam selesai harus lebih lambat dari jam mulai.';
                    return;
                }

                const hours = Math.floor(diff / 60);
                const mins = diff % 60;
                const parts = [];
                if (hours > 0) parts.push(`${hours} jam`);
                if (mins > 0) parts.push(`${mins} menit`);
                durationEl.textContent = parts.join(' ');

                if (diff < 60) {
                    totalEl.textContent = '—';
                    noteEl.textContent = 'Durasi sewa minimal 1 jam.';
                    return;
                }

                totalEl.textContent = formatRupiah(Math.round((hourlyRate * diff) / 60));
                noteEl.textContent = 'Menunggu persetujuan admin sebelum pembayaran.';
            };

            slotButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.disabled || !startInput || !endInput) {
                        return;
                    }
                    const slotStart = parseMinutes(btn.dataset.timeSlot || '');
                    if (slotStart === null) {
                        return;
                    }
                    const prevStart = parseMinutes(startInput.value);
                    const prevEnd = parseMinutes(endInput.value);
                    const currentDuration = prevStart !== null && prevEnd !== null && prevEnd - prevStart >= 60 ? prevEnd - prevStart : 60;
                    startInput.value = formatTime(slotStart);
                    endInput.value = formatTime(slotStart + currentDuration);
                    updateBookingUI();
                });
            });

            bookingForm.querySelectorAll('[data-date-preset]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!dateInput) return;
                    dateInput.value = btn.dataset.datePreset || '';
                    updateBookingUI();
                });
            });

            bookingForm.querySelectorAll('[data-duration-preset]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!startInput || !endInput) return;
                    const mins = Number(btn.dataset.durationPreset || 60);
                    const startMin = parseMinutes(startInput.value) ?? 9 * 60;
                    if (!startInput.value) startInput.value = formatTime(startMin);
                    endInput.value = formatTime(startMin + mins);
                    updateBookingUI();
                });
            });

            courtRadios.forEach((radio) => radio.addEventListener('change', updateBookingUI));
            [dateInput, startInput, endInput].forEach((el) => {
                el?.addEventListener('change', updateBookingUI);
                el?.addEventListener('input', updateBookingUI);
            });
            updateBookingUI();
        });
    </script>
@endif
@endsection
