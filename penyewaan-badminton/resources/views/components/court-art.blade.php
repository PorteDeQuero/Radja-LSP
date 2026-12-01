@props(['variant' => 'hero'])

@if ($variant === 'court-placeholder')
    <div {{ $attributes->merge(['class' => 'relative flex h-52 items-center justify-center overflow-hidden bg-emerald-950']) }}>
        <svg class="pointer-events-none absolute inset-0 size-full text-emerald-200/15" viewBox="0 0 320 200" fill="none" aria-hidden="true">
            <rect x="24" y="20" width="272" height="160" rx="6" stroke="currentColor" stroke-width="1.5" />
            <rect x="42" y="20" width="236" height="160" stroke="currentColor" stroke-width="1.2" />
            <line x1="160" y1="20" x2="160" y2="180" stroke="currentColor" stroke-width="2" stroke-dasharray="4 4" />
            <line x1="115" y1="20" x2="115" y2="180" stroke="currentColor" stroke-width="1.2" />
            <line x1="205" y1="20" x2="205" y2="180" stroke="currentColor" stroke-width="1.2" />
            <line x1="24" y1="100" x2="115" y2="100" stroke="currentColor" stroke-width="1.2" />
            <line x1="205" y1="100" x2="296" y2="100" stroke="currentColor" stroke-width="1.2" />
        </svg>
        <div class="relative flex size-16 items-center justify-center rounded-2xl border border-emerald-700/80 bg-emerald-900/90 text-lime-200">
            <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 19a2.5 2.5 0 0 0 2.5-2.5H9.5A2.5 2.5 0 0 0 12 19Z" fill="currentColor" fill-opacity="0.2" />
                <path d="M9.5 16.5 6.5 6.5l3 1.5L12 4.5 14.5 8l3-1.5-3 10Z" />
                <path d="m10.5 16.5-1.5-8M13.5 16.5l1.5-8M8 11.5h8" />
            </svg>
        </div>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-emerald-800/80 bg-emerald-900/50 p-4 sm:p-5']) }}>
        <div class="relative overflow-hidden rounded-xl border border-emerald-700/60 bg-emerald-950/70 p-4">
            <svg class="h-40 w-full text-emerald-200/35 sm:h-44" viewBox="0 0 400 180" fill="none" aria-hidden="true">
                <rect x="18" y="14" width="364" height="152" rx="6" stroke="currentColor" stroke-width="1.6" />
                <rect x="42" y="14" width="316" height="152" stroke="currentColor" stroke-width="1.2" />
                <line x1="200" y1="14" x2="200" y2="166" stroke="#bef264" stroke-opacity="0.7" stroke-width="2" stroke-dasharray="5 5" />
                <line x1="142" y1="14" x2="142" y2="166" stroke="currentColor" stroke-width="1.1" />
                <line x1="258" y1="14" x2="258" y2="166" stroke="currentColor" stroke-width="1.1" />
                <line x1="18" y1="90" x2="142" y2="90" stroke="currentColor" stroke-width="1.1" />
                <line x1="258" y1="90" x2="382" y2="90" stroke="currentColor" stroke-width="1.1" />
                <line x1="36" y1="14" x2="36" y2="166" stroke="currentColor" stroke-opacity="0.4" stroke-width="1" />
                <line x1="364" y1="14" x2="364" y2="166" stroke="currentColor" stroke-opacity="0.4" stroke-width="1" />
            </svg>
        </div>

        <dl class="mt-4 grid grid-cols-3 divide-x divide-emerald-800/80 rounded-xl border border-emerald-800/80 bg-emerald-950/60 text-center">
            <div class="px-2 py-2.5">
                <dt class="text-[11px] font-medium text-emerald-200/80">Operasional</dt>
                <dd class="mt-0.5 text-xs font-semibold tabular-nums text-white sm:text-sm">08.00–22.00</dd>
            </div>
            <div class="px-2 py-2.5">
                <dt class="text-[11px] font-medium text-emerald-200/80">Min. sewa</dt>
                <dd class="mt-0.5 text-xs font-semibold tabular-nums text-white sm:text-sm">1 Jam</dd>
            </div>
            <div class="px-2 py-2.5">
                <dt class="text-[11px] font-medium text-emerald-200/80">Pembayaran</dt>
                <dd class="mt-0.5 text-xs font-semibold text-white sm:text-sm">Bank / QRIS</dd>
            </div>
        </dl>
    </div>
@endif
