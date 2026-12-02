document.addEventListener('DOMContentLoaded', () => {
    const syncThemeButtons = (isDark) => {
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        });
    };

    syncThemeButtons(document.documentElement.classList.contains('dark'));

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            syncThemeButtons(isDark);
        });
    });

    const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
    colorSchemeQuery.addEventListener('change', (event) => {
        if (localStorage.getItem('theme')) {
            return;
        }
        document.documentElement.classList.toggle('dark', event.matches);
        syncThemeButtons(event.matches);
    });

    const toggle = document.querySelector('[data-nav-toggle]');
    const drawer = document.querySelector('[data-nav-drawer]');

    if (toggle && drawer) {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            drawer.classList.toggle('hidden');
            toggle.querySelector('[data-icon-open]')?.classList.toggle('hidden');
            toggle.querySelector('[data-icon-close]')?.classList.toggle('hidden');
        });
    }

    const adminSidebar = document.querySelector('[data-admin-sidebar]');
    const adminBackdrop = document.querySelector('[data-admin-backdrop]');
    const adminToggle = document.querySelector('[data-admin-sidebar-toggle]');
    const adminClose = document.querySelector('[data-admin-sidebar-close]');

    if (adminSidebar && adminToggle) {
        const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

        const applyDesktopCollapsed = (collapsed) => {
            adminSidebar.classList.toggle('lg:w-64', !collapsed);
            adminSidebar.classList.toggle('lg:w-[72px]', collapsed);
            adminSidebar.querySelectorAll('[data-sidebar-text]').forEach((el) => {
                el.classList.toggle('lg:hidden', collapsed);
            });
        };

        if (localStorage.getItem('admin-sidebar-collapsed') === 'true') {
            applyDesktopCollapsed(true);
        }

        const closeMobileDrawer = () => {
            adminSidebar.classList.add('-translate-x-full');
            adminBackdrop?.classList.add('hidden');
        };

        const openMobileDrawer = () => {
            adminSidebar.classList.remove('-translate-x-full');
            adminBackdrop?.classList.remove('hidden');
        };

        adminToggle.addEventListener('click', () => {
            if (isDesktop()) {
                const nextCollapsed = localStorage.getItem('admin-sidebar-collapsed') !== 'true';
                localStorage.setItem('admin-sidebar-collapsed', String(nextCollapsed));
                applyDesktopCollapsed(nextCollapsed);
            } else if (adminSidebar.classList.contains('-translate-x-full')) {
                openMobileDrawer();
            } else {
                closeMobileDrawer();
            }
        });

        adminClose?.addEventListener('click', closeMobileDrawer);
        adminBackdrop?.addEventListener('click', closeMobileDrawer);
    }

    document.querySelectorAll('[data-chart-root]').forEach((chartRoot) => {
        const tooltip = chartRoot.querySelector('[data-chart-tooltip]');
        const tooltipDate = chartRoot.querySelector('[data-tooltip-date]');
        const tooltipValue = chartRoot.querySelector('[data-tooltip-value]');
        const tableToggle = chartRoot.querySelector('[data-chart-table-toggle]');
        const chartView = chartRoot.querySelector('[data-chart-view]');
        const tableView = chartRoot.querySelector('[data-chart-table]');
        const bars = chartRoot.querySelectorAll('[data-chart-bar]');

        const showTooltip = (bar) => {
            if (!tooltip || !tooltipDate || !tooltipValue) {
                return;
            }
            tooltipDate.textContent = bar.dataset.label || '';
            tooltipValue.textContent = `${bar.dataset.count || '0'} booking`;

            const rootRect = chartRoot.getBoundingClientRect();
            const barRect = bar.getBoundingClientRect();
            const left = barRect.left - rootRect.left + barRect.width / 2;
            const top = Math.max(8, barRect.top - rootRect.top - 48);

            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;
            tooltip.classList.remove('hidden');
        };

        const hideTooltip = () => {
            tooltip?.classList.add('hidden');
        };

        bars.forEach((bar) => {
            bar.addEventListener('pointerenter', () => showTooltip(bar));
            bar.addEventListener('focus', () => showTooltip(bar));
            bar.addEventListener('pointerleave', hideTooltip);
            bar.addEventListener('blur', hideTooltip);
        });

        tableToggle?.addEventListener('click', () => {
            const showingTable = !tableView?.classList.contains('hidden');
            tableView?.classList.toggle('hidden', showingTable);
            chartView?.classList.toggle('hidden', !showingTable);
            tableToggle.setAttribute('aria-pressed', String(!showingTable));
            const labelEl = tableToggle.querySelector('[data-toggle-label]');
            if (labelEl) {
                labelEl.textContent = showingTable ? 'Lihat tabel' : 'Lihat grafik';
            }
        });
    });

    const bookingForm = document.querySelector('[data-booking-form]');
    if (bookingForm && bookingForm.dataset.bookingBound !== '1') {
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
            if (Number.isNaN(hours) || Number.isNaN(minutes)) {
                return null;
            }
            return hours * 60 + minutes;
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

        const getSelectedCourt = () => bookingForm.querySelector('input[name="lapangan_id"]:checked');

        const getConflictsForSelection = (courtId, dateStr) =>
            bookedSlots.filter((item) => String(item.lapangan_id) === String(courtId) && item.tanggal === dateStr);

        const overlapsRange = (startA, endA, startB, endB) => startA < endB && endA > startB;

        const updateBookingUI = () => {
            const selectedCourt = getSelectedCourt();
            const dateStr = dateInput?.value || '';
            const startMin = parseMinutes(startInput?.value || '');
            const endMin = parseMinutes(endInput?.value || '');
            const courtId = selectedCourt?.value || '';
            const hourlyRate = Number(selectedCourt?.dataset.price || 0);
            const discountPct = Number(selectedCourt?.dataset.discount || 0);
            const conflicts = courtId && dateStr ? getConflictsForSelection(courtId, dateStr) : [];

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
                btn.classList.remove(
                    'border-emerald-600',
                    'bg-emerald-700',
                    'text-white',
                    'dark:border-emerald-500',
                    'dark:bg-emerald-600',
                    'border-rose-200',
                    'bg-rose-50',
                    'text-rose-400',
                    'line-through',
                    'cursor-not-allowed',
                    'dark:border-rose-900/70',
                    'dark:bg-rose-950/50',
                    'dark:text-rose-500'
                );

                if (isOccupied) {
                    btn.classList.add(
                        'border-rose-200',
                        'bg-rose-50',
                        'text-rose-400',
                        'line-through',
                        'cursor-not-allowed',
                        'dark:border-rose-900/70',
                        'dark:bg-rose-950/50',
                        'dark:text-rose-500'
                    );
                } else if (isSelected) {
                    btn.classList.add(
                        'border-emerald-600',
                        'bg-emerald-700',
                        'text-white',
                        'dark:border-emerald-500',
                        'dark:bg-emerald-600'
                    );
                }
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
                noteEl.className = 'mt-1.5 text-xs font-medium text-rose-700 dark:text-rose-400';
                return;
            }

            const hours = Math.floor(diff / 60);
            const mins = diff % 60;
            const parts = [];
            if (hours > 0) {
                parts.push(`${hours} jam`);
            }
            if (mins > 0) {
                parts.push(`${mins} menit`);
            }
            durationEl.textContent = parts.join(' ');

            if (diff < 60) {
                totalEl.textContent = '—';
                noteEl.textContent = 'Durasi sewa minimal 1 jam.';
                noteEl.className = 'mt-1.5 text-xs font-medium text-amber-700 dark:text-amber-400';
                return;
            }

            const estimatedTotal = Math.round((hourlyRate * diff) / 60);
            totalEl.textContent = formatRupiah(estimatedTotal);
            noteEl.textContent = 'Menunggu persetujuan admin sebelum pembayaran.';
            noteEl.className = 'mt-1.5 text-xs text-slate-600 dark:text-slate-400';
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
                if (!dateInput) {
                    return;
                }
                dateInput.value = btn.dataset.datePreset || '';
                updateBookingUI();
            });
        });

        bookingForm.querySelectorAll('[data-duration-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!startInput || !endInput) {
                    return;
                }
                const mins = Number(btn.dataset.durationPreset || 60);
                const startMin = parseMinutes(startInput.value) ?? 9 * 60;
                if (!startInput.value) {
                    startInput.value = formatTime(startMin);
                }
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
    }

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

    const discountModal = document.querySelector('[data-discount-modal]');
    if (discountModal && !discountModal.dataset.discountBound) {
        discountModal.dataset.discountBound = '1';
        const form = discountModal.querySelector('[data-discount-form]');
        const courtNameEl = discountModal.querySelector('[data-discount-court-name]');
        const percentInput = discountModal.querySelector('[data-discount-percent-input]');
        const expiresInput = discountModal.querySelector('[data-discount-expires-input]');
        const isoInput = discountModal.querySelector('[data-discount-iso]');
        const basePriceEl = discountModal.querySelector('[data-discount-base-price]');
        const cutAmountEl = discountModal.querySelector('[data-discount-cut-amount]');
        const finalPriceEl = discountModal.querySelector('[data-discount-final-price]');
        let currentBasePrice = 0;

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

        const updateDiscountPreview = () => {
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
            discountModal.classList.add('hidden');
            discountModal.classList.remove('flex');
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
                updateDiscountPreview();
                discountModal.classList.remove('hidden');
                discountModal.classList.add('flex');
                percentInput?.focus();
            });
        });

        discountModal.querySelectorAll('[data-discount-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const minutes = Number(btn.dataset.discountPreset || 0);
                if (!expiresInput || !minutes) {
                    return;
                }
                const target = new Date(Date.now() + minutes * 60 * 1000);
                expiresInput.value = toLocalDateTimeValue(target);
                syncIsoField();
            });
        });

        percentInput?.addEventListener('input', updateDiscountPreview);
        expiresInput?.addEventListener('change', syncIsoField);
        form?.addEventListener('submit', syncIsoField);

        discountModal.querySelectorAll('[data-discount-close]').forEach((btn) => {
            btn.addEventListener('click', closeModal);
        });
        discountModal.addEventListener('click', (event) => {
            if (event.target === discountModal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !discountModal.classList.contains('hidden')) {
                closeModal();
            }
        });
    }

    document.querySelectorAll('[data-payment-form]').forEach((form) => {
        const methodSelect = form.querySelector('select[name="metode_pembayaran"]');
        const instructions = form.querySelectorAll('[data-payment-method]');
        const proofField = form.querySelector('[data-payment-proof]');
        const proofInput = proofField?.querySelector('input[type="file"]');

        if (!methodSelect) {
            return;
        }

        const syncPaymentInstructions = () => {
            instructions.forEach((instruction) => {
                instruction.classList.toggle('hidden', instruction.dataset.paymentMethod !== methodSelect.value);
            });
            const needsProof = methodSelect.value !== 'Tunai';
            proofField?.classList.toggle('hidden', !needsProof);
            if (proofInput) {
                proofInput.required = needsProof;
            }
        };

        methodSelect.addEventListener('change', syncPaymentInstructions);
        syncPaymentInstructions();
    });

    const countdownEls = document.querySelectorAll('[data-discount-countdown]');
    if (countdownEls.length > 0) {
        const formatRemaining = (ms) => {
            const totalSeconds = Math.floor(ms / 1000);
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            if (days > 0) {
                return `Sisa ${days}h ${hours}j ${minutes}m`;
            }
            if (hours > 0) {
                return `Sisa ${hours}j ${minutes}m ${seconds}d`;
            }
            return `Sisa ${minutes}m ${seconds}d`;
        };

        let reloaded = false;
        const tickCountdowns = () => {
            const now = Date.now();
            countdownEls.forEach((el) => {
                const target = Date.parse(el.dataset.expiresAt || '');
                if (Number.isNaN(target)) {
                    return;
                }
                const diff = target - now;
                if (diff <= 0) {
                    el.textContent = 'Diskon berakhir';
                    if (!reloaded) {
                        reloaded = true;
                        window.setTimeout(() => window.location.reload(), 800);
                    }
                    return;
                }
                const endLabel = new Intl.DateTimeFormat('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    hour: '2-digit',
                    minute: '2-digit',
                }).format(target);
                el.textContent = `${formatRemaining(diff)} · s.d. ${endLabel}`;
            });
        };

        tickCountdowns();
        window.setInterval(tickCountdowns, 1000);
    }

    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        if (btn.dataset.passwordBound === '1') {
            return;
        }
        btn.dataset.passwordBound = '1';
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-password-toggle');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) {
                return;
            }
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', show);
            btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !show);
        });
    });

    const updatePaginatedContent = async (url, onlyKey = null, updateHistory = false) => {
        const sections = [...document.querySelectorAll('[data-ajax-pagination]')]
            .filter((section) => !onlyKey || section.dataset.ajaxPagination === onlyKey);

        if (sections.length === 0) {
            return false;
        }

        sections.forEach((section) => section.setAttribute('aria-busy', 'true'));

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) {
                throw new Error(`Pagination request failed with status ${response.status}`);
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const replacements = sections.map((section) => {
                const key = section.dataset.ajaxPagination;
                const resultsSelector = `[data-pagination-results="${key}"]`;
                const currentResults = section.matches(resultsSelector)
                    ? section
                    : section.querySelector(resultsSelector);
                const currentLinks = section.querySelector(`[data-pagination-links="${key}"]`);
                const nextSection = page.querySelector(`[data-ajax-pagination="${key}"]`);
                const nextResults = nextSection?.matches(resultsSelector)
                    ? nextSection
                    : nextSection?.querySelector(resultsSelector);
                const nextLinks = nextSection?.querySelector(`[data-pagination-links="${key}"]`);

                if (!currentResults || !currentLinks || !nextResults || !nextLinks) {
                    throw new Error(`Pagination content for "${key}" is missing`);
                }

                return { currentResults, currentLinks, nextResults, nextLinks };
            });

            replacements.forEach(({ currentResults, currentLinks, nextResults, nextLinks }) => {
                currentResults.innerHTML = nextResults.innerHTML;
                currentLinks.innerHTML = nextLinks.innerHTML;
            });

            if (updateHistory) {
                const currentState = window.history.state || {};
                window.history.replaceState(
                    { ...currentState, paginationScrollY: window.scrollY },
                    '',
                    window.location.href,
                );
                window.history.pushState({ pagination: onlyKey, paginationScrollY: window.scrollY }, '', url);
            }

            return true;
        } finally {
            sections.forEach((section) => section.removeAttribute('aria-busy'));
        }
    };

    document.addEventListener('click', (event) => {
        const link = event.target.closest('[data-pagination-links] a[href]');
        if (
            !link ||
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            link.target
        ) {
            return;
        }

        const key = link.closest('[data-pagination-links]')?.dataset.paginationLinks;
        const url = new URL(link.href, window.location.href);
        if (!key || url.origin !== window.location.origin || url.pathname !== window.location.pathname) {
            return;
        }

        event.preventDefault();
        updatePaginatedContent(url, key, true).catch(() => {
            window.location.assign(url.href);
        });
    });

    if (document.querySelector('[data-ajax-pagination]')) {
        window.history.scrollRestoration = 'manual';
        const currentState = window.history.state || {};
        window.history.replaceState(
            { ...currentState, paginationScrollY: window.scrollY },
            '',
            window.location.href,
        );

        window.addEventListener('popstate', (event) => {
            updatePaginatedContent(window.location.href)
                .then((updated) => {
                    if (updated && typeof event.state?.paginationScrollY === 'number') {
                        window.scrollTo(0, event.state.paginationScrollY);
                    }
                })
                .catch(() => {
                    window.location.reload();
                });
        });
    }
});
