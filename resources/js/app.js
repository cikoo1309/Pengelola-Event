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
    const storageKey = 'nexusai_admin_collapsed_sections';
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

const scannerContainer = document.querySelector('[data-attendance-url]');

if (scannerContainer) {
    const scanUrl = scannerContainer.dataset.attendanceUrl;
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

    const showResult = (message, success) => {
        result.textContent = message;
        result.classList.remove('hidden', 'border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-200', 'border-red-500/30', 'bg-red-500/10', 'text-red-200');
        result.classList.add(...(success
            ? ['border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-200']
            : ['border-red-500/30', 'bg-red-500/10', 'text-red-200']));
    };

    const submitTicket = async (ticketToken) => {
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
