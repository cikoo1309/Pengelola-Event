<script>
    let heroTypingTimer = null;
    let fadeBlurObserver = null;
    function startHeroTypingAnimation() {
        const line1El = document.getElementById('typing-line-1');
        const line2PrefixEl = document.getElementById('typing-line-2-prefix');
        const line2AccentEl = document.getElementById('typing-line-2-accent');
        const cursorEl = document.getElementById('typing-cursor');
        if (!line1El || !line2PrefixEl || !line2AccentEl || !cursorEl) return;
        if (heroTypingTimer) {
            clearTimeout(heroTypingTimer);
            heroTypingTimer = null;
        }
        const line1Text = 'Artificial Intelligence';
        const line2PrefixText = 'for the ';
        const line2AccentText = 'Next Era';
        const totalChars = line1Text.length + line2PrefixText.length + line2AccentText.length;
        line1El.textContent = '';
        line2PrefixEl.textContent = '';
        line2AccentEl.textContent = '';
        line1El.after(cursorEl);
        cursorEl.classList.remove('hidden');
        let charIndex = 0;
        function typeNextCharacter() {
            if (charIndex < line1Text.length) {
                line1El.textContent += line1Text.charAt(charIndex);
            } else {
                if (charIndex === line1Text.length) {
                    line2AccentEl.after(cursorEl);
                }
                const line2Idx = charIndex - line1Text.length;
                if (line2Idx < line2PrefixText.length) {
                    line2PrefixEl.textContent += line2PrefixText.charAt(line2Idx);
                } else {
                    const accentIdx = line2Idx - line2PrefixText.length;
                    line2AccentEl.textContent += line2AccentText.charAt(accentIdx);
                }
            }
            charIndex++;
            if (charIndex < totalChars) {
                heroTypingTimer = setTimeout(typeNextCharacter, 50);
            } else {
                const existingUnderline = line2AccentEl.querySelector('.hero-typing-underline');
                if (existingUnderline) existingUnderline.remove();
                const underline = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                underline.className = 'hero-typing-underline absolute w-full h-2.5 -bottom-1.5 left-0 text-[#ef233c] opacity-75 pointer-events-none';
                underline.setAttribute('viewBox', '0 0 100 10');
                underline.setAttribute('preserveAspectRatio', 'none');
                const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', 'M0 5 Q 50 10 100 5');
                path.setAttribute('stroke', 'currentColor');
                path.setAttribute('stroke-width', '2.5');
                path.setAttribute('fill', 'none');
                underline.appendChild(path);
                line2AccentEl.appendChild(underline);
            }
        }
        heroTypingTimer = setTimeout(typeNextCharacter, 50);
    }
    function switchView(targetId) {
        document.querySelectorAll('.view-section').forEach(sec => {
            sec.classList.add('hidden');
            sec.classList.remove('block');
        });
        const activeSection = document.getElementById('view-' + targetId);
        if (activeSection) {
            activeSection.classList.remove('hidden');
            activeSection.classList.add('block');
        }
        document.querySelectorAll('.nav-pill').forEach(btn => {
            if (btn.dataset.target === targetId) {
                btn.classList.remove('text-zinc-400', 'hover:text-white', 'hover:bg-white/5');
                btn.classList.add('bg-[#ef233c]', 'text-white', 'shadow-[0_0_15px_rgba(239,35,60,0.4)]');
                btn.style.setProperty('--cta-glow', 'rgba(255, 255, 255, 0.38)');
            } else {
                btn.classList.add('text-zinc-400', 'hover:text-white', 'hover:bg-white/5');
                btn.classList.remove('bg-[#ef233c]', 'text-white', 'shadow-[0_0_15px_rgba(239,35,60,0.4)]');
                btn.style.setProperty('--cta-glow', 'rgba(239, 35, 60, 0.42)');
            }
        });
        window.scrollTo({ top: 0, behavior: 'smooth' });
        triggerViewClipAnimations(activeSection);
        triggerCtaEntrance(activeSection);
        reEnhanceButtonsForSection(activeSection);
        if (targetId === 'landing') {
            startHeroTypingAnimation();
            window.requestAnimationFrame(updateStackingCardsDepth);
        }
    }
    function openRegisterModal(eventTitle) {
        const modal = document.getElementById('register-modal');
        const titleEl = document.getElementById('modal-event-title');
        if (titleEl) {
            titleEl.textContent = eventTitle;
            prepareClipElement(titleEl, true);
            replayClipAnimation(titleEl);
        }
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            triggerCtaEntrance(modal);
        }
    }
    function closeRegisterModal() {
        const modal = document.getElementById('register-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
    function handleRegistrationSubmit(e) {
        e.preventDefault();
        const nameVal = document.getElementById('reg-name').value.trim() || 'Raka Pratama';
        const eventTitle = document.getElementById('modal-event-title').textContent;
        const ticketUserEl = document.getElementById('ticket-user-name');
        const ticketEventEl = document.getElementById('ticket-event-title');
        if (ticketUserEl) ticketUserEl.textContent = nameVal;
        if (ticketEventEl) {
            ticketEventEl.textContent = eventTitle;
            prepareClipElement(ticketEventEl, true);
        }
        closeRegisterModal();
        showToast(`Tiket QR berhasil dikirim ke email ${nameVal}!`);
        switchView('ticket');
    }
    let isCheckedIn = true;
    let hasSubmittedSurvey = false;
    let currentRating = 5;
    function setCheckInState(status) {
        isCheckedIn = status;
        const btnUnscanned = document.getElementById('btn-sim-unscanned');
        const btnScanned = document.getElementById('btn-sim-scanned');
        const badge = document.getElementById('ticket-status-badge');
        const boxUnscanned = document.getElementById('cert-locked-unscanned');
        const boxSurvey = document.getElementById('cert-locked-survey');
        const boxUnlocked = document.getElementById('cert-unlocked-box');
        if (isCheckedIn) {
            btnScanned.classList.add('bg-[#ef233c]', 'text-white');
            btnScanned.classList.remove('text-zinc-400');
            btnScanned.style.setProperty('--cta-glow', 'rgba(255, 255, 255, 0.38)');
            btnUnscanned.classList.remove('bg-[#ef233c]', 'text-white');
            btnUnscanned.classList.add('text-zinc-400');
            btnUnscanned.style.setProperty('--cta-glow', 'rgba(239, 35, 60, 0.42)');
            badge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-semibold';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Hadir • 09:14 WIB';
            boxUnscanned.classList.add('hidden');
            if (hasSubmittedSurvey) {
                boxSurvey.classList.add('hidden');
                boxUnlocked.classList.remove('hidden');
                const h3 = boxUnlocked.querySelector('h3');
                if (h3) replayClipAnimation(h3);
                triggerCtaEntrance(boxUnlocked);
            } else {
                boxSurvey.classList.remove('hidden');
                boxUnlocked.classList.add('hidden');
                const h3 = boxSurvey.querySelector('h3');
                if (h3) replayClipAnimation(h3);
                triggerCtaEntrance(boxSurvey);
            }
        } else {
            btnUnscanned.classList.add('bg-[#ef233c]', 'text-white');
            btnUnscanned.classList.remove('text-zinc-400');
            btnUnscanned.style.setProperty('--cta-glow', 'rgba(255, 255, 255, 0.38)');
            btnScanned.classList.remove('bg-[#ef233c]', 'text-white');
            btnScanned.classList.add('text-zinc-400');
            btnScanned.style.setProperty('--cta-glow', 'rgba(239, 35, 60, 0.42)');
            badge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300 text-xs font-semibold';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Menunggu Scan';
            boxUnscanned.classList.remove('hidden');
            boxSurvey.classList.add('hidden');
            boxUnlocked.classList.add('hidden');
            const h3 = boxUnscanned.querySelector('h3');
            if (h3) replayClipAnimation(h3);
        }
    }
    function setRating(val) {
        currentRating = val;
        const labels = {
            1: '1 / 5 Kurang',
            2: '2 / 5 Cukup',
            3: '3 / 5 Baik',
            4: '4 / 5 Puas',
            5: '5 / 5 Sangat Puas'
        };
        document.querySelectorAll('.star-btn').forEach(btn => {
            const starVal = parseInt(btn.dataset.val, 10);
            if (starVal <= val) {
                btn.classList.add('text-[#ef233c]');
                btn.classList.remove('text-zinc-600');
            } else {
                btn.classList.remove('text-[#ef233c]');
                btn.classList.add('text-zinc-600');
            }
        });
        const labelEl = document.getElementById('rating-label');
        if (labelEl) labelEl.textContent = labels[val] || '5 / 5 Sangat Puas';
    }
    function submitFeedbackSurvey(e) {
        e.preventDefault();
        hasSubmittedSurvey = true;
        setCheckInState(true);
        showToast(`Terima kasih atas rating ${currentRating}/5! E-Sertifikat terbuka.`);
    }
    function simulateScan(type) {
        const box = document.getElementById('scanner-result-box');
        const icon = document.getElementById('scanner-result-icon');
        const status = document.getElementById('scanner-result-status');
        const time = document.getElementById('scanner-result-time');
        const name = document.getElementById('scanner-result-name');
        const meta = document.getElementById('scanner-result-meta');
        if (!box || !name) return;
        if (type === 'valid') {
            box.className = 'rounded-2xl bg-emerald-500/10 border border-emerald-500/40 p-4 backdrop-blur-md transition-all';
            icon.className = 'w-11 h-11 rounded-xl bg-emerald-500 text-black flex items-center justify-center shrink-0 font-extrabold text-lg';
            icon.textContent = '✓';
            status.className = 'text-xs font-mono font-bold uppercase text-emerald-400 truncate';
            status.textContent = 'CHECK-IN BERHASIL';
            time.textContent = 'Baru saja';
            name.textContent = 'Raka Pratama';
            meta.textContent = 'TKT-89F2-AI01 • Cert: AI-2026-0142';
            showToast('Tiket valid! Nomor sertifikat AI-2026-0142 diterbitkan.');
        } else {
            box.className = 'rounded-2xl bg-[#ef233c]/15 border border-[#ef233c]/50 p-4 backdrop-blur-md transition-all';
            icon.className = 'w-11 h-11 rounded-xl bg-[#ef233c] text-white flex items-center justify-center shrink-0 font-extrabold text-lg';
            icon.textContent = '!';
            status.className = 'text-xs font-mono font-bold uppercase text-[#ef233c] truncate';
            status.textContent = 'DITOLAK • SUDAH DIPAKAI';
            time.textContent = '08:45 WIB';
            name.textContent = 'Raka Pratama (Duplikat)';
            meta.textContent = 'TKT-89F2-AI01 • Sudah tercatat hadir';
            showToast('Peringatan: Tiket ini sudah pernah di-scan sebelumnya!');
        }
        prepareClipElement(name, true);
        replayClipAnimation(name);
    }
    function copyHashLink(urlText) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(urlText).catch(() => {});
        }
        showToast(`Tersalin: ${urlText}`);
    }
    function showToast(message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto flex items-center gap-2.5 bg-zinc-950/95 border border-[#ef233c]/40 text-white text-xs font-medium px-4 py-3 rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.8)] backdrop-blur-md animate-fade-up';
        toast.innerHTML = `<span class="w-2 h-2 rounded-full bg-[#ef233c] shrink-0"></span><span>${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(8px)';
            toast.style.transition = 'all 0.25s ease';
            setTimeout(() => toast.remove(), 260);
        }, 2800);
    }
    let stackingTicking = false;
    function updateStackingCardsDepth() {
        stackingTicking = false;
        const cards = Array.from(document.querySelectorAll('#stacking-cards-wrapper .stack-card'))
            .filter((card) => card.getClientRects().length > 0);
        if (!cards.length) return;
        cards.forEach((card, index) => {
            const nextCard = cards[index + 1];
            if (!nextCard) {
                card.style.transform = 'translate3d(0, 0, 0) scale(1)';
                card.style.setProperty('--stack-dim', '0');
                return;
            }
            const rect = card.getBoundingClientRect();
            const nextRect = nextCard.getBoundingClientRect();
            const currentStickyTop = parseFloat(window.getComputedStyle(card).top) || 88;
            const nextStickyTop = parseFloat(window.getComputedStyle(nextCard).top) || 114;
            const restingGap = Math.max(16, nextStickyTop - currentStickyTop);
            const startDistance = Math.max(rect.height * 0.9, 280);
            const currentGap = nextRect.top - rect.top;
            if (currentGap < startDistance) {
                const rawProgress = (startDistance - currentGap) / Math.max(1, startDistance - restingGap);
                const progress = Math.max(0, Math.min(1, rawProgress));
                const scale = 1 - progress * 0.055;
                const dimOpacity = progress * 0.34;
                card.style.transform = `translate3d(0, 0, 0) scale(${scale.toFixed(4)})`;
                card.style.setProperty('--stack-dim', dimOpacity.toFixed(3));
            } else {
                card.style.transform = 'translate3d(0, 0, 0) scale(1)';
                card.style.setProperty('--stack-dim', '0');
            }
        });
    }
    function requestStackingUpdate() {
        if (!stackingTicking) {
            stackingTicking = true;
            window.requestAnimationFrame(updateStackingCardsDepth);
        }
    }
    window.addEventListener('aivent:events-filtered', requestStackingUpdate);
    window.addEventListener('scroll', requestStackingUpdate, { passive: true });
    window.addEventListener('resize', requestStackingUpdate, { passive: true });
    window.addEventListener('load', requestStackingUpdate);
    let clipObserver = null;
    function prepareClipElement(el, forceReset = false) {
        if (!el || el.dataset.clipManual === 'true' || el.dataset.noClip === 'true') return;
        if (el.dataset.clipPrepared === 'true' && !forceReset) return;
        let charCounter = 0;
        function splitNodeIntoClipChars(node) {
            if (node.nodeType === Node.TEXT_NODE) {
                const text = node.textContent;
                if (!text) return document.createTextNode('');
                const frag = document.createDocumentFragment();
                const tokens = text.split(/(\s+)/);
                tokens.forEach((token) => {
                    if (!token) return;
                    if (/^\s+$/.test(token)) {
                        frag.appendChild(document.createTextNode(token));
                    } else {
                        const wordWrap = document.createElement('span');
                        wordWrap.className = 'inline-block whitespace-nowrap';
                        Array.from(token).forEach((ch) => {
                            const mask = document.createElement('span');
                            mask.className = 'clip-char-mask';
                            const letter = document.createElement('span');
                            letter.className = 'clip-char-letter';
                            letter.style.setProperty('--char-idx', charCounter++);
                            letter.textContent = ch;
                            mask.appendChild(letter);
                            wordWrap.appendChild(mask);
                        });
                        frag.appendChild(wordWrap);
                    }
                });
                return frag;
            }
            if (node.nodeType === Node.ELEMENT_NODE) {
                const tag = node.tagName.toLowerCase();
                if (tag === 'svg' || tag === 'iconify-icon' || tag === 'script' || tag === 'style') {
                    return node.cloneNode(true);
                }
                const clone = node.cloneNode(false);
                Array.from(node.childNodes).forEach((child) => {
                    clone.appendChild(splitNodeIntoClipChars(child));
                });
                return clone;
            }
            return node.cloneNode(true);
        }
        const transformedFrag = document.createDocumentFragment();
        Array.from(el.childNodes).forEach((child) => {
            transformedFrag.appendChild(splitNodeIntoClipChars(child));
        });
        el.innerHTML = '';
        el.appendChild(transformedFrag);
        el.dataset.clipPrepared = 'true';
        const stepMs = Math.min(22, Math.max(8, Math.round(580 / Math.max(charCounter, 1))));
        el.style.setProperty('--char-step', `${stepMs}ms`);
    }
    function replayClipAnimation(el) {
        if (!el) return;
        el.classList.remove('clip-reveal-active');
        void el.offsetWidth;
        el.classList.add('clip-reveal-active');
    }
    function triggerViewClipAnimations(sectionEl) {
        if (!sectionEl) return;
        const targets = sectionEl.querySelectorAll('[data-clip-prepared="true"], [data-clip-manual="true"]');
        targets.forEach((el) => {
            el.classList.remove('clip-reveal-active');
            const rect = el.getBoundingClientRect();
            const isInViewport = rect.width > 0 && rect.height > 0 && rect.top < window.innerHeight * 0.95 && rect.bottom > 0;
            if (isInViewport) {
                window.requestAnimationFrame(() => replayClipAnimation(el));
            } else if (clipObserver) {
                clipObserver.unobserve(el);
                clipObserver.observe(el);
            } else {
                replayClipAnimation(el);
            }
        });
    }
    function initAllPagesVerticalTextClip() {
        const clipTargets = document.querySelectorAll('.view-section h1, .view-section h2, .view-section h3, .view-section [data-clip-text]');
        clipTargets.forEach((el) => {
            try { prepareClipElement(el); } catch (e) { console.warn('clip prep failed', el, e); }
        });
        if ('IntersectionObserver' in window) {
            clipObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            replayClipAnimation(entry.target);
                            clipObserver.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.08 }
            );
        }
        const activeView = document.querySelector('.view-section:not(.hidden)');
        if (activeView) {
            triggerViewClipAnimations(activeView);
        }
        enhanceAllClickableButtons();
        triggerCtaEntrance(document);
        startHeroTypingAnimation();
        startLandingTypingAnimation();
        initFadeUpBlurHeadings();
    }
    function startLandingTypingAnimation() {
        const lineEl = document.getElementById('landing-typing-line');
        const accentEl = document.getElementById('landing-typing-accent');
        const cursorEl = document.getElementById('landing-typing-cursor');
        if (!lineEl || !accentEl || !cursorEl) return;
        const lineText = 'Seminar AI untuk ';
        const accentText = 'Era Berikutnya';
        const totalChars = lineText.length + accentText.length;
        lineEl.textContent = '';
        accentEl.textContent = '';
        cursorEl.classList.remove('hidden');
        let charIndex = 0;
        function typeNextCharacter() {
            if (charIndex < lineText.length) {
                lineEl.textContent += lineText.charAt(charIndex);
            } else {
                const accentIdx = charIndex - lineText.length;
                accentEl.textContent += accentText.charAt(accentIdx);
            }
            charIndex++;
            if (charIndex < totalChars) {
                setTimeout(typeNextCharacter, 50);
            }
        }
        setTimeout(typeNextCharacter, 50);
    }
    function splitTextIntoLetters(el, stepMs = 30) {
        if (!el || el.dataset.fadeUpBlurPrepared === 'true') return;
        const text = el.textContent;
        if (!text.trim()) return;
        el.innerHTML = '';
        el.dataset.fadeUpBlurPrepared = 'true';
        el.style.setProperty('--char-step', `${stepMs}ms`);
        let charIndex = 0;
        Array.from(text).forEach((ch) => {
            const span = document.createElement('span');
            span.className = 'fade-up-blur-letter';
            span.style.setProperty('--char-idx', charIndex++);
            span.textContent = ch === ' ' ? '\u00A0' : ch;
            el.appendChild(span);
        });
    }
    function initFadeUpBlurHeadings() {
        document.querySelectorAll('h1, h2, h3').forEach((el) => {
            if (el.dataset.fadeUpBlurSkip === 'true') return;
            if (el.querySelector('#landing-typing-line, #landing-typing-accent, #landing-typing-cursor, #typing-line-1, #typing-line-2-prefix, #typing-line-2-accent')) return;
            splitTextIntoLetters(el, 35);
            el.classList.add('fade-up-blur-container');
        });
        if ('IntersectionObserver' in window) {
            fadeBlurObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const heading = entry.target;
                            heading.querySelectorAll('.fade-up-blur-letter').forEach((letter) => {
                                letter.style.animationPlayState = 'running';
                            });
                            fadeBlurObserver.unobserve(heading);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -10% 0px' }
            );
            document.querySelectorAll('.fade-up-blur-container').forEach((el) => fadeBlurObserver.observe(el));
        } else {
            document.querySelectorAll('.fade-up-blur-container .fade-up-blur-letter').forEach((letter) => {
                letter.style.animationPlayState = 'running';
            });
        }
    }
    function enhanceAllClickableButtons(rootScope = document) {
        const buttons = rootScope.querySelectorAll('button, a.shiny-cta');
        buttons.forEach((btn) => {
            if (btn.dataset.ctaEnhanced === 'true') return;
            btn.dataset.ctaEnhanced = 'true';
            btn.classList.add('cta-interactive');
            const cls = btn.className || '';
            if (cls.includes('bg-[#ef233c]') || cls.includes('bg-red-600')) {
                btn.style.setProperty('--cta-glow', 'rgba(255, 255, 255, 0.38)');
            } else if (cls.includes('bg-emerald-500')) {
                btn.style.setProperty('--cta-glow', 'rgba(255, 255, 255, 0.45)');
            } else if (cls.includes('bg-white ') || cls.endsWith('bg-white')) {
                btn.style.setProperty('--cta-glow', 'rgba(239, 35, 60, 0.28)');
            } else {
                btn.style.setProperty('--cta-glow', 'rgba(239, 35, 60, 0.42)');
            }
            const glowEl = document.createElement('span');
            glowEl.className = 'cta-mouse-glow';
            glowEl.setAttribute('aria-hidden', 'true');
            btn.addEventListener('pointermove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                btn.style.setProperty('--mouse-x', `${x.toFixed(1)}px`);
                btn.style.setProperty('--mouse-y', `${y.toFixed(1)}px`);
            });
            const isStarBtn = btn.classList.contains('star-btn');
            const plainText = btn.textContent.replace(/\s+/g, ' ').trim();
            const isIconOnly = !plainText && !isStarBtn;
            if (isStarBtn || isIconOnly) {
                const innerNodes = Array.from(btn.childNodes);
                const contentLayer = document.createElement('span');
                contentLayer.className = 'cta-content-layer';
                const textWrap = document.createElement('span');
                textWrap.className = 'cta-text-wrap inline-flex items-center justify-center';
                innerNodes.forEach((node) => {
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        node.classList.add('cta-arrow-icon', 'cta-icon-shift');
                    }
                    textWrap.appendChild(node);
                });
                const underline = document.createElement('span');
                underline.className = 'cta-underline';
                textWrap.appendChild(underline);
                contentLayer.appendChild(textWrap);
                btn.innerHTML = '';
                btn.appendChild(glowEl);
                btn.appendChild(contentLayer);
            } else {
                let sourceNodes = Array.from(btn.childNodes);
                if (
                    sourceNodes.length === 1 &&
                    sourceNodes[0].nodeType === Node.ELEMENT_NODE &&
                    sourceNodes[0].tagName.toLowerCase() === 'span'
                ) {
                    sourceNodes = Array.from(sourceNodes[0].childNodes);
                }
                const contentLayer = document.createElement('span');
                contentLayer.className = 'cta-content-layer whitespace-nowrap';
                const textWrap = document.createElement('span');
                textWrap.className = 'cta-text-wrap inline-flex items-center gap-1.5';
                let hasArrowIcon = false;
                sourceNodes.forEach((node) => {
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        const iconAttr = node.getAttribute && node.getAttribute('icon');
                        const tagName = node.tagName.toLowerCase();
                        if (tagName === 'iconify-icon' && iconAttr && iconAttr.includes('arrow')) {
                            hasArrowIcon = true;
                            node.classList.add('cta-arrow-icon');
                            contentLayer.appendChild(node);
                            return;
                        }
                        if (tagName === 'svg' && node.classList.contains('cta-arrow-svg')) {
                            hasArrowIcon = true;
                            contentLayer.appendChild(node);
                            return;
                        }
                    }
                    textWrap.appendChild(node);
                });
                const underline = document.createElement('span');
                underline.className = 'cta-underline';
                textWrap.appendChild(underline);
                contentLayer.insertBefore(textWrap, contentLayer.firstChild);
                if (!hasArrowIcon) {
                    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    svg.className = 'cta-arrow-svg cta-arrow-icon opacity-85';
                    svg.setAttribute('viewBox', '0 0 24 24');
                    svg.setAttribute('fill', 'none');
                    svg.setAttribute('stroke', 'currentColor');
                    svg.setAttribute('stroke-width', '2.5');
                    svg.setAttribute('stroke-linecap', 'round');
                    svg.setAttribute('stroke-linejoin', 'round');
                    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    path.setAttribute('d', 'M5 12h14M12 5l7 7-7 7');
                    svg.appendChild(path);
                    contentLayer.appendChild(svg);
                }
                btn.innerHTML = '';
                btn.appendChild(glowEl);
                btn.appendChild(contentLayer);
            }
        });
    }
    function reEnhanceButtonsForSection(sectionEl) {
        if (!sectionEl) return;
        enhanceAllClickableButtons(sectionEl);
        triggerCtaEntrance(sectionEl);
    }
    function triggerCtaEntrance(rootScope = document) {
        if (!rootScope) return;
        const ctas = rootScope.querySelectorAll('.cta-interactive');
        let visibleIndex = 0;
        ctas.forEach((btn) => {
            const rect = btn.getBoundingClientRect();
            if (rect.width === 0 && rect.height === 0) return;
            btn.classList.remove('cta-entrance-active');
            btn.style.setProperty('--cta-delay', `${Math.min(visibleIndex * 45, 320)}ms`);
            void btn.offsetWidth;
            btn.classList.add('cta-entrance-active');
            visibleIndex++;
        });
    }
    function initFaqJourneyLine() {
        const line = document.getElementById('journey-path');
        const baseLine = document.getElementById('journey-path-base');
        const faqContainer = document.querySelector('[data-faq-journey]');
        if (!line || !baseLine || !faqContainer) return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let targetProgress = 0;
        let currentProgress = 0;
        let pathLength = 0;
        let measureFrame = null;
        let animationFrame = null;
        let lastFrameTime = 0;
        let rebuildPending = true;
        let resizeObserver = null;

        function rebuildJourneyPath() {
            const containerRect = faqContainer.getBoundingClientRect();
            const width = faqContainer.clientWidth;
            const height = faqContainer.clientHeight;
            const markers = Array.from(faqContainer.querySelectorAll('.faq-step-indicator')).map((marker) => {
                const markerRect = marker.getBoundingClientRect();
                return {
                    x: markerRect.left + markerRect.width / 2 - containerRect.left,
                    y: markerRect.top + markerRect.height / 2 - containerRect.top,
                };
            });

            if (width <= 0 || height <= 0 || markers.length < 2) return;

            const curveSize = width < 640
                ? Math.min(12, width * 0.04, markers[0].x * 0.6)
                : Math.min(130, width * 0.17);
            let pathData = `M ${markers[0].x} ${markers[0].y}`;
            markers.slice(1).forEach((nextMarker, index) => {
                const currentMarker = markers[index];
                const curveOffset = curveSize * (index % 2 === 0 ? 1 : -1);
                const distance = nextMarker.y - currentMarker.y;

                pathData += ` C ${currentMarker.x + curveOffset} ${currentMarker.y + distance / 3}, ${nextMarker.x + curveOffset} ${nextMarker.y - distance / 3}, ${nextMarker.x} ${nextMarker.y}`;
            });

            baseLine.setAttribute('d', pathData);
            line.setAttribute('d', pathData);
            line.ownerSVGElement.setAttribute('viewBox', `0 0 ${width} ${height}`);
            pathLength = line.getTotalLength();
            if (!Number.isFinite(pathLength) || pathLength <= 0) return;

            line.style.strokeDasharray = `${pathLength}`;
            line.style.strokeDashoffset = `${pathLength * (1 - currentProgress)}`;
        }

        function animateLine(timestamp) {
            const elapsed = lastFrameTime ? Math.min(timestamp - lastFrameTime, 50) : 16;
            lastFrameTime = timestamp;

            if (prefersReducedMotion) {
                currentProgress = targetProgress;
            } else {
                const easing = 1 - Math.exp(-elapsed / 70);
                currentProgress += (targetProgress - currentProgress) * easing;
            }

            line.style.strokeDashoffset = `${pathLength * (1 - currentProgress)}`;

            if (Math.abs(targetProgress - currentProgress) > 0.001) {
                animationFrame = requestAnimationFrame(animateLine);
                return;
            }

            currentProgress = targetProgress;
            line.style.strokeDashoffset = `${pathLength * (1 - currentProgress)}`;
            animationFrame = null;
            lastFrameTime = 0;
        }

        function measureProgress() {
            const rect = faqContainer.getBoundingClientRect();
            const startY = window.innerHeight * 0.82;
            const endY = window.innerHeight * 0.18;
            const scrollRange = Math.max(1, rect.height + startY - endY);

            targetProgress = Math.max(0, Math.min(1, (startY - rect.top) / scrollRange));
            if (animationFrame === null) {
                animationFrame = requestAnimationFrame(animateLine);
            }
        }

        function requestProgressUpdate() {
            if (measureFrame !== null) return;
            measureFrame = requestAnimationFrame(() => {
                measureFrame = null;
                if (rebuildPending) {
                    rebuildJourneyPath();
                    rebuildPending = false;
                }
                measureProgress();
            });
        }

        const handleResize = () => {
            rebuildPending = true;
            requestProgressUpdate();
        };

        window.addEventListener('scroll', requestProgressUpdate, { passive: true });
        window.addEventListener('resize', handleResize, { passive: true });

        if ('ResizeObserver' in window) {
            resizeObserver = new ResizeObserver(() => {
                rebuildPending = true;
                requestProgressUpdate();
            });
            resizeObserver.observe(faqContainer);
            faqContainer.querySelectorAll('.faq-journey-step').forEach((item) => resizeObserver.observe(item));
        }

        requestProgressUpdate();
    }

    function initContactForm() {
        const form = document.getElementById('contact-form');
        const success = document.getElementById('contact-success');
        if (!form || !success) return;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            // Simulate sending
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.textContent;
            btn.textContent = 'Mengirim...';
            btn.disabled = true;

            setTimeout(() => {
                btn.textContent = originalText;
                btn.disabled = false;
                form.reset();
                success.classList.add('visible');
                setTimeout(() => success.classList.remove('visible'), 5000);
            }, 1500);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            initAllPagesVerticalTextClip();
            initFaqJourneyLine();
            initContactForm();
        });
    } else {
        initAllPagesVerticalTextClip();
        initFaqJourneyLine();
        initContactForm();
    }

    function rotatePillLogo(el) {
        const overlay = el.querySelector('span:last-child');
        if (!overlay) return;
        overlay.style.transform = 'scale(1) translateY(-100%)';
        setTimeout(() => {
            overlay.style.transform = 'scale(0)';
        }, 500);
    }

    window.rotatePillLogo = rotatePillLogo;
</script>
