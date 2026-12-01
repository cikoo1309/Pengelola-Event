import { Html5Qrcode, Html5QrcodeSupportedFormats } from 'html5-qrcode';

const siteNavbar = document.getElementById('site-navbar');

if (siteNavbar) {
    let scrollUpdateScheduled = false;

    const updateNavbarScrollState = () => {
        if (scrollUpdateScheduled) {
            return;
        }

        scrollUpdateScheduled = true;
        window.requestAnimationFrame(() => {
            siteNavbar.classList.toggle('is-scrolled', window.scrollY > 16);
            scrollUpdateScheduled = false;
        });
    };

    updateNavbarScrollState();
    window.addEventListener('scroll', updateNavbarScrollState, { passive: true });
}

if (document.getElementById('participant-pill-nav')) {
    import('./mountPillNav.js')
        .then(({ mountPillNav }) => mountPillNav())
        .catch((error) => console.error('PillNav gagal dimuat.', error));
}

const adminDashboard = document.querySelector('[data-admin-dashboard]');

if (adminDashboard) {
    const storageKey = 'aivent_admin_collapsed_sections';
    const sections = Array.from(adminDashboard.querySelectorAll('[data-admin-section]'));
    const collapseAllButton = adminDashboard.querySelector('[data-admin-collapse-all]');
    const expandAllButton = adminDashboard.querySelector('[data-admin-expand-all]');

    const readCollapsedSections = () => {
        try {
            const raw = window.localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : [];

            return Array.isArray(parsed) ? new Set(parsed) : new Set();
        } catch {
            return new Set();
        }
    };

    const saveCollapsedSections = (collapsedIds) => {
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(Array.from(collapsedIds)));
        } catch {
            // Abaikan jika penyimpanan lokal tidak tersedia.
        }
    };

    const collapsedIds = readCollapsedSections();

    const applySectionState = (section, collapsed) => {
        const toggleButton = section.querySelector('[data-admin-section-toggle]');
        const toggleLabel = toggleButton?.querySelector('[data-toggle-label]');
        const body = section.querySelector('[data-admin-section-body]');

        section.classList.toggle('is-collapsed', collapsed);

        if (toggleButton) {
            toggleButton.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        }

        if (toggleLabel) {
            toggleLabel.textContent = collapsed ? 'Buka' : 'Minimize';
        }

        if (body) {
            body.inert = collapsed;
            body.setAttribute('aria-hidden', collapsed ? 'true' : 'false');
        }
    };

    sections.forEach((section) => {
        const sectionId = section.dataset.adminSection;
        const forceOpen = section.dataset.forceOpen === 'true';

        if (forceOpen && sectionId) {
            collapsedIds.delete(sectionId);
        }

        const isCollapsed = Boolean(sectionId && collapsedIds.has(sectionId));
        applySectionState(section, isCollapsed);

        const toggleButton = section.querySelector('[data-admin-section-toggle]');

        toggleButton?.addEventListener('click', () => {
            const nextCollapsed = !section.classList.contains('is-collapsed');
            applySectionState(section, nextCollapsed);

            if (sectionId) {
                if (nextCollapsed) {
                    collapsedIds.add(sectionId);
                } else {
                    collapsedIds.delete(sectionId);
                }

                saveCollapsedSections(collapsedIds);
            }
        });
    });

    if (sections.some((section) => section.dataset.forceOpen === 'true')) {
        saveCollapsedSections(collapsedIds);
    }

    collapseAllButton?.addEventListener('click', () => {
        sections.forEach((section) => {
            const sectionId = section.dataset.adminSection;
            applySectionState(section, true);

            if (sectionId) {
                collapsedIds.add(sectionId);
            }
        });

        saveCollapsedSections(collapsedIds);
    });

    expandAllButton?.addEventListener('click', () => {
        sections.forEach((section) => {
            const sectionId = section.dataset.adminSection;
            applySectionState(section, false);

            if (sectionId) {
                collapsedIds.delete(sectionId);
            }
        });

        saveCollapsedSections(collapsedIds);
    });
}

const eventBrowser = document.querySelector('[data-event-browser]');

if (eventBrowser) {
    const searchInput = eventBrowser.querySelector('[data-event-search-input]');
    const modeButtons = Array.from(eventBrowser.querySelectorAll('[data-event-mode-button]'));
    const panels = Array.from(document.querySelectorAll('[data-event-panel]'));
    const resultCount = eventBrowser.querySelector('[data-event-result-count]');
    let activeMode = 'upcoming';

    const normalizeSearchText = (value) => value
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLocaleLowerCase('id-ID')
        .trim();

    const updateEventResults = () => {
        const query = normalizeSearchText(searchInput?.value ?? '');
        let visibleCount = 0;

        panels.forEach((panel) => {
            const isActivePanel = panel.dataset.eventPanel === activeMode;
            panel.hidden = !isActivePanel;

            const eventItems = Array.from(panel.querySelectorAll('[data-event-item]'));
            const emptyState = panel.querySelector('[data-event-empty-state]');
            const noResults = panel.querySelector('[data-event-no-results]');

            eventItems.forEach((eventItem) => {
                const searchableText = normalizeSearchText(eventItem.dataset.eventSearch ?? '');
                const matches = isActivePanel && searchableText.includes(query);
                eventItem.hidden = !matches;

                if (matches) {
                    visibleCount += 1;
                }
            });

            if (emptyState) {
                emptyState.hidden = query !== '';
            }

            if (noResults) {
                noResults.hidden = query === '' || !isActivePanel || visibleCount > 0;
            }
        });

        if (resultCount) {
            resultCount.textContent = `${visibleCount} event ditemukan`;
        }

        modeButtons.forEach((button) => {
            const isPressed = button.dataset.eventModeButton === activeMode;
            button.setAttribute('aria-pressed', String(isPressed));
            button.classList.toggle('border-[#ef233c]/50', isPressed);
            button.classList.toggle('bg-[#ef233c]/15', isPressed);
            button.classList.toggle('text-white', isPressed);
            button.classList.toggle('border-white/15', !isPressed);
            button.classList.toggle('bg-white/5', !isPressed);
            button.classList.toggle('text-zinc-300', !isPressed);
        });

        window.dispatchEvent(new Event('aivent:events-filtered'));
    };

    searchInput?.addEventListener('input', updateEventResults);
    modeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeMode = button.dataset.eventModeButton;
            updateEventResults();
        });
    });

    updateEventResults();
}

document.querySelectorAll('[data-bulk-selection-group]').forEach((selectionGroup) => {
    const checkboxes = Array.from(selectionGroup.querySelectorAll('[data-bulk-selection-item]'));
    const selectAll = selectionGroup.querySelector('[data-bulk-select-all]');
    const deleteButton = selectionGroup.querySelector('[data-bulk-delete-button]');

    if (!deleteButton) {
        return;
    }

    const updateSelection = () => {
        const selectedCount = checkboxes.filter((checkbox) => checkbox.checked).length;

        deleteButton.disabled = selectedCount === 0;
        deleteButton.textContent = `${deleteButton.dataset.label} (${selectedCount})`;

        if (selectAll) {
            selectAll.checked = checkboxes.length > 0 && selectedCount === checkboxes.length;
            selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
        }
    };

    checkboxes.forEach((checkbox) => checkbox.addEventListener('change', updateSelection));
    selectAll?.addEventListener('change', () => {
        checkboxes.forEach((checkbox) => {
            checkbox.checked = selectAll.checked;
        });
        updateSelection();
    });

    updateSelection();
});

const testimonialSection = document.querySelector('.testimonial-section');

if (testimonialSection) {
    const testimonialRails = Array.from(testimonialSection.querySelectorAll('.testimonial-rail'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let testimonialResizeFrame = null;

    const updateTestimonialRails = () => {
        if (reducedMotion.matches || window.matchMedia('(max-width: 639px)').matches) {
            testimonialSection.removeAttribute('data-marquee-ready');
            return;
        }

        testimonialSection.setAttribute('data-marquee-ready', 'true');

        testimonialRails.forEach((rail) => {
            const track = rail.querySelector('.testimonial-track');
            const firstSet = track?.querySelector('.testimonial-set');
            const cardCount = firstSet?.children.length ?? 0;

            if (!track || !firstSet || cardCount === 0) {
                return;
            }

            track.classList.remove('is-ready');
            track.style.animation = 'none';
            void track.offsetWidth;

            const railStyles = window.getComputedStyle(rail);
            const horizontalPadding = parseFloat(railStyles.paddingLeft) + parseFloat(railStyles.paddingRight);
            const availableWidth = rail.clientWidth - horizontalPadding;
            const setWidth = firstSet.getBoundingClientRect().width;

            while (track.scrollWidth < setWidth + availableWidth) {
                const duplicateSet = firstSet.cloneNode(true);
                duplicateSet.setAttribute('aria-hidden', 'true');
                track.append(duplicateSet);
            }

            if (track.querySelectorAll('.testimonial-set').length % 2 !== 0) {
                const duplicateSet = firstSet.cloneNode(true);
                duplicateSet.setAttribute('aria-hidden', 'true');
                track.append(duplicateSet);
            }

            track.style.setProperty('--testimonial-duration', `${Math.max(16, track.scrollWidth / 80)}s`);
            track.style.animation = '';
            void track.offsetWidth;
            track.classList.add('is-ready');
        });
    };

    const scheduleTestimonialUpdate = () => {
        if (testimonialResizeFrame !== null) {
            window.cancelAnimationFrame(testimonialResizeFrame);
        }

        testimonialResizeFrame = window.requestAnimationFrame(() => {
            testimonialResizeFrame = null;
            updateTestimonialRails();
        });
    };

    updateTestimonialRails();
    window.addEventListener('resize', scheduleTestimonialUpdate, { passive: true });
    reducedMotion.addEventListener('change', scheduleTestimonialUpdate);
}

const scannerContainer = document.querySelector('[data-attendance-url]');

if (scannerContainer) {
    const scannerEventSelect = document.getElementById('scanner-event-select');
    const actionSelect = document.getElementById('attendance-action');
    const startButton = document.getElementById('start-scanner');
    const stopButton = document.getElementById('stop-scanner');
    const cameraMessage = document.getElementById('camera-message');
    const result = document.getElementById('scan-result');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const scanner = new Html5Qrcode('qr-reader', {
        formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE],
    });
    let scannerRunning = false;
    let scanInProgress = false;

    if (scannerEventSelect) {
        const syncAttendanceUrl = () => {
            const selectedOption = scannerEventSelect.selectedOptions[0];

            if (selectedOption?.dataset.attendanceUrl) {
                scannerContainer.dataset.attendanceUrl = selectedOption.dataset.attendanceUrl;
            }
        };

        syncAttendanceUrl();
        scannerEventSelect.addEventListener('change', syncAttendanceUrl);
    }

    const showResult = (message, success) => {
        result.textContent = message;
        result.classList.remove('hidden', 'border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-200', 'border-red-500/30', 'bg-red-500/10', 'text-red-200');
        result.classList.add(...(success
            ? ['border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-200']
            : ['border-red-500/30', 'bg-red-500/10', 'text-red-200']));
    };

    const submitTicket = async (ticketToken) => {
        const scanUrl = scannerContainer.dataset.attendanceUrl;

        if (!scanUrl) {
            showResult('Pilih event terlebih dahulu sebelum memindai.', false);
            return;
        }

        if (scanInProgress) return;
        scanInProgress = true;

        if (scannerRunning) scanner.pause(true);

        try {
            const response = await fetch(scanUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    ticket_token: ticketToken.trim(),
                    action: actionSelect.value,
                }),
            });
            const payload = await response.json();

            if (!response.ok) {
                showResult(payload.message || `Scan gagal (HTTP ${response.status}).`, false);
                return;
            }

            const action = payload.action === 'check_in' ? 'absen masuk' : 'absen pulang';
            const attendanceMessage = `${payload.name} berhasil ${action} pada ${new Date(payload.recorded_at).toLocaleTimeString('id-ID')}.`;
            const surveyMessage = payload.action === 'check_out' ? ` ${payload.survey_email_message}` : '';
            showResult(`${attendanceMessage}${surveyMessage}`, payload.action !== 'check_out' || payload.survey_email_sent);
        } catch (error) {
            showResult(error instanceof Error ? `Tidak dapat menghubungi server: ${error.message}` : 'Tidak dapat menghubungi server.', false);
        } finally {
            window.setTimeout(() => {
                scanInProgress = false;
                if (scannerRunning) scanner.resume();
            }, 1200);
        }
    };

    startButton.addEventListener('click', async () => {
        if (!window.isSecureContext) {
            cameraMessage.textContent = 'Kamera membutuhkan HTTPS. Gunakan localhost saat pengembangan.';
            return;
        }

        try {
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                (decodedText) => submitTicket(decodedText),
                () => {},
            );
            scannerRunning = true;
            startButton.disabled = true;
            stopButton.disabled = false;
            cameraMessage.textContent = 'Kamera aktif. Arahkan ke QR tiket peserta.';
        } catch (error) {
            cameraMessage.textContent = error instanceof Error
                ? `Kamera tidak dapat dibuka: ${error.message}`
                : 'Kamera tidak dapat dibuka. Periksa izin browser.';
        }
    });

    stopButton.addEventListener('click', async () => {
        if (!scannerRunning) return;

        try {
            await scanner.stop();
            scanner.clear();
            scannerRunning = false;
            startButton.disabled = false;
            stopButton.disabled = true;
            cameraMessage.textContent = 'Kamera ditutup.';
        } catch (error) {
            cameraMessage.textContent = error instanceof Error
                ? `Kamera gagal ditutup: ${error.message}`
                : 'Kamera gagal ditutup.';
        }
    });

    document.getElementById('manual-scan-form').addEventListener('submit', (event) => {
        event.preventDefault();
        const input = document.getElementById('manual-ticket-token');
        submitTicket(input.value);
        input.value = '';
    });
}
